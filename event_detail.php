<?php 
    include 'koneksi.php';
    include 'header.php';

   if (!isset($_GET['id_kegiatan'])) {
    echo "<p class='text-center mt-10 text-red-600'>ID kegiatan tidak ditemukan.</p>";
    exit;
}

$id = $_GET['id_kegiatan'];

$query = mysqli_query($koneksi, "SELECT * FROM kegiatanosis WHERE id_kegiatan='$id'");
$data = mysqli_fetch_assoc($query);


    if (!$data) {
        echo "<p class='text-center mt-10 text-red-600'>Data kegiatan tidak ditemukan.</p>";
        exit;
    }
?>

<section class="pt-32 pb-20 px-6 md:px-16 bg-gray-50">

    <!-- TITLE -->
    <h1 class="text-4xl md:text-5xl font-extrabold text-center text-gray-800 mb-6">
        <?= $data['judul']; ?>
    </h1>

    <!-- CATEGORY & DATE -->
    <div class="text-center mb-10">
        <span class="bg-red-600 text-white px-4 py-1 rounded-full text-sm">
            <?= $data['kategori']; ?>
        </span>
        <p class="text-gray-600 mt-2 text-lg">
            Tanggal: <span class="font-semibold"><?= $data['tanggal']; ?></span>
        </p>
    </div>

    <!-- IMAGE -->
    <div class="max-w-4xl mx-auto mb-10">
        <img 
            src="img/<?= $data['foto']; ?>" 
            class="w-full h-96 object-cover rounded-2xl shadow-lg"
            alt="Foto Kegiatan"
        >
    </div>

    <!-- DESCRIPTION -->
    <div class="max-w-4xl mx-auto bg-white p-8 md:p-10 shadow-lg rounded-2xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Deskripsi Kegiatan</h2>
        <p class="text-gray-700 leading-relaxed">
            <?= nl2br($data['deskripsi']); ?>
        </p>

        <hr class="my-6">

        <!-- LOCATION -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Lokasi</h2>
        <p class="text-gray-700 text-lg">
            📍 <?= $data['lokasi']; ?>
        </p>

        <!-- BUTTON -->
        <div class="mt-10 text-center">
            <a href="event_user.php?kegiatan=<?= $data['id_kegiatan']; ?>" 
                class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl shadow-md transition">
                Daftar Kegiatan
            </a>
        </div>
    </div>

</section>

<?php include 'footer.php'; ?>
