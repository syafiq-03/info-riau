<?php
session_start();
require '../config/koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, password, nama_lengkap FROM users_admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin  = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama_lengkap'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau kata sandi yang Anda masukkan tidak sesuai.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - InfoRiau</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex items-center justify-center p-4 sm:p-6 antialiased">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-2">
        
        <!-- Panel Kiri: Identitas Visual -->
        <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 text-white p-10 relative overflow-hidden">
            <div class="relative z-10">
                <a href="../index.php" class="inline-flex items-center gap-2.5">
                    <div class="bg-amber-400 text-emerald-950 p-2 rounded-xl">
                        <i data-lucide="compass" class="w-6 h-6"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight">Info<span class="text-amber-400">Riau</span></span>
                </a>
            </div>

            <div class="relative z-10 my-auto py-8">
                <span class="inline-flex items-center gap-1.5 bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-4">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    Akses Terproteksi
                </span>
                <h2 class="text-3xl font-extrabold leading-tight mb-3">
                    Portal Pengelola Data Provinsi Riau
                </h2>
                <p class="text-sm text-emerald-100/80 leading-relaxed">
                    Kelola informasi profil daerah, statistik kependudukan, serta destinasi wisata unggulan kabupaten dan kota di Bumi Lancang Kuning.
                </p>
            </div>

            <div class="relative z-10 pt-6 border-t border-emerald-800/80 flex items-center justify-between text-xs text-emerald-300">
                <span>&copy; 2026 InfoRiau</span>
                <span>Sistem Informasi Daerah</span>
            </div>
        </div>

        <!-- Panel Kanan: Formulir Login -->
        <div class="p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-8">
                <a href="../index.php" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700 transition mb-6">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali ke Beranda
                </a>

                <div class="flex items-center gap-2.5 lg:hidden mb-4">
                    <div class="bg-emerald-800 text-amber-400 p-2 rounded-xl">
                        <i data-lucide="compass" class="w-5 h-5"></i>
                    </div>
                    <span class="font-bold text-lg text-slate-900">Info<span class="text-emerald-700">Riau</span></span>
                </div>

                <h1 class="text-2xl font-bold text-slate-900">Selamat Datang Kembali</h1>
                <p class="text-sm text-slate-500 mt-1">Masukkan kredensial akun administrator Anda untuk melanjutkan.</p>
            </div>

            <?php if ($error) : ?>
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm px-4 py-3 rounded-xl mb-5">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">Username</label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                        <input type="text" id="username" name="username" required autocomplete="username" placeholder="Masukkan username admin" class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">Kata Sandi</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full pl-10 pr-11 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                        <button type="button" id="togglePassword" class="text-slate-400 hover:text-slate-600 absolute right-3.5 top-3 focus:outline-none" title="Tampilkan atau sembunyikan kata sandi">
                            <i data-lucide="eye" id="ikonMata" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold py-3 rounded-xl shadow-sm transition cursor-pointer">
                    <span>Masuk ke Panel Admin</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

    </div>

    <script>
        lucide.createIcons();

        const togglePassword = document.getElementById('togglePassword');
        const inputPassword = document.getElementById('password');
        const ikonMata = document.getElementById('ikonMata');

        togglePassword.addEventListener('click', function () {
            const sedangSembunyi = inputPassword.getAttribute('type') === 'password';
            inputPassword.setAttribute('type', sedangSembunyi ? 'text' : 'password');
            ikonMata.setAttribute('data-lucide', sedangSembunyi ? 'eye-off' : 'eye');
            lucide.createIcons();
        });
    </script>
</body>
</html>