<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<!-- EVENT LIST PAGE -->
<section class="pt-28 pb-20 bg-gray-50 px-6 md:px-16">

    <!-- TITLE -->
    <h1 class="text-4xl md:text-5xl font-extrabold text-center text-gray-800 mb-6">
        Daftar Kegiatan OSIS
    </h1>

    <p class="text-center text-gray-600 max-w-3xl mx-auto mb-10">
        Pilih kegiatan OSIS yang ingin kamu ikuti! Mulai dari lomba, aksi sosial, workshop, 
        seminar, dan banyak lagi. Kamu bisa melihat detail serta langsung mendaftar.
    </p>

    <!-- SEARCH + FILTER -->
    <div class="flex flex-col md:flex-row justify-between gap-4 mb-10">

        <!-- SEARCH -->
        <input 
            type="text" 
            placeholder="Cari kegiatan..."
            class="w-full md:w-1/2 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-500 focus:outline-none">

        <!-- FILTER -->
        <select 
            class="px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-500 focus:outline-none">
            <option value="">Semua Kategori</option>
            <option value="Lomba">Lomba</option>
            <option value="Pelatihan">Pelatihan</option>
            <option value="Sosial">Aksi Sosial</option>
            <option value="Seminar">Seminar</option>
        </select>

    </div>


    <!-- EVENT LIST GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <?php
        $data = $koneksi->query("SELECT * FROM kegiatanosis ORDER BY tanggal ASC");

        if ($data->num_rows == 0) {
            echo "<p class='text-center text-gray-500 col-span-3'>Belum ada kegiatan.</p>";
        }

        while ($row = $data->fetch_assoc()) {
        ?>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition shadow-gray-300">

            <!-- FOTO KEGIATAN -->
            <img src="img/<?php echo $row['foto']; ?>" 
                class="w-full h-52 object-cover">

            <div class="p-6">

                <!-- KATEGORI -->
                <span class="text-sm text-pink-600 font-semibold">
                    <?php echo $row['kategori']; ?>
                </span>

                <!-- JUDUL -->
                <h3 class="text-2xl font-bold text-gray-800 mt-1">
                    <?php echo $row['judul']; ?>
                </h3>

                <!-- DESKRIPSI -->
                <p class="mt-3 text-gray-600 leading-relaxed">
                    <?php echo substr($row['deskripsi'], 0, 120); ?>...
                </p>

                <div class="mt-6 flex justify-between items-center">

                    <!-- TANGGAL -->
                    <span class="text-gray-700 font-semibold">
                        <?php echo date("d M Y", strtotime($row['tanggal'])); ?>
                    </span>

                    <div class="flex gap-2">
                        
                        <!-- DETAIL -->
                        <a href="event_detail.php?id_kegiatan=<?php echo $row['id_kegiatan']; ?>" 
                           class="px-3 py-2 bg-gray-700 text-white font-semibold rounded-xl hover:bg-gray-800 transition">
                           Detail
                        </a>

                        <!-- DAFTAR -->
                        <a href="event_user.php?id=<?php echo $row['id_kegiatan']; ?>" 
                           class="px-3 py-2 bg-pink-600 text-white font-semibold rounded-xl hover:bg-pink-700 transition">
                           Daftar
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <?php } ?>

    </div>

</section>

<?php include 'footer.php'; ?>
