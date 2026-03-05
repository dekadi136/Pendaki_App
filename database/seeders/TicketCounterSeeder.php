<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TicketCounter;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TicketCounterSeeder extends Seeder
{
    public function run(): void
    {
        TicketCounter::create([
            'name' => 'Petugas Loket 1',
            'email' => 'loket1@example.com',
            'address' => 'Basecamp Utama',
            'date_of_birth' => Carbon::create(1995, 4, 10),
            'password' => Hash::make('password123'),
        ]);

        TicketCounter::create([
            'name' => 'Petugas Loket 2',
            'email' => 'loket2@example.com',
            'address' => 'Basecamp Selatan',
            'date_of_birth' => Carbon::create(1998, 7, 15),
            'password' => Hash::make('password123'),
        ]);
    }
}