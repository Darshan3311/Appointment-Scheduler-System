<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Provider;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'General Consultation',
                'description' => 'Standard medical consultation',
                'duration' => 30,
                'price' => 50.00,
                'status' => 'active'
            ],
            [
                'name' => 'Physical Examination',
                'description' => 'Complete physical check-up',
                'duration' => 45,
                'price' => 75.00,
                'status' => 'active'
            ],
            [
                'name' => 'Follow-up Visit',
                'description' => 'Post-treatment follow-up',
                'duration' => 20,
                'price' => 30.00,
                'status' => 'active'
            ],
            [
                'name' => 'Skin Analysis',
                'description' => 'Detailed skin condition analysis',
                'duration' => 40,
                'price' => 80.00,
                'status' => 'active'
            ],
        ];

        foreach ($services as $serviceData) {
            $service = Service::create($serviceData);
            
            // Link services to providers
            // General Consultation and Physical Examination - All providers
            if (in_array($service->name, ['General Consultation', 'Physical Examination'])) {
                $providers = Provider::all();
                foreach ($providers as $provider) {
                    $provider->services()->attach($service->id);
                }
            }
            
            // Follow-up Visit - Dr. Sarah and Dr. Michael
            if ($service->name === 'Follow-up Visit') {
                $providers = Provider::whereIn('name', ['Dr. Sarah Johnson', 'Dr. Michael Chen'])->get();
                foreach ($providers as $provider) {
                    $provider->services()->attach($service->id);
                }
            }
            
            // Skin Analysis - Only Dr. Emily (Dermatologist)
            if ($service->name === 'Skin Analysis') {
                $provider = Provider::where('name', 'Dr. Emily Rodriguez')->first();
                if ($provider) {
                    $provider->services()->attach($service->id);
                }
            }
        }
    }
}
