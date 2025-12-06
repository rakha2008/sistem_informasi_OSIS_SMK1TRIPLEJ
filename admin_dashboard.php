<?php include "admin_header.php"; ?>
<?php include "koneksi.php"; ?>
<?php include "admin_sidebar.php"; ?>

<?php
// Hitung jumlah kegiatan
$kegiatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kegiatanosis"));

// Hitung jumlah pendaftar
$pendaftar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftaran_user"));

// Hitung jumlah admin
$admin = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM admin_login"));
?>

<div class="ml-64 p-10">

    <h1 class="text-4xl font-bold mb-6 text-gray-800">
        Selamat Datang, Administrator 🎉
    </h1>

    <p class="text-gray-600 mb-10">
        Kelola seluruh kegiatan OSIS dan pendaftar melalui panel ini.
    </p>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Card Kegiatan -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-gray-600">Total Kegiatan</p>
            <h2 class="text-4xl font-bold text-red-600 mt-2">
                <?= $kegiatan['total']; ?>
            </h2>
        </div>

        <!-- Card Pendaftar -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-gray-600">Total Pendaftar</p>
            <h2 class="text-4xl font-bold text-red-600 mt-2">
                <?= $pendaftar['total']; ?>
            </h2>
        </div>

        <!-- Card Admin -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-gray-600">Total Admin</p>
            <h2 class="text-4xl font-bold text-red-600 mt-2">
                <?= $admin['total']; ?>
            </h2>
        </div>

    </div>

</div>

</body>
</html>
