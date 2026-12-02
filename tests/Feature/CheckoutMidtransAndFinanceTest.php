<?php

use App\Models\Destination;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Voucher;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('renders login and register pages in the unified theme', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Log In to Your Account');

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Create Your Account');
});

it('creates an order with voucher discount and initiates Midtrans Snap checkout', function () {
    $user = User::factory()->create();
    $ticket = Ticket::create([
        'name' => 'Weekend Pass',
        'description' => 'Full park pass',
        'price_normal' => 50000,
        'price_promo' => 40000,
        'quota' => 100,
        'is_active' => true,
    ]);

    Voucher::create([
        'code' => 'NICE10',
        'type' => 'percentage',
        'value' => 10,
        'max_discount' => 20000,
        'min_transaction' => 50000,
        'is_active' => true,
    ]);

    $mock = Mockery::mock(MidtransService::class)->makePartial();
    $mock->shouldReceive('createSnapTransaction')
        ->once()
        ->andReturn([
            'snap_token' => 'real-snap-token-xyz',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/real-snap-token-xyz',
            'order_id' => 'ORD-MOCK',
        ]);
    app()->instance(MidtransService::class, $mock);

    $response = $this->actingAs($user)->post(route('checkout.store'), [
        'ticket_id' => $ticket->id,
        'visit_date' => now()->addDays(2)->toDateString(),
        'quantity' => 2,
        'voucher_code' => 'NICE10',
        'name' => 'Rina Pratama',
        'email' => 'rina@example.com',
        'phone' => '081234567890',
    ]);

    $response->assertOk()
        ->assertSee('real-snap-token-xyz')
        ->assertSee('Pay Now with Midtrans');

    // Subtotal 80,000 - 10% (8,000) = 72,000
    $this->assertDatabaseHas('orders', [
        'user_id' => $user->id,
        'total_amount' => 72000,
        'status' => 'pending',
    ]);
});

it('rejects Midtrans webhook callbacks with an invalid SHA-512 signature', function () {
    config()->set('midtrans.server_key', 'SB-Mid-server-test-key');

    $response = $this->postJson(route('midtrans.webhook'), [
        'order_id' => 'ORD-FAKE-001',
        'status_code' => '200',
        'gross_amount' => '50000.00',
        'transaction_status' => 'settlement',
        'signature_key' => 'tampered-signature',
    ]);

    $response->assertStatus(403);
});

it('settles an order and issues a QR E-Ticket when Midtrans webhook signature is valid', function () {
    Storage::fake('public');
    config()->set('midtrans.server_key', 'SB-Mid-server-test-key');

    $user = User::factory()->create();
    $order = Order::create([
        'user_id' => $user->id,
        'booking_code' => 'ORD-TEST-2026',
        'customer_name' => 'Budi Santoso',
        'customer_email' => 'budi@example.com',
        'customer_phone' => '081234567890',
        'visit_date' => now()->addDays(3)->toDateString(),
        'total_amount' => 80000,
        'status' => 'pending',
    ]);

    Payment::create([
        'order_id' => $order->id,
        'midtrans_transaction_id' => 'PENDING-ORD-TEST-2026',
        'status' => 'pending',
        'amount' => 80000,
    ]);

    $statusCode = '200';
    $grossAmount = '80000.00';
    $signature = hash('sha512', $order->booking_code.$statusCode.$grossAmount.'SB-Mid-server-test-key');

    $response = $this->postJson(route('midtrans.webhook'), [
        'order_id' => $order->booking_code,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'transaction_id' => 'midtrans-tx-999',
        'transaction_status' => 'settlement',
        'payment_type' => 'qris',
        'fraud_status' => 'accept',
        'signature_key' => $signature,
    ]);

    $response->assertOk()->assertJson(['order_status' => 'paid']);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => 'paid',
    ]);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'midtrans_transaction_id' => 'midtrans-tx-999',
        'status' => 'settlement',
        'payment_type' => 'qris',
    ]);

    $this->assertDatabaseHas('e_tickets', [
        'order_id' => $order->id,
        'booking_code' => 'ORD-TEST-2026',
        'payment_status' => 'paid',
    ]);

    Storage::disk('public')->assertExists('etickets/ORD-TEST-2026.svg');
});

