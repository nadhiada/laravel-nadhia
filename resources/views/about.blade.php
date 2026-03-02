<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nadhia Dewi Artifasari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar sederhana -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="text-xl font-semibold text-gray-800">
                    Nadhia's Portfolio
                </div>
                <div>
                    <a href="/" class="text-gray-600 hover:text-gray-900 mr-4">Home</a>
                    <a href="/about" class="text-blue-600 font-semibold">About</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ABOUT SECTION - CUMA INI DOANG -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="md:flex">
                <!-- Foto Profile -->
                <div class="md:w-1/3 bg-gradient-to-b from-blue-500 to-purple-600 p-8 flex items-center justify-center">
                    <div class="w-48 h-48 bg-white rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <img src="{{ asset('img/myphoto.jpg') }}" alt="Profile" class="w-full h-full object-cover">
                    </div>
                </div>
                
                <!-- Info Profile -->
                <div class="md:w-2/3 p-8">
                    <h1 class="text-4xl font-bold text-gray-800 mb-2">
                        Nadhia <span class="text-blue-600">Dewi Artifasari</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-4">D3 Teknik Informatika • PENS 2024</p>
                    
                    <p class="text-gray-700 mb-6 leading-relaxed">
                        Saya mahasiswa D3 Teknik Informatika di PENS angkatan 2024. 
                        Saya memiliki semangat yang tinggi untuk belajar dan mengeksplorasi 
                        dunia teknologi informasi. "Dimanapun saya berada, saya ingin menjadi 
                        orang yang berguna," saya berusaha untuk memberikan kontribusi positif 
                        di sekitar saya.
                    </p>
                    
                    <!-- Social Links -->
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-blue-600 text-2xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-blue-600 text-2xl"><i class="fab fa-github"></i></a>
                        <a href="#" class="text-gray-400 hover:text-blue-600 text-2xl"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-gray-400 hover:text-blue-600 text-2xl"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>