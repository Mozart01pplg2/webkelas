<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SI Reg 2 TUP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Navigasi -->
    <aside class="w-full md:w-64 bg-slate-950 text-slate-300 flex flex-col justify-between shrink-0">
        <div>
            <!-- Brand -->
            <div class="p-6 border-b border-slate-800 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-red-700 to-rose-500 text-white font-extrabold flex items-center justify-center">SI</div>
                <div>
                    <div class="text-white font-bold text-sm">SI REG 2 ADMIN</div>
                    <div class="text-xs text-slate-400">Telkom Univ. Purwokerto</div>
                </div>
            </div>

            <!-- Menu Links -->
            <nav class="p-4 space-y-1.5 text-sm font-medium">
                <a href="dashboard.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'dashboard.php' ? 'bg-red-800 text-white font-semibold' : 'hover:bg-slate-900 hover:text-white' ?>">
                    <span>Dashboard Info</span>
                </a>
                <div class="pt-3 pb-1 px-4 text-[11px] uppercase tracking-wider text-slate-500 font-bold">Kelola Halaman Publik</div>
                
                <a href="profil.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'profil.php' ? 'bg-red-800 text-white font-semibold' : 'hover:bg-slate-900 hover:text-white' ?>">
                    <span>Profil & Pengumuman</span>
                </a>
                <a href="jadwal.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'jadwal.php' ? 'bg-red-800 text-white font-semibold' : 'hover:bg-slate-900 hover:text-white' ?>">
                    <span>Jadwal Kuliah</span>
                </a>
                <a href="anggota.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'anggota.php' ? 'bg-red-800 text-white font-semibold' : 'hover:bg-slate-900 hover:text-white' ?>">
                    <span>Wali, Ketua & Anggota</span>
                </a>
                <a href="galeri.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'galeri.php' ? 'bg-red-800 text-white font-semibold' : 'hover:bg-slate-900 hover:text-white' ?>">
                    <span>Galeri Kegiatan</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Action -->
        <div class="p-4 border-t border-slate-800 space-y-2 text-xs">
            <div class="px-2 text-slate-400">Login sebagai: <strong class="text-white"><?= e($_SESSION['admin_nama']) ?></strong></div>
            <div class="flex gap-2 pt-1">
                <a href="../index.php" target="_blank" class="flex-1 text-center bg-slate-800 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold transition">Web Publik</a>
                <a href="logout.php" class="flex-1 text-center bg-red-600/90 hover:bg-red-600 text-white py-2 rounded-lg font-semibold transition">Logout</a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto">
        <div class="max-w-5xl mx-auto">