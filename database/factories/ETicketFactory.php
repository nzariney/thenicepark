<?php

use App\Models\ETicket;
use App\Models\Order;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for ETicket model.
 */

/** @var Factory $factory */
$factory->define(ETicket::class, function (Generator $faker) {
    return [
        'code' => $faker->unique()->bothify('ETKT-####'),
        'order_id' => function () {
            return Order::factory();
        },
        'qr_path' => null, // generated later
    ];
});
