<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('ticket_statuses')->insert([
            [
                'id' => 1,
                'title' => 'Opened',
                'color' => '#fc544b',
                'text_color' => '#fff',
            ],
            [
                'id' => 2,
                'title' => 'Closed',
                'color' => '#cdd3d8',
                'text_color' => '#fff',
            ],
            [
                'id' => 3,
                'title' => 'In-Progress',
                'color' => '#ffa426',
                'text_color' => '#fff',
            ],
            [
                'id' => 4,
                'title' => 'On-Hold',
                'color' => '#191d21',
                'text_color' => '#fff',
            ],
            [
                'id' => 5,
                'title' => 'Answered',
                'color' => '#47c363',
                'text_color' => '#fff',
            ],
           
            [
                'id' => 7,
                'title' => 'Awaiting',
                'color' => '#6777ef',
                'text_color' => '#191d21',
            ],

        ]);
    }
}
