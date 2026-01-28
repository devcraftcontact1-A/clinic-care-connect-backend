<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. Ahmed El-Kholy',
                'specialty' => 'General Medicine',
                'bio' => 'Experienced general practitioner with 15 years in patient care and diagnosis',
                'phone' => '0123456789',
                'email' => 'dr.ahmed@clinic.com',
                'photo_url' => 'https://i.pravatar.cc/150?img=1',
                'experience_years' => 15,
                'rating' => 4.8,
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Fatima Al-Rashid',
                'specialty' => 'Cardiology',
                'bio' => 'Specialist in heart and cardiovascular diseases with 12 years of experience',
                'phone' => '0123456790',
                'email' => 'dr.fatima@clinic.com',
                'photo_url' => 'https://i.pravatar.cc/150?img=2',
                'experience_years' => 12,
                'rating' => 4.9,
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Mohamed Hassan',
                'specialty' => 'Dentistry',
                'bio' => 'Expert dentist specializing in cosmetic and restorative dentistry',
                'phone' => '0123456791',
                'email' => 'dr.mohamed@clinic.com',
                'photo_url' => 'https://i.pravatar.cc/150?img=3',
                'experience_years' => 10,
                'rating' => 4.7,
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Sarah Al-Mansouri',
                'specialty' => 'Ophthalmology',
                'bio' => 'Eye care specialist with expertise in refractive surgery and diagnostics',
                'phone' => '0123456792',
                'email' => 'dr.sarah@clinic.com',
                'photo_url' => 'https://i.pravatar.cc/150?img=4',
                'experience_years' => 8,
                'rating' => 4.6,
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Amira Al-Shafei',
                'specialty' => 'Dermatology',
                'bio' => 'Dermatologist focusing on skin health and aesthetic treatments',
                'phone' => '0123456793',
                'email' => 'dr.amira@clinic.com',
                'photo_url' => 'https://i.pravatar.cc/150?img=5',
                'experience_years' => 7,
                'rating' => 4.8,
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Karim El-Sayed',
                'specialty' => 'Orthopedic Surgery',
                'bio' => 'Orthopedic surgeon specializing in joint and bone treatments',
                'phone' => '0123456794',
                'email' => 'dr.karim@clinic.com',
                'photo_url' => 'https://i.pravatar.cc/150?img=6',
                'experience_years' => 14,
                'rating' => 4.9,
                'is_available' => false,
            ],
        ];

        foreach ($doctors as $doctorData) {
            $doctor = Doctor::create($doctorData);
            
            // Attach random services to doctor
            $services = Service::inRandomOrder()->take(rand(2, 4))->pluck('id')->toArray();
            $doctor->services()->attach($services);
        }
    }
}
