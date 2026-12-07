<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_daerah     = trim($_POST['nama_daerah']);
    $jenis           = $_POST['jenis'];
    $ibu_kota        = trim($_POST['ibu_kota']);
    $julukan         = trim($_POST['julukan']);
    $luas            = trim($_POST['luas']);
    $penduduk        = trim($_POST['penduduk']);
    $wisata_unggulan = trim($_POST['wisata_unggulan']);
    $deskripsi       = trim($_POST['deskripsi']);

    $stmt = mysqli_prepare($conn, "INSERT INTO kabupaten_kota (nama_daerah, jenis, ibu_kota, julukan, luas, penduduk, wisata_unggulan, deskripsi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssssss", $nama_daerah, $jenis, $ibu_kota, $julukan, $luas, $penduduk, $wisata_unggulan, $deskripsi);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?pesan=tambah_sukses");
        exit;
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Daerah - Admin InfoRiau</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 flex min-h-screen antialiased">

    <!-- Bilah Samping -->
    <aside class="w-64 bg-emerald-950 text-white flex flex-col justify-between hidden md:flex shrink-0">
        <div>
            <div class="p-6 border-b border-emerald-900 flex items-center gap-3">
                <div class="bg-amber-400 text-emerald-950 p-2 rounded-xl">
                    <i data-lucide="compass" class="w-6 h-6"></i>
                </div>
                <div>
                    <h2 class="font-bold text-lg tracking-tight leading-none">InfoRiau</h2>
                    <span class="text-xs text-emerald-400">Panel Pengelola</span>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 text-sm">
                <a href="dashboard.php" class="flex items-center gap-3 text-emerald-200 hover:bg-emerald-900 hover:text-white px-4 py-3 rounded-xl transition">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    Data Wilayah
                </a>
                <a href="tambah.php" class="flex items-center gap-3 bg-emerald-800/80 text-white px-4 py-3 rounded-xl font-medium">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-amber-400"></i>
                    Tambah Daerah
                </a>
                <a href="../index.php" target="_blank" class="flex items-center gap-3 text-emerald-200 hover:bg-emerald-900 hover:text-white px-4 py-3 rounded-xl transition">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    Lihat Halaman Publik
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-emerald-900">
            <div class="bg-emerald-900/60 p-3.5 rounded-xl mb-3">
                <p class="text-xs text-emerald-400">Masuk sebagai</p>
                <p class="text-sm font-semibold truncate"><?= htmlspecialchars($_SESSION['admin_nama']) ?></p>
            </div>
            <a href="logout.php" class="flex items-center justify-center gap-2 w-full bg-red-500/10 hover:bg-red-600 text-red-300 hover:text-white border border-red-500/30 py-2.5 rounded-xl text-sm font-medium transition">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                Keluar Sesi
            </a>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Tambah Kabupaten / Kota</h1>
                <p class="text-xs text-slate-500">Tambahkan data wilayah administratif baru ke portal InfoRiau</p>
            </div>
            <a href="dashboard.php" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>
        </header>

        <main class="p-6 max-w-4xl w-full mx-auto">
            <?php if ($error) : ?>
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl mb-6">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 sm:p-8 space-y-6">
                    
                    <!-- Bagian 1: Identitas Wilayah -->
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-4 flex items-center gap-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                            Identitas Wilayah
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Nama Daerah *</label>
                                <input type="text" name="nama_daerah" required placeholder="Contoh: Kabupaten Bengkalis" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Jenis Wilayah *</label>
                                <select name="jenis" required class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                                    <option value="Kabupaten">Kabupaten</option>
                                    <option value="Kota">Kota</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Ibu Kota Daerah *</label>
                                <input type="text" name="ibu_kota" required placeholder="Contoh: Bengkalis" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Julukan Daerah</label>
                                <input type="text" name="julukan" placeholder="Contoh: Negeri Junjungan" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Bagian 2: Statistik Geografis -->
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-4 flex items-center gap-2">
                            <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                            Statistik Geografis & Penduduk
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Luas Wilayah</label>
                                <input type="text" name="luas" placeholder="Contoh: 6.975,41 km²" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Jumlah Penduduk</label>
                                <input type="text" name="penduduk" placeholder="Contoh: ± 650 Ribu Jiwa" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Bagian 3: Pariwisata & Profil -->
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-4 flex items-center gap-2">
                            <i data-lucide="compass" class="w-4 h-4"></i>
                            Profil & Pariwisata Unggulan
                        </h2>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Wisata Unggulan</label>
                                <input type="text" name="wisata_unggulan" placeholder="Contoh: Pantai Selat Baru, Hutan Mangrove" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Deskripsi Singkat</label>
                                <textarea name="deskripsi" rows="4" placeholder="Tuliskan profil singkat mengenai karakteristik dan potensi daerah ini..." class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition"></textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="dashboard.php" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl text-sm font-semibold text-slate-600 transition">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold rounded-xl shadow-sm transition cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4 text-amber-400"></i>
                        Simpan Data Wilayah
                    </button>
                </div>
            </form>
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>