<?php

namespace App\Console\Commands;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportSqlFromFactory extends Command
{
    protected $signature = 'export:sql {count=11}';
    protected $description = 'Generate SQL insert statements using model factories';

    public function handle()
    {
        $count = (int) $this->argument('count');
        $filePath = base_path('users.sql');

        $sql = '';
        $startingId = (Patient::max('id') ?? 0) + 10;

        for ($i = 0; $i < $count; $i++) {
            // Create a fake Patient
            $patient = Patient::factory()->make()->toArray();
            $patientId = $startingId + $i;
            $this->info("Patient ID: $patientId");

            // Manually add ID to patient array
            $patientWithId = ['id' => $patientId] + $patient;

            $patientColumns = implode(', ', array_map(fn($col) => "`$col`", array_keys($patientWithId)));
            $patientValues = implode(', ', array_map(fn($val) => is_null($val) ? 'NULL' : "'" . addslashes($val) . "'", array_values($patientWithId)));

            $sql .= "INSERT INTO `patients` ($patientColumns) VALUES ($patientValues);\n";

            // Create corresponding User
            $emailVerifiedAt = now()->format('Y-m-d H:i:s');
            $patientVerifiedAt = now()->format('Y-m-d H:i:s');

            $userModel = User::factory()->make([
                'email' => $patientId . '@email.com',
                'patient_id' => $patientId,
                'password' => \Hash::make('password'),
            ]);

            $user = $userModel->toArray();

            // Manually override date fields with formatted values
            $user['email_verified_at'] = $emailVerifiedAt;
            $user['patient_verified_at'] = $patientVerifiedAt;
            $user['password'] = \Hash::make('password');

            $userColumns = implode(', ', array_map(fn($col) => "`$col`", array_keys($user)));
            $userValues = implode(', ', array_map(fn($val) => is_null($val) ? 'NULL' : "'" . addslashes($val) . "'", array_values($user)));

            $sql .= "INSERT INTO `booking_users` ($userColumns) VALUES ($userValues);\n";
        }

        File::put($filePath, $sql);
        $this->info("SQL file written to: $filePath");
    }

}
