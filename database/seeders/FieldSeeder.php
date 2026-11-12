<?php

namespace Database\Seeders;

use App\Models\Field;
use App\Models\FieldSchedule;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            [
                'name' => 'Lapangan Utama (Rumput Sintetis)',
                'slug' => 'lapangan-utama-rumput-sintetis',
                'type' => 'rumput_sintetis',
                'size' => '26 x 16 Meter',
                'description' => 'Lapangan standar internasional dengan rumput sintetis kelas premium, sangat empuk dan anti selip.',
                'facilities' => 'Lampu LED, Tribun Penonton, Ruang Ganti AC, Shower Air Hangat',
                'price_per_hour' => 150000,
                'status' => 'active',
            ],
            [
                'name' => 'Lapangan B (Vinyll Standard)',
                'slug' => 'lapangan-b-vinyll-standard',
                'type' => 'vinyll',
                'size' => '25 x 15 Meter',
                'description' => 'Lapangan lantai Vinyl berkualitas tinggi, cocok untuk turnamen futsal dan latihan rutin.',
                'facilities' => 'Lampu LED, Bench Pemain, Kipas Angin Industrial',
                'price_per_hour' => 120000,
                'status' => 'active',
            ],
            [
                'name' => 'Lapangan C (Interlock Outdoor)',
                'slug' => 'lapangan-c-interlock-outdoor',
                'type' => 'interlock',
                'size' => '25 x 15 Meter',
                'description' => 'Lapangan modular interlock semi-outdoor dengan sirkulasi udara luar yang segar.',
                'facilities' => 'Lampu Sorot Malam, Kantin Ringan, Parkir Luas',
                'price_per_hour' => 100000,
                'status' => 'active',
            ],
        ];

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        foreach ($fields as $fieldData) {
            $field = Field::create($fieldData);

            // Buat default jam operasional 08:00 - 23:00 untuk setiap hari
            foreach ($days as $day) {
                FieldSchedule::create([
                    'field_id' => $field->id,
                    'day' => $day,
                    'open_time' => '08:00:00',
                    'close_time' => '23:00:00',
                    'peak_hour_price' => $field->price_per_hour + 30000, // Peak hour +Rp 30k
                    'peak_start_time' => '18:00:00',
                    'peak_end_time' => '23:00:00',
                ]);
            }
        }
    }
}