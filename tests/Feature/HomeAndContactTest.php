<?php

it('renders the home page with gallery, testimonials, and contact sections', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('The Nice Park')
        ->assertSee('Photo Gallery')
        ->assertSee('What Families Say About Us')
        ->assertSee('Location & Contact Us');
});

it('renders the standalone gallery page', function () {
    $response = $this->get(route('gallery.index'));

    $response->assertOk()
        ->assertSee('Photo Gallery');
});

it('validates required contact form fields', function () {
    $response = $this->from(route('home'))
        ->post(route('contact.store'), []);

    $response->assertRedirect(route('home'))
        ->assertSessionHasErrors(['name', 'email', 'topic', 'message']);
});

it('accepts a valid contact form submission and redirects with confirmation', function () {
    $response = $this->from(route('home'))
        ->post(route('contact.store'), [
            'name' => 'Rina Pratama',
            'email' => 'rina@example.com',
            'phone' => '081234567890',
            'topic' => 'School Field Trip',
            'message' => 'We would like to book a school trip for 60 students next month.',
        ]);

    $response->assertRedirect(route('home').'#contact')
        ->assertSessionHas('contact_success');
});
