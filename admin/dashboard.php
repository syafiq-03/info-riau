<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM kabupaten_kota ORDER BY id ASC");
$daftar_daerah = mysqli_fetch_all($query, MYSQLI_ASSOC);

$total_daerah = count($daftar_daerah);
$total_kota = 0;
$total_kabupaten = 0;

foreach ($daftar_daerah as $item) {
    if ($item['jenis'] === 'Kota') {
        $total_kota++;
    } else {
        $total_kabupaten++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - InfoRiau</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 flex min-h-screen">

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
                <a href="dashboard.php" class="flex items-center gap-3 bg-emerald-800/80 text-white px-4 py-3 rounded-xl font-medium">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-amber-400"></i>
                    Data Wilayah
                </a>
                <a href="tambah.php" class="flex items-center gap-3 text-emerald-200 hover:bg-emerald-900 hover:text-white px-4 py-3 rounded-xl transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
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
                <h1 class="text-xl font-bold text-slate-900">Ringkasan Data Provinsi Riau</h1>
                <p class="text-xs text-slate-500">Kelola informasi kabupaten dan kota yang tampil pada portal publik</p>
            </div>
            <a href="tambah.php" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Daerah
            </a>
        </header>

        <main class="p-6 max-w-6xl w-full mx-auto space-y-6">
            <?php if (isset($_GET['pesan'])) : ?>
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <span>
                        <?php
                        if ($_GET['pesan'] === 'tambah_sukses') echo "Data kabupaten atau kota baru berhasil ditambahkan.";
                        elseif ($_GET['pesan'] === 'edit_sukses') echo "Perubahan data daerah berhasil disimpan.";
                        elseif ($_GET['pesan'] === 'hapus_sukses') echo "Data daerah telah dihapus dari database.";
                        ?>
                    </span>
                </div>
            <?php endif; ?>

            <!-- Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                    <div class="bg-emerald-100 text-emerald-700 p-3 rounded-xl">
                        <i data-lucide="map" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Total Wilayah Terdaftar</p>
                        <p class="text-2xl font-bold text-slate-900"><?= $total_daerah ?> Daerah</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                    <div class="bg-blue-100 text-blue-700 p-3 rounded-xl">
                        <i data-lucide="building-2" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Wilayah Administratif Kota</p>
                        <p class="text-2xl font-bold text-slate-900"><?= $total_kota ?> Kota</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                    <div class="bg-amber-100 text-amber-700 p-3 rounded-xl">
                        <i data-lucide="trees" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Wilayah Administratif Kabupaten</p>
                        <p class="text-2xl font-bold text-slate-900"><?= $total_kabupaten ?> Kabupaten</p>
                    </div>
                </div>
            </div>

            <!-- Tabel Data dengan Pencarian -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h2 class="font-bold text-slate-800">Daftar Kabupaten & Kota</h2>
                    <div class="relative w-full sm:w-64">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="cariDaerah" placeholder="Cari nama daerah..." class="w-full pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-emerald-600">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm" id="tabelDaerah">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200/80 text-slate-500 text-xs uppercase tracking-wider">
                                <th class="py-3.5 px-5 font-semibold">Daerah</th>
                                <th class="py-3.5 px-4 font-semibold">Status</th>
                                <th class="py-3.5 px-4 font-semibold">Ibu Kota</th>
                                <th class="py-3.5 px-4 font-semibold">Penduduk</th>
                                <th class="py-3.5 px-5 font-semibold text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($daftar_daerah as $row) : ?>
                                <tr class="hover:bg-slate-50/80 transition baris-data">
                                    <td class="py-4 px-5">
                                        <p class="font-semibold text-slate-900 nama-daerah"><?= htmlspecialchars($row['nama_daerah']) ?></p>
                                        <p class="text-xs text-amber-600 font-medium"><?= htmlspecialchars($row['julukan']) ?></p>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full <?= $row['jenis'] === 'Kota' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                                            <span class="w-1.5 h-1.5 rounded-full <?= $row['jenis'] === 'Kota' ? 'bg-blue-600' : 'bg-emerald-600' ?>"></span>
                                            <?= htmlspecialchars($row['jenis']) ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-slate-600"><?= htmlspecialchars($row['ibu_kota']) ?></td>
                                    <td class="py-4 px-4 text-slate-600"><?= htmlspecialchars($row['penduduk']) ?></td>
                                    <td class="py-4 px-5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="inline-flex items-center gap-1 text-xs font-semibold bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-3 py-1.5 rounded-lg transition">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                Edit
                                            </a>
                                            <button type="button" onclick="bukaModalHapus(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_daerah'], ENT_QUOTES) ?>')" class="inline-flex items-center gap-1 text-xs font-semibold bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                 Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <!-- Jendela Konfirmasi Hapus -->
    <div id="modalHapus" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden p-6 text-center">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Hapus Data Wilayah?</h3>
            <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                Anda akan menghapus <strong id="namaDaerahHapus" class="text-slate-800"></strong> secara permanen dari database. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-6 flex items-center justify-center gap-3">
                <button type="button" onclick="tutupModalHapus()" class="flex-1 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <a id="linkKonfirmasiHapus" href="#" class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    Ya, Hapus Data
                </a>
            </div>
        </div>
    </div>
    <script>
        lucide.createIcons();

        document.getElementById('cariDaerah').addEventListener('keyup', function() {
            const kataKunci = this.value.toLowerCase();
            const baris = document.querySelectorAll('.baris-data');

            baris.forEach(function(item) {
                const teks = item.textContent.toLowerCase();
                item.style.display = teks.includes(kataKunci) ? '' : 'none';
            });
        });

        function bukaModalHapus(id, nama) {
            document.getElementById('namaDaerahHapus').textContent = nama;
            document.getElementById('linkKonfirmasiHapus').href = 'hapus.php?id=' + id;
            document.getElementById('modalHapus').classList.remove('hidden');
        }

        function tutupModalHapus() {
            document.getElementById('modalHapus').classList.add('hidden');
        }
    </script>
</body>
</html>