<?php
// database/seeders/LeaveSeeder.php
namespace Database\Seeders;

use App\Models\Leave;
use App\Models\Driver;
use Illuminate\Database\Seeder;

class LeaveSeeder extends Seeder
{
    public function run()
    {
        $drivers = Driver::all();

        $leaveTypes = ['annual', 'sick', 'maternity', 'paternity', 'compassionate'];
        $statuses = ['pending', 'approved', 'rejected'];

        foreach ($drivers as $driver) {
            // Create 2-4 leave records per driver
            $numberOfLeaves = rand(2, 4);

            for ($i = 0; $i < $numberOfLeaves; $i++) {
                $startDate = now()->subDays(rand(30, 180));
                $endDate = (clone $startDate)->addDays(rand(1, 14));

                Leave::create([
                    'driver_id' => $driver->id,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'type' => $leaveTypes[array_rand($leaveTypes)],
                    'status' => $statuses[array_rand($statuses)],
                    'reason' => $this->generateLeaveReason(),
                ]);
            }
        }
    }

    private function generateLeaveReason()
    {
        $reasons = [
            'Annual leave for rest and relaxation',
            'Medical appointment and recovery',
            'Family emergency requiring attention',
            'Personal matters needing resolution',
            'Maternity leave for childbirth',
            'Paternity leave to support family',
            'Compassionate leave for bereavement',
            'Medical treatment and recovery period',
            'Family vacation and bonding time',
            'Personal development and training',
        ];

        return $reasons[array_rand($reasons)];
    }
}