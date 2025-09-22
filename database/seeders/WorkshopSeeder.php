<?php
// database/seeders/WorkshopSeeder.php
namespace Database\Seeders;

use App\Models\Workshop;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkshopSeeder extends Seeder
{
    public function run()
    {
        // Get all drivers and vehicles for assignment
        $drivers = Driver::all()->keyBy('name');
        $vehicles = Vehicle::all()->keyBy('registration_number');

        $workshops = [
            [
                'title' => 'Nandi tree Planting',
                'date' => '2025-07-15',
                'location' => 'Nandi Hills',
                'days' => 2,
                'budget' => 25200.00,
                'description' => 'Tree planting initiative in Nandi Hills',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Arnold Yator']->id,
                        'vehicle_id' => $vehicles['KDA 659P']->id,
                        'amount_paid' => 12600.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['James Wanjohi']->id,
                        'vehicle_id' => $vehicles['KDR 364P']->id,
                        'amount_paid' => 12600.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Uzalendo Half Marathon',
                'date' => '2025-07-18',
                'location' => 'Eldamaravin',
                'days' => 2,
                'budget' => 25200.00,
                'description' => 'Support for half marathon event',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Farooq Mwihaki']->id,
                        'vehicle_id' => $vehicles['KDD 267P']->id,
                        'amount_paid' => 12600.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['James Wanjohi']->id,
                        'vehicle_id' => $vehicles['KDR 364P']->id,
                        'amount_paid' => 12600.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Kongoni Jitume Hub Launch',
                'date' => '2025-07-20',
                'location' => 'Kongoni, Kwale county',
                'days' => 2,
                'budget' => 12600.00,
                'description' => 'Launch of Jitume Hub in Kongoni',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Jackson Rotich']->id,
                        'vehicle_id' => $vehicles['KDR 350P']->id,
                        'amount_paid' => 12600.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Software partners/ ICT vendors',
                'date' => '2025-07-22',
                'location' => 'Enchula, Kajiado',
                'days' => 3,
                'budget' => 18900.00,
                'description' => 'Meeting with software partners and ICT vendors',
                'drivers' => [
                    [
                        'driver_id' => $drivers['John Kairu']->id,
                        'amount_paid' => 18900.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Development of the project road map for konza complex',
                'date' => '2025-07-21',
                'location' => 'RCR, Kiambu',
                'days' => 5,
                'budget' => 94500.00,
                'description' => 'Project roadmap development workshop',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Frank Moses']->id,
                        'vehicle_id' => $vehicles['KDP 996Y']->id,
                        'amount_paid' => 31500.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['James Wanjohi']->id,
                        'vehicle_id' => $vehicles['KDR 353P']->id,
                        'amount_paid' => 31500.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['Kevin']->id,
                        'vehicle_id' => $vehicles['KDR 352P']->id,
                        'amount_paid' => 31500.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Visit To Thwake Dam',
                'date' => '2025-07-29',
                'location' => 'Wote, Makuaeni',
                'days' => 5,
                'budget' => 63000.00,
                'description' => 'Site visit to Thwake Dam project',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Kevin']->id,
                        'vehicle_id' => $vehicles['KDR 352P']->id,
                        'amount_paid' => 31500.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['John Ng\'ang\'a']->id,
                        'vehicle_id' => $vehicles['KDA 659P']->id,
                        'amount_paid' => 31500.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Visit to Proposed SEZ in Nandi county',
                'date' => '2025-07-30',
                'location' => 'Nandi',
                'days' => 3,
                'budget' => 37800.00,
                'description' => 'Assessment of proposed Special Economic Zone',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Frank Moses']->id,
                        'vehicle_id' => $vehicles['KDP 996Y']->id,
                        'amount_paid' => 18900.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['Ken Onyango']->id,
                        'vehicle_id' => $vehicles['KDR 304P']->id,
                        'amount_paid' => 18900.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Review of pending Partners Payment',
                'date' => '2025-07-29',
                'location' => 'Egerton, Njoro',
                'days' => 5,
                'budget' => 31500.00,
                'description' => 'Meeting to review pending partner payments',
                'drivers' => [
                    [
                        'driver_id' => $drivers['John Limpaso']->id,
                        'vehicle_id' => $vehicles['KDD 267P']->id,
                        'amount_paid' => 31500.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'ERP Training',
                'date' => '2025-08-04',
                'location' => 'Naivasha',
                'days' => 11,
                'budget' => 189900.00,
                'description' => 'Enterprise Resource Planning training workshop',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Farooq Mwihaki']->id,
                        'vehicle_id' => $vehicles['KDD 267U']->id,
                        'amount_paid' => 63300.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['Narrickson Kibaki']->id,
                        'vehicle_id' => $vehicles['KDP 995Y']->id,
                        'amount_paid' => 63300.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['Stephene Musungu']->id,
                        'vehicle_id' => $vehicles['KDD 201U']->id,
                        'amount_paid' => 63300.00,
                        'attended' => true,
                    ],
                ],
            ],
            [
                'title' => 'Devolution Conference',
                'date' => '2025-08-10',
                'location' => 'Homa Bay',
                'days' => 5,
                'budget' => 283500.00,
                'description' => 'National devolution conference',
                'drivers' => [
                    [
                        'driver_id' => $drivers['Lawi Kiplagat']->id,
                        'vehicle_id' => $vehicles['KDA 610P']->id,
                        'amount_paid' => 56700.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['Francis Matheka']->id,
                        'vehicle_id' => $vehicles['KDR 363P']->id,
                        'amount_paid' => 56700.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['Arnold Yator']->id,
                        'vehicle_id' => $vehicles['KDA 659P']->id,
                        'amount_paid' => 56700.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['Jackson Rotich']->id,
                        'vehicle_id' => $vehicles['KDR 350P']->id,
                        'amount_paid' => 56700.00,
                        'attended' => true,
                    ],
                    [
                        'driver_id' => $drivers['John Limpaso']->id,
                        'vehicle_id' => $vehicles['KCX 033Z']->id,
                        'amount_paid' => 56700.00,
                        'attended' => true,
                    ],
                ],
            ],
        ];

        foreach ($workshops as $workshopData) {
            $driversData = $workshopData['drivers'];
            unset($workshopData['drivers']);

            $workshop = Workshop::create($workshopData);

            foreach ($driversData as $driverData) {
                $workshop->drivers()->attach($driverData['driver_id'], [
                    'vehicle_id' => $driverData['vehicle_id'] ?? null,
                    'amount_paid' => $driverData['amount_paid'],
                    'attended' => $driverData['attended'],
                ]);
            }
        }
    }
}