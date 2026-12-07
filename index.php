<?php
require 'config/koneksi.php';

// Mengambil data biodata utama Provinsi Riau
$query_provinsi = mysqli_query($conn, "SELECT * FROM profil_provinsi LIMIT 1");
$provinsi = mysqli_fetch_assoc($query_provinsi);

// Mengambil seluruh daftar kabupaten dan kota
$query_daerah = mysqli_query($conn, "SELECT * FROM kabupaten_kota ORDER BY id ASC");
$daftar_daerah = mysqli_fetch_all($query_daerah, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($provinsi['nama_provinsi'] ?? 'Provinsi Riau') ?> - Portal Informasi Daerah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Bilah Navigasi Atas -->
    <nav class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2.5">
                <div class="bg-emerald-800 text-amber-400 p-2 rounded-xl">
                    <i data-lucide="compass" class="w-5 h-5"></i>
                </div>
                <span class="font-bold text-lg text-slate-900 tracking-tight">Info<span class="text-emerald-700">Riau</span></span>
            </a>

            <div class="hidden sm:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="#profil" class="hover:text-emerald-700 transition">Profil Provinsi</a>
                <a href="#wilayah" class="hover:text-emerald-700 transition">Kabupaten & Kota</a>
            </div>

            <a href="admin/login.php" class="inline-flex items-center gap-2 bg-emerald-800 hover:bg-emerald-900 text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-xl transition shadow-sm">
                <i data-lucide="shield-check" class="w-4 h-4 text-amber-400"></i>
                Panel Admin
            </a>
        </div>
    </nav>

    <!-- Bagian Utama Biodata Provinsi -->
    <header id="profil" class="relative bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 text-white pt-16 pb-28 px-6 overflow-hidden">
        <div class="max-w-6xl mx-auto relative z-10">
            <div class="inline-flex items-center gap-2 bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider mb-5">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                <?= htmlspecialchars($provinsi['julukan'] ?? 'Bumi Lancang Kuning') ?>
            </div>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4">
                <?= htmlspecialchars($provinsi['nama_provinsi'] ?? 'Provinsi Riau') ?>
            </h1>

            <p class="text-emerald-100/90 text-base sm:text-lg max-w-3xl leading-relaxed">
                <?= htmlspecialchars($provinsi['sejarah_singkat'] ?? '') ?>
            </p>
        </div>
    </header>

    <!-- Kartu Ringkasan Statistik Provinsi -->
    <section class="max-w-6xl mx-auto px-6 -mt-16 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white p-6 rounded-2xl shadow-md border border-slate-100 flex items-center gap-4">
                <div class="bg-emerald-100 text-emerald-800 p-3.5 rounded-xl shrink-0">
                    <i data-lucide="landmark" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Ibu Kota Provinsi</p>
                    <p class="text-xl font-bold text-slate-900 mt-0.5"><?= htmlspecialchars($provinsi['ibu_kota'] ?? '-') ?></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md border border-slate-100 flex items-center gap-4">
                <div class="bg-amber-100 text-amber-700 p-3.5 rounded-xl shrink-0">
                    <i data-lucide="map" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Luas Wilayah</p>
                    <p class="text-xl font-bold text-slate-900 mt-0.5"><?= htmlspecialchars($provinsi['luas_wilayah'] ?? '-') ?></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md border border-slate-100 flex items-center gap-4">
                <div class="bg-blue-100 text-blue-700 p-3.5 rounded-xl shrink-0">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Jumlah Penduduk</p>
                    <p class="text-xl font-bold text-slate-900 mt-0.5"><?= htmlspecialchars($provinsi['jumlah_penduduk'] ?? '-') ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian Daftar Kabupaten & Kota -->
    <main id="wilayah" class="max-w-6xl mx-auto py-16 px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div>
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Eksplorasi Wilayah</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Kabupaten & Kota di Riau</h2>
            </div>

            <!-- Kontrol Filter & Pencarian -->
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="inline-flex bg-slate-200/70 p-1 rounded-xl text-xs font-semibold" id="filterKategori">
                    <button type="button" data-filter="semua" class="tombol-filter bg-white text-emerald-800 shadow-sm px-3.5 py-2 rounded-lg transition">Semua</button>
                    <button type="button" data-filter="Kota" class="tombol-filter text-slate-600 hover:text-slate-900 px-3.5 py-2 rounded-lg transition">Kota</button>
                    <button type="button" data-filter="Kabupaten" class="tombol-filter text-slate-600 hover:text-slate-900 px-3.5 py-2 rounded-lg transition">Kabupaten</button>
                </div>

                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                    <input type="text" id="inputPencarian" placeholder="Cari daerah atau julukan..." class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-emerald-600">
                </div>
            </div>
        </div>

        <!-- Grid Kartu Daerah -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="gridDaerah">
            <?php foreach ($daftar_daerah as $daerah) : ?>
                <article 
                    class="kartu-daerah bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between overflow-hidden"
                    data-nama="<?= htmlspecialchars($daerah['nama_daerah']) ?>"
                    data-jenis="<?= htmlspecialchars($daerah['jenis']) ?>"
                    data-ibukota="<?= htmlspecialchars($daerah['ibu_kota']) ?>"
                    data-julukan="<?= htmlspecialchars($daerah['julukan']) ?>"
                    data-luas="<?= htmlspecialchars($daerah['luas']) ?>"
                    data-penduduk="<?= htmlspecialchars($daerah['penduduk']) ?>"
                    data-wisata="<?= htmlspecialchars($daerah['wisata_unggulan']) ?>"
                    data-deskripsi="<?= htmlspecialchars($daerah['deskripsi']) ?>"
                >
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full <?= $daerah['jenis'] === 'Kota' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?= $daerah['jenis'] === 'Kota' ? 'bg-blue-600' : 'bg-emerald-600' ?>"></span>
                                <?= htmlspecialchars($daerah['jenis']) ?>
                            </span>
                            <span class="text-xs text-slate-400 flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                <?= htmlspecialchars($daerah['ibu_kota']) ?>
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-slate-900"><?= htmlspecialchars($daerah['nama_daerah']) ?></h3>
                        <p class="text-xs font-semibold text-amber-600 mt-0.5 mb-3"><?= htmlspecialchars($daerah['julukan']) ?></p>

                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-2 mb-5">
                            <?= htmlspecialchars($daerah['deskripsi']) ?>
                        </p>

                        <div class="grid grid-cols-2 gap-2 pt-4 border-t border-slate-100 text-xs">
                            <div class="bg-slate-50 p-2.5 rounded-xl">
                                <span class="text-slate-400 block">Luas Wilayah</span>
                                <span class="font-semibold text-slate-800"><?= htmlspecialchars($daerah['luas']) ?></span>
                            </div>
                            <div class="bg-slate-50 p-2.5 rounded-xl">
                                <span class="text-slate-400 block">Penduduk</span>
                                <span class="font-semibold text-slate-800"><?= htmlspecialchars($daerah['penduduk']) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-3.5 bg-slate-50/80 border-t border-slate-100">
                        <button type="button" onclick="bukaDetail(this)" class="w-full inline-flex items-center justify-center gap-1.5 text-xs font-bold text-emerald-800 hover:text-emerald-600 transition">
                            Lihat Detail & Wisata Unggulan
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Pesan Kosong Saat Pencarian Tidak Ditemukan -->
        <div id="pesanKosong" class="hidden text-center py-12 bg-white rounded-2xl border border-slate-200 mt-6">
            <i data-lucide="search-x" class="w-10 h-10 text-slate-300 mx-auto mb-2"></i>
            <p class="font-semibold text-slate-700">Daerah tidak ditemukan</p>
            <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian atau kategori wilayah yang lain.</p>
        </div>
    </main>

    <!-- Jendela Detail Daerah -->
    <div id="modalDetail" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden">
            <div class="bg-emerald-900 text-white p-6 flex items-start justify-between">
                <div>
                    <span id="modalJenis" class="inline-block bg-amber-400 text-emerald-950 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase mb-2"></span>
                    <h3 id="modalNama" class="text-2xl font-bold"></h3>
                    <p id="modalJulukan" class="text-sm text-amber-300 font-medium mt-0.5"></p>
                </div>
                <button type="button" onclick="tutupDetail()" class="text-emerald-200 hover:text-white p-1">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="p-6 space-y-5">
                <p id="modalDeskripsi" class="text-sm text-slate-600 leading-relaxed"></p>

                <div class="grid grid-cols-3 gap-3 text-xs">
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="text-slate-400 block mb-0.5">Ibu Kota</span>
                        <span id="modalIbukota" class="font-bold text-slate-800"></span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="text-slate-400 block mb-0.5">Luas</span>
                        <span id="modalLuas" class="font-bold text-slate-800"></span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="text-slate-400 block mb-0.5">Penduduk</span>
                        <span id="modalPenduduk" class="font-bold text-slate-800"></span>
                    </div>
                </div>

                <div class="bg-amber-50/80 border border-amber-200/80 p-4 rounded-xl">
                    <div class="flex items-center gap-2 text-amber-800 font-bold text-xs uppercase tracking-wider mb-1">
                        <i data-lucide="camera" class="w-4 h-4"></i>
                        Wisata Unggulan
                    </div>
                    <p id="modalWisata" class="text-sm text-slate-800 font-medium"></p>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="tutupDetail()" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition">
                    Tutup Informasi
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-8 px-6 text-center text-xs text-slate-500">
        <p class="font-semibold text-slate-700">Portal Informasi Provinsi Riau</p>
        <p class="mt-1">Dibangun menggunakan arsitektur PHP, MySQL, dan Tailwind CSS.</p>
    </footer>

    <script>
        lucide.createIcons();

        let kategoriAktif = 'semua';
        const inputPencarian = document.getElementById('inputPencarian');
        const semuaKartu = document.querySelectorAll('.kartu-daerah');
        const tombolFilter = document.querySelectorAll('.tombol-filter');
        const pesanKosong = document.getElementById('pesanKosong');

        function saringKartu() {
            const kataKunci = inputPencarian.value.toLowerCase();
            let jumlahTampil = 0;

            semuaKartu.forEach(function(kartu) {
                const nama = kartu.dataset.nama.toLowerCase();
                const julukan = kartu.dataset.julukan.toLowerCase();
                const ibukota = kartu.dataset.ibukota.toLowerCase();
                const jenis = kartu.dataset.jenis;

                const cocokKategori = (kategoriAktif === 'semua') || (jenis === kategoriAktif);
                const cocokTeks = nama.includes(kataKunci) || julukan.includes(kataKunci) || ibukota.includes(kataKunci);

                if (cocokKategori && cocokTeks) {
                    kartu.style.display = 'flex';
                    jumlahTampil++;
                } else {
                    kartu.style.display = 'none';
                }
            });

            pesanKosong.style.display = jumlahTampil === 0 ? 'block' : 'none';
        }

        tombolFilter.forEach(function(tombol) {
            tombol.addEventListener('click', function() {
                tombolFilter.forEach(btn => {
                    btn.classList.remove('bg-white', 'text-emerald-800', 'shadow-sm');
                    btn.classList.add('text-slate-600');
                });
                this.classList.add('bg-white', 'text-emerald-800', 'shadow-sm');
                this.classList.remove('text-slate-600');

                kategoriAktif = this.dataset.filter;
                saringKartu();
            });
        });

        inputPencarian.addEventListener('keyup', saringKartu);

        function bukaDetail(tombol) {
            const kartu = tombol.closest('.kartu-daerah');
            document.getElementById('modalJenis').textContent = kartu.dataset.jenis;
            document.getElementById('modalNama').textContent = kartu.dataset.nama;
            document.getElementById('modalJulukan').textContent = kartu.dataset.julukan;
            document.getElementById('modalDeskripsi').textContent = kartu.dataset.deskripsi;
            document.getElementById('modalIbukota').textContent = kartu.dataset.ibukota;
            document.getElementById('modalLuas').textContent = kartu.dataset.luas;
            document.getElementById('modalPenduduk').textContent = kartu.dataset.penduduk;
            document.getElementById('modalWisata').textContent = kartu.dataset.wisata || 'Belum ada data wisata.';

            document.getElementById('modalDetail').classList.remove('hidden');
        }

        function tutupDetail() {
            document.getElementById('modalDetail').classList.add('hidden');
        }

        document.getElementById('modalDetail').addEventListener('click', function(e) {
            if (e.target === this) tutupDetail();
        });
    </script>
</body>
</html>