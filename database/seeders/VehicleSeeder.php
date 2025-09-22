<?php
// database/seeders/VehicleSeeder.php
namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run()
    {
        $vehicles = [
            [
                'registration_number' => 'KDA 659P',
                'model' => 'Toyota Hilux',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDR 364P',
                'model' => 'Toyota Land Cruiser',
                'capacity' => 7,
                'available' => true,
            ],
            [
                'registration_number' => 'KDD 267P',
                'model' => 'Nissan X-Trail',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDR 350P',
                'model' => 'Mitsubishi Pajero',
                'capacity' => 7,
                'available' => true,
            ],
            [
                'registration_number' => 'KDP 996Y',
                'model' => 'Toyota RAV4',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDR 353P',
                'model' => 'Subaru Forester',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDR 352P',
                'model' => 'Toyota Hiace',
                'capacity' => 14,
                'available' => true,
            ],
            [
                'registration_number' => 'KDR 304P',
                'model' => 'Isuzu D-Max',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KCX 033Z',
                'model' => 'Toyota Prado',
                'capacity' => 7,
                'available' => true,
            ],
            [
                'registration_number' => 'KDD 267U',
                'model' => 'Nissan Navara',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDP 995Y',
                'model' => 'Toyota Corolla',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDD 201U',
                'model' => 'Mazda CX-5',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDA 610P',
                'model' => 'Toyota Fortuner',
                'capacity' => 7,
                'available' => true,
            ],
            [
                'registration_number' => 'KDR 363P',
                'model' => 'Mitsubishi Outlander',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDR 305P',
                'model' => 'Toyota Harrier',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDP 994Y',
                'model' => 'Honda CR-V',
                'capacity' => 5,
                'available' => true,
            ],
            [
                'registration_number' => 'KDP 996P',
                'model' => 'Toyota RAV4 (Secondary)',
                'capacity' => 5,
                'available' => true,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}