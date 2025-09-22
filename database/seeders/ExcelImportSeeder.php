<?php
// database/seeders/ExcelImportSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Workshop;
use App\Models\Driver;
use App\Models\Vehicle;

class ExcelImportSeeder extends Seeder
{
    public function run()
    {
        // This would typically read from an Excel file
        // For now, we'll use the data from the provided Excel content
        
        $excelData = [
            [
                'driver' => 'Arnold Yator',
                'workshop' => 'Nandi tree Planting',
                'date' => '2025-07-15',
                'location' => 'Nandi Hills',
                'days' => 2,
                'amount' => 12600,
                'vehicle' => 'KDA 659P'
            ],
            // Add all other rows from your Excel here
        ];

        foreach ($excelData as $row) {
            $driver = Driver::where('name', $row['driver'])->first();
            $vehicle = Vehicle::where('registration_number', $row['vehicle'])->first();
            
            if ($driver) {
                $workshop = Workshop::firstOrCreate(
                    ['title' => $row['workshop']],
                    [
                        'date' => $row['date'],
                        'location' => $row['location'],
                        'days' => $row['days'],
                        'budget' => $row['amount'] * 2, // Example calculation
                    ]
                );

                if ($workshop && $vehicle) {
                    $workshop->drivers()->syncWithoutDetaching([
                        $driver->id => [
                            'vehicle_id' => $vehicle->id,
                            'amount_paid' => $row['amount'],
                            'attended' => true
                        ]
                    ]);
                }
            }
        }
    }
}