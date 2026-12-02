<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database idempotently.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@thenicepark.id'],
            [
                'name' => 'Admin The Nice Park',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        $visitor = User::updateOrCreate(
            ['email' => 'visitor@thenicepark.id'],
            [
                'name' => 'Rina Pratama',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // Destinations
        Destination::updateOrCreate(
            ['name' => 'Adventure Playground Zone'],
            [
                'description' => 'Multi-level slides, rope bridges, swings, and soft-turf play areas surrounded by shady park trees.',
                'facilities' => ['Soft Turf Surface', 'Shaded Parent Seating', 'Toddler Safe Zone', 'First Aid Station'],
                'is_active' => true,
            ]
        );

        Destination::updateOrCreate(
            ['name' => 'Mini Zoo & Petting Sanctuary'],
            [
                'description' => 'Interactive feeding and educational animal encounters with spotted deer, rabbits, goats, and birds.',
                'facilities' => ['Animal Feeding Booth', 'Handwashing Stations', 'Keeper Guidance', 'Stroller Accessible Path'],
                'is_active' => true,
            ]
        );

        Destination::updateOrCreate(
            ['name' => 'Nature Trail & Picnic Gazebos'],
            [
                'description' => 'Scenic garden pathways and wooden picnic pavilions overlooking lush green hills in Rumpin.',
                'facilities' => ['Timber Gazebos', 'Botanical Walkway', 'Prayer Room (Mushola)', 'Restrooms & Nursery'],
                'is_active' => true,
            ]
        );

        // Tickets
        $weekdayTicket = Ticket::updateOrCreate(
            ['name' => 'Weekday Explorer Pass'],
            [
                'description' => 'Full-day weekday entry to the Adventure Playground, Mini Zoo Sanctuary, and scenic Nature Trails.',
                'price_normal' => 30000,
                'price_promo' => null,
                'quota' => 500,
                'is_active' => true,
            ]
        );

        $weekendTicket = Ticket::updateOrCreate(
            ['name' => 'Weekend & Holiday Pass'],
            [
                'description' => 'All-access weekend and public holiday entry including animal feeding sessions and family entertainment.',
                'price_normal' => 45000,
                'price_promo' => 40000,
                'quota' => 750,
                'is_active' => true,
            ]
        );

        $familyTicket = Ticket::updateOrCreate(
            ['name' => 'Family Fun Bundle (4 Guests)'],
            [
                'description' => 'Value bundle for 4 visitors with priority park entry and complimentary animal feed voucher.',
                'price_normal' => 160000,
                'price_promo' => 140000,
                'quota' => 200,
                'is_active' => true,
            ]
        );

        // School Packages
        $schoolBasic = SchoolPackage::updateOrCreate(
            ['name' => 'Little Explorer School Trip'],
            [
                'description' => 'Guided educational mini zoo tour, outdoor playground session, and shaded pavilion for school groups.',
                'price_per_participant' => 55000,
                'facilities' => ['Guided Mini Zoo Tour', 'Facilitator Team', 'Reserved Gazebo', 'Teacher Complimentary Entry'],
                'min_participants' => 20,
                'max_participants' => 200,
                'duration_minutes' => 240,
                'quota' => 300,
                'is_active' => true,
            ]
        );

        SchoolPackage::updateOrCreate(
            ['name' => 'Full Nature & Zoo Workshop'],
            [
                'description' => 'Full-day interactive wildlife workshop, planting session, lunch box arrangement, and playground access.',
                'price_per_participant' => 75000,
                'facilities' => ['Hands-on Planting Kit', 'Animal Care Workshop', 'Dedicated Pavilion', 'Souvenir Seed Pack'],
                'min_participants' => 25,
                'max_participants' => 250,
                'duration_minutes' => 360,
                'quota' => 250,
                'is_active' => true,
            ]
        );

        // Vouchers
        Voucher::updateOrCreate(
            ['code' => 'NICEPARK10'],
            [
                'type' => 'percentage',
                'value' => 10,
                'max_discount' => 30000,
                'min_transaction' => 50000,
                'is_active' => true,
                'expires_at' => now()->addMonths(6),
            ]
        );

        Voucher::updateOrCreate(
            ['code' => 'FAMILY20K'],
            [
                'type' => 'fixed',
                'value' => 20000,
                'max_discount' => null,
                'min_transaction' => 100000,
                'is_active' => true,
                'expires_at' => now()->addMonths(6),
            ]
        );

        // Sample realistic financial history if no orders exist yet
        if (Order::count() === 0) {
            $channels = ['qris', 'gopay', 'bank_transfer', 'credit_card'];
            $sampleEntries = [
                ['days_ago' => 12, 'status' => 'paid', 'qty' => 4, 'ticket' => $weekendTicket, 'package' => null, 'channel' => 'qris'],
                ['days_ago' => 10, 'status' => 'paid', 'qty' => 3, 'ticket' => $weekdayTicket, 'package' => null, 'channel' => 'gopay'],
                ['days_ago' => 8, 'status' => 'paid', 'qty' => 30, 'ticket' => null, 'package' => $schoolBasic, 'channel' => 'bank_transfer'],
                ['days_ago' => 6, 'status' => 'paid', 'qty' => 2, 'ticket' => $familyTicket, 'package' => null, 'channel' => 'credit_card'],
                ['days_ago' => 4, 'status' => 'paid', 'qty' => 5, 'ticket' => $weekendTicket, 'package' => null, 'channel' => 'qris'],
                ['days_ago' => 2, 'status' => 'paid', 'qty' => 4, 'ticket' => $weekdayTicket, 'package' => null, 'channel' => 'gopay'],
                ['days_ago' => 1, 'status' => 'pending', 'qty' => 2, 'ticket' => $weekendTicket, 'package' => null, 'channel' => null],
                ['days_ago' => 0, 'status' => 'paid', 'qty' => 3, 'ticket' => $weekendTicket, 'package' => null, 'channel' => 'qris'],
            ];

            foreach ($sampleEntries as $index => $entry) {
                $createdAt = now()->subDays($entry['days_ago'])->setTime(10 + $index, 15);
                $bookingCode = 'ORD-SEED-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
                $unitPrice = $entry['ticket']
                    ? (float) ($entry['ticket']->price_promo ?? $entry['ticket']->price_normal)
                    : (float) $entry['package']->price_per_participant;
                $total = $unitPrice * $entry['qty'];

                $order = new Order([
                    'user_id' => $visitor->id,
                    'booking_code' => $bookingCode,
                    'customer_name' => $entry['package'] ? 'SDN Rumpin 01' : $visitor->name,
                    'customer_email' => $visitor->email,
                    'customer_phone' => '081234567890',
                    'visit_date' => $createdAt->copy()->addDays(2)->toDateString(),
                    'total_amount' => $total,
                    'status' => $entry['status'],
                ]);
                $order->created_at = $createdAt;
                $order->updated_at = $createdAt;
                $order->save();

                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_id' => $entry['ticket']?->id,
                    'school_package_id' => $entry['package']?->id,
                    'quantity' => $entry['qty'],
                    'price' => $unitPrice,
                ]);

                $payment = new Payment([
                    'order_id' => $order->id,
                    'midtrans_transaction_id' => $entry['status'] === 'paid' ? 'MT-'.$bookingCode : 'PENDING-'.$bookingCode,
                    'status' => $entry['status'] === 'paid' ? 'settlement' : 'pending',
                    'payment_type' => $entry['channel'] ?? $channels[$index % count($channels)],
                    'amount' => $total,
                    'paid_at' => $entry['status'] === 'paid' ? $createdAt : null,
                ]);
                $payment->created_at = $createdAt;
                $payment->updated_at = $createdAt;
                $payment->save();

                if ($entry['status'] === 'paid') {
                    $qrPath = 'etickets/'.$bookingCode.'.svg';
                    Storage::disk('public')->put($qrPath, QrCode::format('svg')->size(260)->margin(1)->generate($bookingCode));

                    ETicket::create([
                        'order_id' => $order->id,
                        'booking_code' => $bookingCode,
                        'qr_code_path' => $qrPath,
                        'customer_name' => $order->customer_name,
                        'visit_date' => $order->visit_date,
                        'quantity' => $entry['qty'],
                        'ticket_type' => $entry['package'] ? 'school' : 'general',
                        'payment_status' => 'paid',
                        'usage_status' => $entry['days_ago'] > 5 ? 'used' : 'unused',
                    ]);
                }
            }
        }
    }
}