it('forbids non-admin access and renders admin financial charts and CSV export for admins', function () {
    $visitor = User::factory()->create(['is_admin' => false]);
    $admin = User::factory()->create(['is_admin' => true]);

    Order::create([
        'user_id' => $visitor->id,
        'booking_code' => 'ORD-FIN-001',
        'customer_name' => 'Rina Pratama',
        'customer_email' => 'rina@example.com',
        'visit_date' => now()->addDay()->toDateString(),
        'total_amount' => 120000,
        'status' => 'paid',
    ]);

    $this->actingAs($visitor)
        ->get(route('admin.finance.index'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Total Paid Revenue')
        ->assertSee('Revenue Trend');

    $this->actingAs($admin)
        ->get(route('admin.finance.index'))
        ->assertOk()
        ->assertSee('Financial Data')
        ->assertSee('ORD-FIN-001')
        ->assertSee('120.000');

    $csv = $this->actingAs($admin)->get(route('admin.finance.export'));
    $csv->assertOk();
    expect($csv->streamedContent())->toContain('ORD-FIN-001');
});

it('renders all public, auth, member, and admin pages cleanly with unified theme', function () {
    $visitor = User::factory()->create(['is_admin' => false]);
    $admin = User::factory()->create(['is_admin' => true]);

    $ticket = Ticket::create([
        'name' => 'Weekday Pass',
        'price_normal' => 30000,
        'quota' => 50,
        'is_active' => true,
    ]);

    $package = SchoolPackage::create([
        'name' => 'School Trip',
        'price_per_participant' => 55000,
        'min_participants' => 20,
        'quota' => 100,
        'is_active' => true,
    ]);

    $destination = Destination::create([
        'name' => 'Mini Zoo',
        'description' => 'Friendly animals',
        'is_active' => true,
    ]);

    $voucher = Voucher::create([
        'code' => 'PARK10',
        'type' => 'percentage',
        'value' => 10,
        'is_active' => true,
    ]);

    $order = Order::create([
        'user_id' => $visitor->id,
        'booking_code' => 'ORD-ROUTE-01',
        'customer_name' => 'Visitor',
        'customer_email' => $visitor->email,
        'visit_date' => now()->addDay()->toDateString(),
        'total_amount' => 30000,
        'status' => 'pending',
    ]);

    foreach ([
        route('home'),
        route('about'),
        route('info'),
        route('faq'),
        route('gallery.index'),
        route('tickets.index'),
        route('tickets.show', $ticket),
        route('destinations.index'),
        route('destinations.show', $destination),
        route('school-packages.index'),
        route('school-packages.show', $package),
        route('login'),
        route('register'),
    ] as $url) {
        $this->get($url)->assertOk();
    }

    foreach ([
        route('dashboard'),
        route('checkout.create', $ticket),
        route('orders.index'),
        route('orders.show', $order),
        route('profile.edit'),
    ] as $url) {
        $this->actingAs($visitor)->get($url)->assertOk();
    }

    foreach ([
        route('admin.dashboard'),
        route('admin.finance.index'),
        route('admin.orders.index'),
        route('admin.orders.show', $order),
        route('admin.orders.edit', $order),
        route('admin.tickets.index'),
        route('admin.tickets.create'),
        route('admin.tickets.edit', $ticket),
        route('admin.destinations.index'),
        route('admin.destinations.create'),
        route('admin.destinations.edit', $destination),
        route('admin.school-packages.index'),
        route('admin.school-packages.create'),
        route('admin.school-packages.edit', $package),
        route('admin.vouchers.index'),
        route('admin.vouchers.create'),
        route('admin.vouchers.edit', $voucher),
        route('admin.e-tickets.index'),
        route('admin.payments.index'),
        route('admin.school-bookings.index'),
        route('admin.users.index'),
    ] as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});

it('rejects placeholder Midtrans keys with an explicit configuration message', function () {
    config()->set('midtrans.server_key', 'your_sandbox_server_key');
    config()->set('midtrans.client_key', 'your_sandbox_client_key');

    expect(fn () => app(MidtransService::class)->configure())
        ->toThrow(RuntimeException::class, 'Midtrans API keys in .env are still missing or placeholder values');
});

it('validates an e-ticket token once and rejects reuse', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $visitor = User::factory()->create(['is_admin' => false]);

    $order = Order::create([
        'user_id' => $visitor->id,
        'booking_code' => 'ORD-ONCE-001',
        'customer_name' => 'Hana',
        'customer_email' => 'hana@example.com',
        'visit_date' => now()->addDay()->toDateString(),
        'total_amount' => 60000,
        'status' => 'paid',
    ]);

    $eTicket = ETicket::create([
        'order_id' => $order->id,
        'booking_code' => 'ORD-ONCE-001',
        'qr_code_path' => 'etickets/ORD-ONCE-001.svg',
        'customer_name' => 'Hana',
        'visit_date' => now()->addDay()->toDateString(),
        'quantity' => 2,
        'ticket_type' => 'general',
        'payment_status' => 'paid',
        'usage_status' => 'unused',
    ]);

    // First validation succeeds
    $this->actingAs($admin)
        ->post(route('admin.e-tickets.validate-token'), ['token' => 'ord-once-001'])
        ->assertRedirect()
        ->assertSessionHas('sweet_alert.icon', 'success');

    expect($eTicket->fresh()->usage_status)->toBe('used');

    // Second validation is rejected
    $this->actingAs($admin)
        ->post(route('admin.e-tickets.validate-token'), ['token' => 'ORD-ONCE-001'])
        ->assertRedirect()
        ->assertSessionHas('sweet_alert.icon', 'error');
});
