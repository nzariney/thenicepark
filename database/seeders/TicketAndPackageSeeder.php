<?php

namespace Database\Seeders;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketAndPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 6 sample tickets
        Ticket::factory()->count(6)->create();

        // Create 3 sample school packages
        SchoolPackage::factory()->count(3)->create();
    }
}
