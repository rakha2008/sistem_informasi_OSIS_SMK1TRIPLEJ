<?php
include 'koneksi.php';

// ====================== CREATE ======================
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $kegiatan = $_POST['kegiatan'];
    $alasan = $_POST['alasan'];

    mysqli_query($koneksi, "INSERT INTO pendaftaran_user (nama, kelas, jurusan, kegiatan_id, alasan)
    VALUES ('$nama', '$kelas', '$jurusan', '$kegiatan', '$alasan')");
}

// ====================== UPDATE ======================
if (isset($_POST['update'])) {
    $id = $_POST['id_daftar'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $kegiatan = $_POST['kegiatan'];
    $alasan = $_POST['alasan'];

    mysqli_query($koneksi, "UPDATE pendaftaran_user SET
        nama='$nama',
        kelas='$kelas',
        jurusan='$jurusan',
        kegiatan_id='$kegiatan',
        alasan='$alasan'
        WHERE id_daftar='$id'
    ");
}

// ====================== DELETE ======================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pendaftaran_user WHERE id_daftar='$id'");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Kegiatan OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-6xl mx-auto p-5">

        <h1 class="text-3xl font-bold mb-6 text-purple-900">Daftar Kegiatan OSIS</h1>

        <?php 
        $editMode = false;

        if (isset($_GET['edit'])) {
            $editMode = true;
            $id_edit = $_GET['edit'];
            $editData = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pendaftaran_user WHERE id_daftar='$id_edit'"));
        }
        ?>

        <!-- ====================== FORM ====================== -->
        <div class="bg-white shadow-md p-6 rounded-xl mb-7">

            <h2 class="text-xl font-bold mb-4">
                <?= $editMode ? "Edit Pendaftaran" : "Daftar Kegiatan" ?>
            </h2>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <?php if ($editMode): ?>
                    <input type="hidden" name="id_daftar" value="<?= $editData['id_daftar']; ?>">
                <?php endif; ?>

                <div>
                    <label class="font-semibold">Nama Lengkap</label>
                    <input 
                        type="text" name="nama" required 
                        class="w-full p-2 border rounded-lg"
                        value="<?= $editMode ? $editData['nama'] : '' ?>">
                </div>

                <div>
                    <label class="font-semibold">Kelas</label>
                    <input 
                        type="text" name="kelas" required 
                        class="w-full p-2 border rounded-lg"
                        value="<?= $editMode ? $editData['kelas'] : '' ?>">
                </div>

                <div>
                    <label class="font-semibold">Jurusan</label>
                    <input 
                        type="text" name="jurusan" required 
                        class="w-full p-2 border rounded-lg"
                        value="<?= $editMode ? $editData['jurusan'] : '' ?>">
                </div>

                <div>
                    <label class="font-semibold">Pilih Kegiatan</label>
                    <select name="kegiatan" required class="w-full p-2 border rounded-lg">
                        <option value="">-- pilih kegiatan --</option>

                        <?php 
                        $kegiatan = mysqli_query($koneksi, "SELECT * FROM kegiatanosis ORDER BY tanggal DESC");
                        while ($k = mysqli_fetch_assoc($kegiatan)): 
                        ?>
                        <option 
                            value="<?= $k['id_kegiatan']; ?>"
                            <?= $editMode && $editData['kegiatan_id'] == $k['id_kegiatan'] ? "selected" : "" ?>>
                            <?= $k['judul']; ?>
                        </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="font-semibold">Alasan Mengikuti</label>
                    <textarea name="alasan" required class="w-full p-3 border rounded-lg h-28"><?= $editMode ? $editData['alasan'] : '' ?></textarea>
                </div>

                <div class="md:col-span-2 flex gap-3">
                    <button 
                        type="submit" 
                        name="<?= $editMode ? 'update' : 'tambah'; ?>"
                        class="bg-purple-600 text-white px-5 py-2 rounded-lg">
                        <?= $editMode ? "Update" : "Daftar Sekarang" ?>
                    </button>

                    <?php if ($editMode): ?>
                    <a href="event_user.php" class="bg-gray-500 text-white px-5 py-2 rounded-lg">Batal</a>
                    <?php endif; ?>
                </div>

            </form>

        </div>

        <!-- ====================== TABEL ====================== -->
        <div class="bg-white shadow-md p-6 rounded-xl">

            <h2 class="text-xl font-bold mb-4">Data Pendaftar</h2>

            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-sm text-left">
                        <th class="p-3 border">Nama</th>
                        <th class="p-3 border">Kelas</th>
                        <th class="p-3 border">Jurusan</th>
                        <th class="p-3 border">Kegiatan</th>
                        <th class="p-3 border">Alasan</th>
                        <th class="p-3 border text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $data = mysqli_query($koneksi, 
                    "SELECT p.*, k.judul 
                     FROM pendaftaran_user p
                     JOIN kegiatanosis k ON p.kegiatan_id = k.id_kegiatan
                     ORDER BY p.id_daftar DESC");

                    while ($row = mysqli_fetch_assoc($data)):
                    ?>
                    <tr class="text-sm">
                        <td class="p-3 border"><?= $row['nama']; ?></td>
                        <td class="p-3 border"><?= $row['kelas']; ?></td>
                        <td class="p-3 border"><?= $row['jurusan']; ?></td>
                        <td class="p-3 border"><?= $row['judul']; ?></td>
                        <td class="p-3 border"><?= $row['alasan']; ?></td>

                        <td class="p-3 border text-center">
                            <a href="event_user.php?edit=<?= $row['id_daftar']; ?>" 
                               class="text-blue-600 font-semibold">Edit</a>
                            |
                            <a href="event_user.php?hapus=<?= $row['id_daftar']; ?>" 
                               onclick="return confirm('Yakin hapus data ini?')"
                               class="text-red-600 font-semibold">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
