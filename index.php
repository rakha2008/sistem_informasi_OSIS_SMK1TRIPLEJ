<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<body class="bg-gray-100">

    

    <!-- HERO -->
    <section class="relative mt-6 mx-8 rounded-xl overflow-hidden shadow-xl">
        <img src="img/sekolah.jpg" class="w-full">
        <div class="absolute bottom-8 left-8 text-white">
            <h1 class="text-5xl font-extrabold">Kreatif. Komunikatif. Profesional.</h1>
        </div>
    </section>

    <!-- PROFIL SEKOLAH -->
    <section class="mt-10 mx-8 bg-white rounded-xl p-8 shadow">
        <h2 class="text-3xl font-bold mb-3 text-purple-700">Profil Sekolah</h2>
        <p class="text-gray-700 leading-relaxed">
            SMK 1 TRIPLE J merupakan sekolah unggulan yang berfokus pada pengembangan karakter,
            prestasi akademik, dan kreativitas siswa.
        </p>
    </section>

   <!-- SECTION GALERI KEREN -->
<section class="mt-14 bg-purple-900 py-16 px-6 md:px-16 rounded-t-[40px]">

    <h2 class="text-white text-4xl md:text-6xl font-extrabold text-center mb-6">
        Siswa Yang Berprestasi
    </h2>

    <p class="text-white text-center text-lg md:text-xl max-w-4xl mx-auto leading-relaxed">
        <span class="font-bold">OSIS SMK 1 TRIPLE J</span> menjadi wadah berkembangnya siswa yang kreatif,
        aktif, dan berprestasi melalui berbagai kegiatan bermakna dan penuh kolaborasi.
    </p>

    <!-- ANIMATION (fade-in) -->
    <style>
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeIn 1.2s ease forwards;
        }
        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- ABSTRACT / MASONRY GALLERY -->
    <div class="mt-14 columns-2 sm:columns-3 md:columns-4 gap-4 space-y-4">

        <!-- FOTO 1 -->
        <div class="fade-in overflow-hidden rounded-[26px] shadow-lg break-inside-avoid">
            <img src="img/foto1.jpg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

        <!-- FOTO 2 -->
        <div class="fade-in overflow-hidden rounded-[18px] shadow-lg break-inside-avoid">
            <img src="img/foto2.jpg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

        <!-- FOTO 3 -->
        <div class="fade-in overflow-hidden rounded-[32px] shadow-lg break-inside-avoid">
            <img src="img/foto3.jpg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

        <!-- FOTO 4 -->
        <div class="fade-in overflow-hidden rounded-[14px] shadow-lg break-inside-avoid">
            <img src="img/foto4.jpeg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

        <!-- FOTO 5 -->
        <div class="fade-in overflow-hidden rounded-[30px] shadow-lg break-inside-avoid">
            <img src="img/foto5.jpeg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

        <!-- FOTO 6 -->
        <div class="fade-in overflow-hidden rounded-[22px] shadow-lg break-inside-avoid">
            <img src="img/foto6.jpeg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

        <!-- FOTO 7 -->
        <div class="fade-in overflow-hidden rounded-[28px] shadow-lg break-inside-avoid">
            <img src="img/foto7.jpeg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

        <!-- FOTO 8 -->
        <div class="fade-in overflow-hidden rounded-[16px] shadow-lg break-inside-avoid">
            <img src="img/foto8.jpg"
                 class="w-full h-auto transition-all duration-500 hover:scale-105 hover:brightness-110">
        </div>

    </div>

</section>



    <?php include 'footer.php'; ?>

</body>
</html>
