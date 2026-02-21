<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Queue;

class QueueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample queue data
        Queue::create([
            'queue_number' => 1,
            'status' => 'waiting',
            'customer_name' => 'Budi Santoso',
        ]);

        Queue::create([
            'queue_number' => 2,
            'status' => 'waiting',
            'customer_name' => 'Siti Rahayu',
        ]);

        Queue::create([
            'queue_number' => 3,
            'status' => 'waiting',
            'customer_name' => 'Ahmad Wijaya',
        ]);
    }
}
