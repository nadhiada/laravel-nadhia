<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $projects = [
            [
                'title' => 'Monitoring Suara',
                'category' => 'IoT Fullstack',
                'description' => 'Web monitoring tingkat kebisingan berbasis IoT. Fullstack dengan PHP & MySQL, integrasi sensor suara real-time.',
                'icon' => 'fa-microphone-alt',
                'technologies' => ['PHP', 'MySQL', 'IoT', 'Bootstrap'],
                'github_link' => 'https://github.com/nadhiada/monitoring_suara.git',
                'youtube_link' => 'https://youtu.be/2TYgfCZKLzU',
                'is_winner' => false,
                'order' => 1
            ],
            [
                'title' => 'ANAK - Analisis Neuropsikologi & Aktivitas Kognitif',
                'category' => 'UX Design',
                'description' => 'Aplikasi inovatif untuk analisis neuropsikologi anak. Meraih Juara 1 Cipta Inovasi Kategori UX Aksesibilitas di KMIPN VII.',
                'icon' => 'fa-brain',
                'technologies' => ['Figma', 'UX Research', 'Accessibility', 'Prototype'],
                'github_link' => 'https://github.com/nadhiada/ANAK.git',
                'demo_link' => 'https://anak-mu.vercel.app/',
                'is_winner' => true,
                'achievement' => '🏆 Juara 1 KMIPN VII',
                'order' => 2
            ],
            [
                'title' => 'Shopease',
                'category' => 'E-Commerce',
                'description' => 'Aplikasi E-Commerce untuk Praktikum Basis Data Lanjut. Backend menggunakan Node.js (Express) dan Oracle Database.',
                'icon' => 'fa-store',
                'technologies' => ['Node.js', 'Express', 'Oracle', 'EJS'],
                'github_link' => 'https://github.com/nadhiada/ecommerce.git',
                'youtube_link' => 'https://youtu.be/U-pBKJI8dLw',
                'is_winner' => false,
                'order' => 3
            ],
            [
                'title' => 'MINDSPACE',
                'category' => 'Web Design',
                'description' => 'Portal kesehatan mental untuk remaja dengan desain modern dan responsif. Meraih Juara 1 Web Design di E-CODE PENS 2025.',
                'icon' => 'fa-heart',
                'technologies' => ['HTML', 'CSS', 'JavaScript'],
                'github_link' => 'https://github.com/nadhiada/MindSpace.git',
                'demo_link' => 'https://teamfighters.vercel.app/',
                'is_winner' => true,
                'achievement' => '🏆 Juara 1 E-CODE PENS 2025',
                'order' => 4
            ],
            [
                'title' => 'OutfitMate',
                'category' => 'Web App',
                'description' => 'Fashion assistant untuk merencanakan dan menata outfit. Fullstack PHP dengan desain modern dan intuitif.',
                'icon' => 'fa-tshirt',
                'technologies' => ['PHP', 'MySQL', 'Bootstrap', 'JavaScript'],
                'github_link' => 'https://github.com/nadhiada/outfitmate.git',
                'is_winner' => false,
                'order' => 5
            ],
            [
                'title' => 'Sistem Pengiriman Paket',
                'category' => 'OOP Java',
                'description' => 'Aplikasi desktop untuk manajemen pengiriman paket. Dibangun dengan Java murni untuk matakuliah OOP.',
                'icon' => 'fa-box',
                'technologies' => ['Java', 'OOP', 'Desktop', 'File Based'],
                'github_link' => 'https://github.com/nadhiada/pengirimanpaket.git',
                'is_winner' => false,
                'order' => 6
            ],
            [
                'title' => 'Manajemen Gudang',
                'category' => 'OOP Java',
                'description' => 'Sistem manajemen inventaris gudang berbasis Java. Proyek matakuliah OOP dengan konsep CRUD dan GUI.',
                'icon' => 'fa-warehouse',
                'technologies' => ['Java', 'OOP', 'GUI', 'File System'],
                'github_link' => 'https://github.com/nadhiada/ManajemenGudang.git',
                'is_winner' => false,
                'order' => 7
            ]
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}