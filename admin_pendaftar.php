<?php
include "admin_header.php"; 
include "admin_sidebar.php"; 
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- Layout Wrapper -->
<div class="flex">

    <!-- Sidebar dari include -->
    <div class="w-64">
        <!-- admin_sidebar.php sudah tampil otomatis -->
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8 ml-64">

        <h2 class="text-3xl font-bold mb-6 text-gray-800">Data Pendaftar Kegiatan</h2>

        <div class="overflow-x-auto shadow-lg rounded-xl bg-white">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <thead class="bg-red-600 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">Nama</th>
                        <th class="py-3 px-4 text-left">Kelas</th>
                        <th class="py-3 px-4 text-left">Jurusan</th>
                        <th class="py-3 px-4 text-left">Kegiatan</th>
                        <th class="py-3 px-4 text-left">Alasan</th>
                        <th class="py-3 px-4 text-left">Tanggal Daftar</th>
                        <th class="py-3 px-4 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    <?php
                    $query = "
                        SELECT p.*, k.judul 
                        FROM pendaftaran_user p
                        LEFT JOIN kegiatanosis k ON p.kegiatan_id = k.id_kegiatan
                        ORDER BY p.id_daftar DESC
                    ";

                    $result = mysqli_query($koneksi, $query);

                    while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4"><?= $row['nama']; ?></td>
                        <td class="py-3 px-4"><?= $row['kelas']; ?></td>
                        <td class="py-3 px-4"><?= $row['jurusan']; ?></td>
                        <td class="py-3 px-4 font-semibold text-gray-700"><?= $row['judul']; ?></td>
                        <td class="py-3 px-4"><?= $row['alasan']; ?></td>
                        <td class="py-3 px-4 text-sm text-gray-500"><?= $row['created_at']; ?></td>
                        
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
