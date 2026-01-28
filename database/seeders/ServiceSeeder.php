<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'General Consultation',
                'description' => 'Basic health consultation and check-up',
                'price' => 50.00,
                'duration_minutes' => 30,
                'category' => 'General',
                'icon' => 'stethoscope',
            ],
            [
                'name' => 'Dental Cleaning',
                'description' => 'Professional teeth cleaning and plaque removal',
                'price' => 75.00,
                'duration_minutes' => 45,
                'category' => 'Dental',
                'icon' => 'tooth',
            ],
            [
                'name' => 'Eye Examination',
                'description' => 'Complete eye health examination and vision testing',
                'price' => 60.00,
                'duration_minutes' => 45,
                'category' => 'Ophthalmology',
                'icon' => 'eye',
            ],
            [
                'name' => 'Dermatology Consultation',
                'description' => 'Skin health consultation and treatment planning',
                'price' => 65.00,
                'duration_minutes' => 30,
                'category' => 'Dermatology',
                'icon' => 'skin',
            ],
            [
                'name' => 'Physiotherapy Session',
                'description' => 'Physical therapy and rehabilitation',
                'price' => 70.00,
                'duration_minutes' => 60,
                'category' => 'Rehabilitation',
                'icon' => 'activity',
            ],
            [
                'name' => 'Blood Test',
                'description' => 'Complete blood work and analysis',
                'price' => 40.00,
                'duration_minutes' => 15,
                'category' => 'Laboratory',
                'icon' => 'droplet',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
