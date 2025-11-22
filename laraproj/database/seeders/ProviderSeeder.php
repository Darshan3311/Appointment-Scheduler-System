<?php

namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah@clinic.com',
                'phone' => '555-0101',
                'specialty' => 'General Practice',
                'status' => 'active'
            ],
            [
                'name' => 'Dr. Michael Chen',
                'email' => 'michael@clinic.com',
                'phone' => '555-0102',
                'specialty' => 'Pediatrics',
                'status' => 'active'
            ],
            [
                'name' => 'Dr. Emily Rodriguez',
                'email' => 'emily@clinic.com',
                'phone' => '555-0103',
                'specialty' => 'Dermatology',
                'status' => 'active'
            ],
        ];

        foreach ($providers as $provider) {
            Provider::create($provider);
        }
    }
}
