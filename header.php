<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSIS SMK 1 TRIPLE J</title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- OPTIONAL: SMOOTH SCROLL & TRANSITION -->
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR FIXED -->
<nav class="fixed top-0 left-0 w-full z-50 bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LOGO -->
        <a href="index.php" class="flex items-center gap-3">
            <img src="img/osis.png" class="w-10 h-10" alt="">
            <span class="font-extrabold text-xl tracking-wide">
                OSIS SMK 1 TRIPLE J
            </span>
        </a>

        <!-- DESKTOP MENU -->
        <div class="hidden md:flex gap-8 text-lg font-semibold">

            <a href="index.php" class="hover:text-pink-600 transition">Beranda</a>
            <a href="profil_pengurus.php" class="hover:text-pink-600 transition">Pengurus</a>
            <a href="event.php" class="hover:text-pink-600 transition">Event</a>
            <a href="dokumentasi.php" class="hover:text-pink-600 transition">Dokumentasi</a>

        </div>

        <!-- MOBILE MENU BUTTON -->
        <button id="menuBtn" class="md:hidden text-3xl">
            ☰
        </button>
    </div>

    <!-- MOBILE MENU -->
    <div id="menuMobile" class="hidden md:hidden bg-white border-t shadow-md">
        <a href="index.php" class="block px-6 py-3 hover:bg-gray-100">Beranda</a>
        <a href="profil_pengurus.php" class="block px-6 py-3 hover:bg-gray-100">Pengurus</a>
        <a href="event.php" class="block px-6 py-3 hover:bg-gray-100">Event</a>
        <a href="dokumentasi.php" class="block px-6 py-3 hover:bg-gray-100">Dokumentasi</a>
    </div>

</nav>

<script>
// MOBILE MENU TOGGLE
document.getElementById("menuBtn").addEventListener("click", function () {
    const menu = document.getElementById("menuMobile");
    menu.classList.toggle("hidden");
});
</script>

<!-- SPACER AGAR KONTEN TIDAK TERTUTUP NAVBAR -->
<div class="h-24"></div>
