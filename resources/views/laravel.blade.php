<!DOCTYPE html>
<html lang="en" class="bg-gray-900">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Laravel</title>
    @vite('resources/css/app.css')
    <style>
        #welcome-card,
        #main-content {
            transition: all 0.7s ease-in-out;
        }
    </style>
</head>

<body class="relative">

    <nav class="fixed top-0 left-0 w-full bg-gray-800/80 backdrop-blur-sm shadow-md p-4 z-20 flex justify-between items-center">
        <div>
            <a href="/home"
                class="font-medium mx-4 text-lg text-white hover:text-sky-600 transition duration-300">Home</a> |
            <a href="/laravel"
                class="font-medium mx-4 text-lg text-white hover:text-sky-600 md:text-sky-600 duration-300" aria-current="page">Laravel</a>
        </div>
        <div>
            <span class="font-medium text-lg text-white hover:text-sky-600 md:text-sky-600 duration-300 mr-3">Nate</span>
        </div>
    </nav>

    <section class="h-screen relative z-10 flex items-center justify-center">
        <img src="{{ asset('images/Laravels.jpg') }}" alt="Laravel Background"
            class="absolute top-0 left-0 w-full h-full object-cover z-0">

        <div class="absolute bottom-0 left-0 w-full h-32 z-10 bg-gradient-to-b from-transparent to-gray-900"></div>

        <div id="welcome-card" class="group relative z-20 text-center transition-transform duration-300 ease-in-out hover:scale-105">
            <div class="text-red p-8 rounded-full transition-all duration-300 ease-in-out">
                <h1 class="text-5xl font-bold">L A R A V E L</h1>
            </div>
        </div>
    </section>

    <section id="main-content" class="opacity-0 transform translate-y-10 bg-gray-900">
        <div class="max-w-4xl mx-auto my-10 p-8 bg-gray-800/80 rounded-lg shadow-xl text-white backdrop-blur-sm">
            <h1 class="text-4xl font-bold mb-4 border-b border-gray-600 pb-2 text-teal-400">Apa itu Laravel?</h1>
            <p class="mb-4">Laravel adalah <b>framework aplikasi web berbasis PHP</b> yang dirancang untuk mempermudah developer membangun aplikasi modern.</p>

            <h2 class="text-2xl font-semibold mb-3"><b>Fitur Utama Laravel</b></h2>
            <ul class="list-disc list-inside space-y-2">
                <li><b>MVC (Model-View-Controller)</b> - Membuat kode lebih rapi dan terstruktur.</li>
                <li><b>Sintaks elegan & ekspresif</b> - Mudah dibaca dan dipelihara.</li>
                <li><b>Routing sederhana</b> - Memetakan URL ke fungsi/aksi dengan mudah.</li>
                <li><b>ORM Eloquent</b> - Interaksi dengan database tanpa query SQL mentah.</li>
                <li><b>Fitur bawaan lengkap</b> - Autentikasi, session, middleware, Blade template, API, queue, dan testing.</li>
                <li><b>Ekosistem luas</b> - Banyak package tersedia untuk berbagai kebutuhan.</li>
                <li><b>Komunitas besar</b> - Dokumentasi dan dukungan komunitas melimpah.</li>
            </ul> <br>

            <p class="mb-4">Singkatnya, Laravel adalah alat bantu yang mempercepat dan mempermudah pembulatan aplikasi web dengan PHP, sehingga hasilnya lebih rapi, aman, dan modern.</p>
        </div>
    </section>

    <footer class="bg-gray-900 pb-5">
        <p class="text-sm font-semibold mt-5 text-white text-center">David Nathan | 2025</p>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const welcomeCard = document.querySelector("#welcome-card");
            const content = document.querySelector("#main-content");

            window.addEventListener("scroll", () => {
                const scrollPosition = window.scrollY;

                if (scrollPosition > 50) {
                    // Sembunyikan kartu selamat datang
                    welcomeCard.style.opacity = "0";
                    welcomeCard.style.transform = "scale(0.95)";
                    
                    // Tampilkan konten utama
                    content.style.opacity = "1";
                    content.style.transform = "translateY(0)";
                } else {
                    // Tampilkan kembali kartu selamat datang
                    welcomeCard.style.opacity = "1";
                    welcomeCard.style.transform = "scale(1)";
                    
                    // Sembunyikan kembali konten utama
                    content.style.opacity = "0";
                    content.style.transform = "translateY(50px)";
                }
            });
        });
    </script>

</body>
</html>