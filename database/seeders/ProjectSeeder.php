<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'Company Website Redesign',
            'slug' => 'company-website-redesign',
            'description' => 'Redesign landing page + CMS untuk meningkatkan conversion rate.',
            'cover_image' => 'projects/website-redesign.jpg',
            'tech_stack' => 'Laravel,Vue,Tailwind,MySQL',
            'project_url' => 'https://example.com',
            'featured' => true
        ]);

        Project::create([
            'title' => 'IoT Smoke Detector',
            'slug' => 'iot-smoke-detector',
            'description' => 'Sistem deteksi asap dengan ESP32 dan notifikasi Telegram.',
            'cover_image' => 'projects/iot-smoke.jpg',
            'tech_stack' => 'ESP32,Laravel,Telegram API',
            'project_url' => null,
            'featured' => false
        ]);
        // tambah sesuai kebutuhan
    }
}
