<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Company\Models\Company;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $exists = Company::where("email", "demo@mlintegration.local")->exists();
        if ($exists) {
            $this->command->info("Demo company already exists");
            return;
        }

        $company = Company::create([
            "name" => "Demo Company",
            "email" => "demo@mlintegration.local",
            "password" => "demo123",
            "third_party_token" => bin2hex(random_bytes(32)),
            "is_active" => true,
            "is_admin" => true,
        ]);

        $this->command->info("Admin created: demo@mlintegration.local / demo123 (admin)");
        $this->command->info("Third-party token: " . $company->third_party_token);
    }
}