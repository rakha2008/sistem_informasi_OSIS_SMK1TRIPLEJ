<?php 
include "admin_header.php"; 
include "admin_sidebar.php"; 
include "koneksi.php"; 
?>

<!-- TAILWIND -->
<script src="https://cdn.tailwindcss.com"></script>

<style>
    .content-wrapper {
        margin-left: 260px;
    }
</style>

<div class="content-wrapper p-6 bg-gray-100 min-h-screen">

<?php
// DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kegiatanosis WHERE id_kegiatan=$id");
    echo "<script>window.location='admin_kegiatan.php';</script>";
    exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];
    $deskripsi = $_POST['deskripsi'];

    if ($_FILES['foto_baru']['name'] != "") {
        $foto = $_FILES['foto_baru']['name'];
        move_uploaded_file($_FILES['foto_baru']['tmp_name'], "img/".$foto);
    } else {
        $foto = $_POST['foto_lama'];
    }

    mysqli_query($koneksi, "UPDATE kegiatanosis SET 
        judul='$judul',
        kategori='$kategori',
        tanggal='$tanggal',
        lokasi='$lokasi',
        deskripsi='$deskripsi',
        foto='$foto'
    WHERE id_kegiatan=$id");

    echo "<script>window.location='admin_kegiatan.php';</script>";
    exit;
}

// TAMBAH
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "img/".$foto);

    mysqli_query($koneksi, "INSERT INTO kegiatanosis VALUES(
        '', '$judul', '$kategori', '$tanggal', '$lokasi', '$deskripsi', '$foto'
    )");

    echo "<script>window.location='admin_kegiatan.php';</script>";
    exit;
}
?>

<h2 class="text-2xl font-bold mb-4">Manajemen Kegiatan OSIS</h2>

<!-- FORM TAMBAH -->
<div class="bg-white p-6 rounded-xl shadow mb-6">
    <h3 class="text-xl font-semibold mb-4">Tambah Kegiatan Baru</h3>

    <form method="post" enctype="multipart/form-data" class="space-y-3">

        <input type="text" name="judul" placeholder="Judul"
               class="w-full p-3 border rounded-lg" required>

        <input type="text" name="kategori" placeholder="Kategori"
               class="w-full p-3 border rounded-lg" required>

        <input type="date" name="tanggal"
               class="w-full p-3 border rounded-lg" required>

        <input type="text" name="lokasi" placeholder="Lokasi"
               class="w-full p-3 border rounded-lg" required>

        <textarea name="deskripsi" placeholder="Deskripsi kegiatan..."
                  class="w-full p-3 border rounded-lg" required></textarea>

        <input type="file" name="foto"
               class="w-full p-3 border rounded-lg" required>

        <button name="tambah"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Tambah
        </button>

    </form>
</div>

<!-- DATA TABEL -->
<div class="bg-white p-6 rounded-xl shadow">

    <h3 class="text-xl font-semibold mb-4">Data Kegiatan</h3>

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 rounded-lg overflow-hidden">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3 text-left">Kategori</th>
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-left">Lokasi</th>
                    <th class="p-3 text-left">Deskripsi</th>
                    <th class="p-3 text-left">Foto</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM kegiatanosis ORDER BY id_kegiatan DESC");
                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3"><?= $d['judul'] ?></td>
                    <td class="p-3"><?= $d['kategori'] ?></td>
                    <td class="p-3"><?= $d['tanggal'] ?></td>
                    <td class="p-3"><?= $d['lokasi'] ?></td>
                    <td class="p-3"><?= $d['deskripsi'] ?></td>
                    <td class="p-3">
                        <img src="img/<?= $d['foto'] ?>" class="w-20 h-20 object-cover rounded-lg">
                    </td>
                    <td class="p-3 text-center">
                        <button onclick="editData(
                            '<?= $d['id_kegiatan'] ?>',
                            '<?= htmlspecialchars($d['judul'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($d['kategori'], ENT_QUOTES) ?>',
                            '<?= $d['tanggal'] ?>',
                            '<?= htmlspecialchars($d['lokasi'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($d['deskripsi'], ENT_QUOTES) ?>',
                            '<?= $d['foto'] ?>'
                        )"
                        class="px-4 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</button>

                            <a href="<?= $_SERVER['PHP_SELF']; ?>?hapus=<?= $d['id_kegiatan'] ?>"
                        onclick="return confirm('Hapus kegiatan ini?')"
                        class="px-4 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                        Hapus
                        </a>

                    </td>
                </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>

</div>

<!-- EDIT FORM -->
<div id="editForm" class="bg-white p-6 rounded-xl shadow mt-6 hidden">

    <h3 class="text-xl font-semibold mb-4">Edit Kegiatan</h3>

    <form method="post" enctype="multipart/form-data" class="space-y-3">
        <input type="hidden" name="id" id="edit_id">
        <input type="hidden" name="foto_lama" id="edit_foto_lama">

        <input type="text" name="judul" id="edit_judul" class="w-full p-3 border rounded-lg">

        <input type="text" name="kategori" id="edit_kategori" class="w-full p-3 border rounded-lg">

        <input type="date" name="tanggal" id="edit_tanggal"
               class="w-full p-3 border rounded-lg">

        <input type="text" name="lokasi" id="edit_lokasi" class="w-full p-3 border rounded-lg">

        <textarea name="deskripsi" id="edit_deskripsi"
                  class="w-full p-3 border rounded-lg"></textarea>

        <input type="file" name="foto_baru"
               class="w-full p-3 border rounded-lg">

        <button name="update"
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            Update
        </button>
    </form>

</div>

</div>

<script>
function editData(id, judul, kategori, tanggal, lokasi, deskripsi, foto) {
    document.getElementById('editForm').classList.remove('hidden');
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_judul').value = judul;
    document.getElementById('edit_kategori').value = kategori;
    document.getElementById('edit_tanggal').value = tanggal;
    document.getElementById('edit_lokasi').value = lokasi;
    document.getElementById('edit_deskripsi').value = deskripsi;
    document.getElementById('edit_foto_lama').value = foto;
}
</script>
