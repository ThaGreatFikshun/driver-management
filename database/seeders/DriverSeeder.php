<?php
// database/seeders/DriverSeeder.php
namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run()
    {
        $drivers = [
            [
                'name' => 'Arnold Yator',
                'contact_info' => '+254712345678',
                'license_number' => 'DL001AY',
                'active' => true,
            ],
            [
                'name' => 'James Wanjohi',
                'contact_info' => '+254723456789',
                'license_number' => 'DL002JW',
                'active' => true,
            ],
            [
                'name' => 'Farooq Mwihaki',
                'contact_info' => '+254734567890',
                'license_number' => 'DL003FM',
                'active' => true,
            ],
            [
                'name' => 'Jackson Rotich',
                'contact_info' => '+254745678901',
                'license_number' => 'DL004JR',
                'active' => true,
            ],
            [
                'name' => 'John Kairu',
                'contact_info' => '+254756789012',
                'license_number' => 'DL005JK',
                'active' => true,
            ],
            [
                'name' => 'Frank Moses',
                'contact_info' => '+254767890123',
                'license_number' => 'DL006FM',
                'active' => true,
            ],
            [
                'name' => 'Kevin',
                'contact_info' => '+254778901234',
                'license_number' => 'DL007KV',
                'active' => true,
            ],
            [
                'name' => 'John Ng\'ang\'a',
                'contact_info' => '+254789012345',
                'license_number' => 'DL008JN',
                'active' => true,
            ],
            [
                'name' => 'Ken Onyango',
                'contact_info' => '+254790123456',
                'license_number' => 'DL009KO',
                'active' => true,
            ],
            [
                'name' => 'John Limpaso',
                'contact_info' => '+254701234567',
                'license_number' => 'DL010JL',
                'active' => true,
            ],
            [
                'name' => 'Narrickson Kibaki',
                'contact_info' => '+254712345670',
                'license_number' => 'DL011NK',
                'active' => true,
            ],
            [
                'name' => 'Stephene Musungu',
                'contact_info' => '+254723456701',
                'license_number' => 'DL012SM',
                'active' => true,
            ],
            [
                'name' => 'Lawi Kiplagat',
                'contact_info' => '+254734567012',
                'license_number' => 'DL013LK',
                'active' => true,
            ],
            [
                'name' => 'Francis Matheka',
                'contact_info' => '+254745678123',
                'license_number' => 'DL014FM',
                'active' => true,
            ],
        ];

        foreach ($drivers as $driver) {
            Driver::create($driver);
        }
    }
}