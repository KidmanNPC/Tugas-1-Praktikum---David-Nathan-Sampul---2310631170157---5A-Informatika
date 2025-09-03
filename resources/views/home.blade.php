<!DOCTYPE html>
<html lang="en" class="bg-gray-900">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Framework</title>
    @vite('resources/css/app.css')
    <style>
        #welcome-card,
        #main-content {
            transition: all 0.7s ease-in-out;
        }
    </style>
</head>

<body class="relative">

    <nav class="fixed top-0 left-0 w-full bg-gray-800/80 backdrop-blur-sm shadow-md text-start p-4 z-20 flex justify-between items-center">
        <div>
            <a href="/home" class="font-medium mx-4 text-lg text-white hover:text-sky-600 md:text-sky-800 duration-300" aria-current="page">Home</a> |
            <a href="/laravel" class="font-medium mx-4 text-lg text-white hover:text-sky-400 transition duration-300">Laravel</a>
        </div>
        <div>
            <span class="font-medium text-lg text-white mr-4 hover:text-sky-600 md:text-sky-600 duration-300">Nate</span>
        </div>
    </nav>

    <section class="h-screen relative z-10 flex items-center justify-center">
        <img src="{{ asset(path: 'images/heroes.jpg') }}" alt="Background"
            class="absolute top-0 left-0 w-full h-full object-cover z-0">

        <div class="absolute bottom-0 left-0 w-full h-32 z-10 bg-gradient-to-b from-transparent to-gray-900"></div>

        <div id="welcome-card" class="group relative z-20 text-center transition-transform duration-300 ease-in-out hover:scale-105">
            <div class="text-white p-8 rounded-full transition-all duration-300 ease-in-out group-hover:bg-gradient-to-br group-hover:from-sky-500">
                <h1 class="text-5xl font-bold">F R A M E W O R K </h1>
            </div>
        </div>
    </section>

    <section id="main-content" class="opacity-0 transform translate-y-10 bg-gray-900">
        <div class="max-w-4xl mx-auto my-10 p-8 bg-gray-800/80 rounded-lg shadow-xl text-white backdrop-blur-sm">
            <h1 class="text-4xl font-bold mb-4 border-b border-gray-600 pb-2 text-white">Framework Web</h1>
            <p class="mb-4">Framework web adalah <b>kerangka kerja</b> yang membantu developer membangun website atau aplikasi web dengan lebih cepat, terstruktur, dan mudah dipelihara.</p>
            <p class="mb-6">Ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol.</p>

            <h2 class="text-2xl font-semibold mb-3"><b>Manfaat Framework Web</b></h2>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li><b>Mempercepat pengembangan</b> - sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
                <li><b>Kode lebih terstruktur</b> - mudah dibaca, dipahami, dan dipelihara.</li>
                <li><b>Keamanan lebih baik</b> - banyak framework melindungi dari SQL Injection, XSS, CSRF, dll.</li>
                <li><b>Mendukung kerja tim</b> - standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
            </ul>

            <h2 class="text-2xl font-semibold mb-3"><b>Contoh Framework Web Populer</b></h2>
            <ul class="list-disc list-inside space-y-2">
                <li>Laravel (PHP)</li>
                <li>Django (Python)</li>
                <li>Express.js (Node.js)</li>
                <li>Spring Boot (Java)</li>
                <li>React.js (JavaScript - Frontend)</li>
            </ul>
        </div>
    </section>

    <footer class="bg-gray-900 pb-4">
        <p class="text-sm font-semibold text-white text-center">David Nathan | 2025</p>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const welcomeCard = document.querySelector("#welcome-card");
            const content = document.querySelector("#main-content");

            window.addEventListener("scroll", () => {
                const scrollPosition = window.scrollY;

                if (scrollPosition > 50) {
                    welcomeCard.style.opacity = "0";
                    welcomeCard.style.transform = "scale(0.95)";
                    
                    // Tampilkan konten utama
                    content.style.opacity = "1";
                    content.style.transform = "translateY(0)";
                } 
                else {
                    welcomeCard.style.opacity = "1";
                    welcomeCard.style.transform = "scale(1)";
                    
                    content.style.opacity = "0";
                    content.style.transform = "translateY(50px)";
                }
            });
        });
    </script>

</body>
</html>