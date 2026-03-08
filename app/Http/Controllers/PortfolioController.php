<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class PortfolioController extends Controller
{
    // Halaman Home/About (utama)
    public function index()
    {
        // Ambil semua projects dari database
        $projects = Project::orderBy('order')->get();
        
        // Data profile
        $profile = (object) [
            'name' => 'Nadhia',
            'full_name' => 'Nadhia Dewi Artifasari',
            'title' => 'D3 Teknik Informatika • PENS 2024',
            'bio' => 'Saya mahasiswa D3 Teknik Informatika di PENS angkatan 2024. Saya memiliki semangat yang tinggi untuk belajar dan mengeksplorasi dunia teknologi informasi. "Dimanapun saya berada, saya ingin menjadi orang yang berguna," saya berusaha untuk memberikan kontribusi positif di sekitar saya.',
            'email' => 'nadhiadewiartifasariabcd@gmail.com',
            'phone' => '+62 856-4935-0457',
            'address' => 'Lamongan, Indonesia',
            'social_links' => [
                'instagram' => 'https://www.instagram.com/nadhiada',
                'youtube' => 'https://youtube.com/@nadhiadewiartifasari',
                'github' => 'https://github.com/nadhiada',
                'linkedin' => 'https://www.linkedin.com/in/nadhia-artifasari-707a49314'
            ]
        ];

        // Data pendidikan
        $educations = [
            (object) ['level' => 'SD', 'school' => 'SDN Sukorejo', 'year' => '2012-2018', 'icon' => 'fa-school', 'description' => 'Sekolah Dasar Negeri Sukorejo, Lamongan'],
            (object) ['level' => 'SMP', 'school' => 'SMPN 1 Turi', 'year' => '2018-2021', 'icon' => 'fa-building', 'description' => 'SMP Negeri 1 Turi, Lamongan'],
            (object) ['level' => 'SMA', 'school' => 'SMAN 1 Lamongan', 'year' => '2021-2024', 'icon' => 'fa-university', 'description' => 'SMA Negeri 1 Lamongan, Jurusan IPA'],
            (object) ['level' => 'D3 TI', 'school' => 'PENS Surabaya', 'year' => '2024-Now', 'icon' => 'fa-laptop-code', 'description' => 'Politeknik Elektronika Negeri Surabaya, D3 Teknik Informatika']
        ];

        // Data hobi (diperkaya)
        $hobbies = [
            (object) [
                'icon' => 'fa-paint-brush',
                'title' => 'Drawing',
                'description' => 'Saya suka menggambar, ketika ada waktu luang saya biasanya memanfaatkannya untuk menggambar. Mulai dari sketsa pensil hingga digital drawing.',
                'tag' => 'Creative',
                'detail' => 'Sudah menggambar sejak SD, aktif mengikuti lomba poster dan ilustrasi.'
            ],
            (object) [
                'icon' => 'fa-database',
                'title' => 'Data Analytics',
                'description' => 'Saya tertarik menganalisis data, membuat visualisasi, dan menggali insight dari database untuk mendukung pengambilan keputusan.',
                'tag' => 'Tech',
                'detail' => 'Menguasai Excel, Google Data Studio, dan dasar-dasar Python untuk analisis data.'
            ],
            (object) [
                'icon' => 'fa-laptop-code',
                'title' => 'Coding',
                'description' => 'Saya tertarik dengan pengembangan web dan selalu ingin belajar teknologi baru seperti Laravel, Vue.js, dan database.',
                'tag' => 'Tech',
                'detail' => 'Pengalaman dengan PHP, Laravel, MySQL, dan sekarang sedang mempelajari JavaScript frameworks.'
            ],
            (object) [
                'icon' => 'fa-camera',
                'title' => 'Photography',
                'description' => 'Mengabadikan momen dan keindahan sekitar melalui lensa kamera, terutama foto landscape dan portrait.',
                'tag' => 'Creative',
                'detail' => 'Menggunakan kamera mirrorless dan smartphone untuk fotografi sehari-hari.'
            ]
        ];

        return view('about', compact('profile', 'educations', 'hobbies', 'projects'));
    }

    // Halaman About (profil lengkap)
    public function about()
    {
        $profile = (object) [
            'name' => 'Nadhia',
            'full_name' => 'Nadhia Dewi Artifasari',
            'title' => 'D3 Teknik Informatika • PENS 2024',
            'bio' => 'Saya mahasiswa D3 Teknik Informatika di PENS angkatan 2024. Saya memiliki semangat yang tinggi untuk belajar dan mengeksplorasi dunia teknologi informasi. "Dimanapun saya berada, saya ingin menjadi orang yang berguna," saya berusaha untuk memberikan kontribusi positif di sekitar saya.',
            'bio_panjang' => 'Lahir dan besar di Lamongan, Jawa Timur. Sejak kecil saya tertarik dengan dunia teknologi dan komputer. Setelah lulus SMA, saya memutuskan untuk melanjutkan pendidikan di bidang Teknik Informatika di PENS Surabaya. Selama kuliah, saya aktif mengikuti berbagai organisasi dan kepanitiaan, serta beberapa lomba di bidang teknologi dan desain. Saya percaya bahwa belajar adalah proses seumur hidup, dan teknologi adalah tools yang powerful untuk menciptakan dampak positif.',
            'email' => 'nadhiadewiartifasariabcd@gmail.com',
            'phone' => '+62 856-4935-0457',
            'address' => 'Lamongan, Indonesia',
            'birth_date' => '15 Mei 2006',
            'birth_place' => 'Lamongan',
            'social_links' => [
                'instagram' => 'https://www.instagram.com/nadhiada',
                'youtube' => 'https://youtube.com/@nadhiadewiartifasari',
                'github' => 'https://github.com/nadhiada',
                'linkedin' => 'https://www.linkedin.com/in/nadhia-artifasari-707a49314'
            ]
        ];

        return view('about', compact('profile'));
    }

    // Halaman Education
    public function education()
    {
        $educations = [
            (object) [
                'level' => 'SD',
                'school' => 'SDN Sukorejo',
                'year' => '2012-2018',
                'icon' => 'fa-school',
                'description' => 'Sekolah Dasar Negeri Sukorejo, Lamongan',
                'activities' => ['Pramuka', 'Lomba Cerdas Cermat'],
                'achievements' => ['Rank 1 Kelas 1-6 SD', 'Juara 1 Cerdas Cermat Agama Tingkat Kecamatan', 'Juara 2 Olimpiade Matematika Tingkat Kecamatan', 'Juara Harapan 1 Cerdas Cermat Agama Tingkat Kabupaten']
            ],
            (object) [
                'level' => 'SMP',
                'school' => 'SMPN 1 Turi',
                'year' => '2018-2021',
                'icon' => 'fa-building',
                'description' => 'SMP Negeri 1 Turi, Lamongan',
                'activities' => ['OSIS', 'Pramuka', 'Drumband'],
                'achievements' => ['Rank 1 Seangkatan']
            ],
            (object) [
                'level' => 'SMA',
                'school' => 'SMAN 1 Lamongan',
                'year' => '2021-2024',
                'icon' => 'fa-university',
                'description' => 'SMA Negeri 1 Lamongan, Jurusan IPA',
                'activities' => ['Paskibra', 'English Club', 'KSN'],
                'achievements' => ['Juara 1 Olimpiade Matematika']
            ],
            (object) [
                'level' => 'D3 TI',
                'school' => 'PENS Surabaya',
                'year' => '2024-Sekarang',
                'icon' => 'fa-laptop-code',
                'description' => 'Politeknik Elektronika Negeri Surabaya, D3 Teknik Informatika',
                'activities' => ['Pemandu LKMM', 'Komunitas Robotic'],
                'achievements' => ['Juara 1 Web Design E-CODE 2025', 'Juara 1 KMIPN VII 2025']
            ]
        ];

        return view('education', compact('educations'));
    }

    // Halaman Hobby
    public function hobby()
    {
        $hobbies = [
            (object) [
                'icon' => 'fa-paint-brush',
                'title' => 'Drawing & Illustration',
                'description' => 'Menggambar adalah cara saya mengekspresikan kreativitas.',
                'tag' => 'Creative',
                'image' => 'drawing.jpg',
                'detail' => 'Sejak kecil saya senang menggambar di waktu senggang. Menggambar membuat saya lebih bebas mengekspresikan ide, baik lewat sketsa sederhana maupun ilustrasi yang lebih detail.'
            ],
            (object) [
                'icon' => 'fa-database',
                'title' => 'Data Analytics',
                'description' => 'Ketertarikan pada data dimulai saat belajar statistik di SMA. Sekarang saya senang mengeksplorasi dataset dan membuat visualisasi yang informatif.',
                'tag' => 'Tech',
                'image' => 'data.jpg',
                'detail' => 'Saya suka bekerja dengan data dan database karena menarik untuk melihat bagaimana data disusun, dikelola, dan digunakan untuk mendapatkan informasi. Mengolah data juga membuat saya belajar lebih teliti dan memahami hubungan antar data yang ada.'
            ],
            (object) [
                'icon' => 'fa-laptop-code',
                'title' => 'Web Development',
                'description' => 'Coding adalah passion utama saya. Saya suka membangun website dari nol dan belajar teknologi baru di dunia web development.',
                'tag' => 'Tech',
                'image' => 'coding.jpg',
                'detail' => 'Menguasai HTML, CSS, JavaScript, PHP, Laravel. Dan selalu belajar untuk perkembangan diri yang lebih matang.'
            ],
            (object) [
                'icon' => 'fa-camera',
                'title' => 'Photography',
                'description' => 'Saya suka memotret karena bisa mengabadikan momen yang menurut saya berharga. Lewat foto, saya bisa menyimpan kenangan dan suasana yang mungkin tidak akan terulang lagi.',
                'tag' => 'Creative',
                'image' => 'photo.jpg',
                'detail' => 'Memotret juga membuat saya lebih memperhatikan hal-hal kecil di sekitar. Kadang momen sederhana justru terasa lebih bermakna ketika berhasil diabadikan.'
            ],
            (object) [
                'icon' => 'fa-book-open',
                'title' => 'Reading',
                'description' => 'Membaca buku adalah cara saya mendapatkan perspektif baru. Saya suka buku self-development, novel, dan buku teknologi.',
                'tag' => 'Knowledge',
                'image' => 'reading.jpg',
                'detail' => ' Dari membaca, saya sering mendapatkan ide baru dan pemahaman yang berbeda tentang banyak hal.'
            ],
            (object) [
                'icon' => 'fa-music',
                'title' => 'Music',
                'description' => 'Musik menemani hari-hari saya. Kadang saya juga belajar main gitar dan bernyanyi untuk relaksasi.',
                'tag' => 'Entertainment',
                'image' => 'music.jpg',
                'detail' => 'Genre favorit: pop, indie, dan instrumental.'
            ]
        ];

        return view('hobby', compact('hobbies'));
    }

    // Halaman Projects
    public function projects()
    {
        $projects = Project::orderBy('order')->get();
        
        // Kelompokkan projects berdasarkan kategori
        $groupedProjects = [
            'IoT & Fullstack' => $projects->whereIn('category', ['IoT Fullstack', 'Web App', 'E-Commerce']),
            'Design & UX' => $projects->where('category', 'UX Design'),
            'Web Design' => $projects->where('category', 'Web Design'),
            'OOP Java' => $projects->where('category', 'OOP Java')
        ];

        return view('projects', compact('projects', 'groupedProjects'));
    }

    // Halaman Contact
    public function contact()
    {
        $profile = (object) [
            'full_name' => 'Nadhia Dewi Artifasari',
            'email' => 'nadhiadewiartifasariabcd@gmail.com',
            'phone' => '+62 856-4935-0457',
            'address' => 'Lamongan, Indonesia',
            'social_links' => [
                'instagram' => 'https://www.instagram.com/nadhiada',
                'youtube' => 'https://youtube.com/@nadhiadewiartifasari',
                'github' => 'https://github.com/nadhiada',
                'linkedin' => 'https://www.linkedin.com/in/nadhia-artifasari-707a49314'
            ]
        ];

        return view('contact', compact('profile'));
    }
}