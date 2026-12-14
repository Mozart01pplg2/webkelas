<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Mobile Top Header (Hanya muncul di layar kecil / HP) -->
<header class="lg:hidden sticky top-0 z-30 bg-slate-950 text-white px-4 py-3.5 flex items-center justify-between border-b border-slate-800 shadow-md">
    <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-red-700 to-rose-500 text-white font-extrabold text-xs flex items-center justify-center">SI</div>
        <div>
            <div class="font-bold text-sm leading-tight">SI REG 2 ADMIN</div>
            <div class="text-[10px] text-slate-400">Telkom Univ. Purwokerto</div>
        </div>
    </div>

    <button type="button" onclick="toggleAdminSidebar()" aria-label="Buka Menu"
        class="p-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>
</header>

<!-- Backdrop Gelap untuk Mobile Drawer -->
<div id="adminSidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 z-40 bg-slate-950/70 backdrop-blur-xs hidden lg:hidden"></div>

<!-- Fixed Sidebar (Desktop) & Slide-Over Drawer (Mobile) -->
<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-950 text-slate-300 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out border-r border-slate-800/80 overflow-y-auto">
    <div>
        <!-- Brand Header -->
        <div class="p-6 border-b border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-red-700 to-rose-500 text-white font-extrabold flex items-center justify-center shadow-lg shadow-red-900/30">SI</div>
                <div>
                    <div class="text-white font-bold text-sm tracking-tight">SI REG 2 ADMIN</div>
                    <div class="text-xs text-slate-400">Telkom Univ. Purwokerto</div>
                </div>
            </div>
            <!-- Tombol Tutup di Mobile -->
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Menu Navigasi -->
        <nav class="p-4 space-y-1.5 text-sm font-medium">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'dashboard.php' ? 'bg-red-800 text-white font-semibold shadow-md shadow-red-950/40' : 'hover:bg-slate-900 hover:text-white' ?>">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard Info</span>
            </a>

            <div class="pt-4 pb-1 px-4 text-[11px] uppercase tracking-wider text-slate-500 font-bold">Kelola Halaman Publik</div>

            <a href="profil.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'profil.php' ? 'bg-red-800 text-white font-semibold shadow-md shadow-red-950/40' : 'hover:bg-slate-900 hover:text-white' ?>">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                <span>Profil & Pengumuman</span>
            </a>

            <a href="jadwal.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'jadwal.php' ? 'bg-red-800 text-white font-semibold shadow-md shadow-red-950/40' : 'hover:bg-slate-900 hover:text-white' ?>">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Jadwal Kuliah</span>
            </a>

            <a href="anggota.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'anggota.php' ? 'bg-red-800 text-white font-semibold shadow-md shadow-red-950/40' : 'hover:bg-slate-900 hover:text-white' ?>">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Wali, Ketua & Anggota</span>
            </a>

            <a href="galeri.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition <?= $current_page == 'galeri.php' ? 'bg-red-800 text-white font-semibold shadow-md shadow-red-950/40' : 'hover:bg-slate-900 hover:text-white' ?>">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Galeri Kegiatan</span>
            </a>
        </nav>
    </div>

    <!-- Footer User & Logout -->
    <div class="p-4 border-t border-slate-800 space-y-2.5 text-xs bg-slate-950">
        <div class="px-2 text-slate-400 truncate">Login: <strong class="text-white"><?= e($_SESSION['admin_nama']) ?></strong></div>
        <div class="flex gap-2">
            <a href="../index.php" target="_blank" class="flex-1 text-center bg-slate-800 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold transition">Web Publik</a>
            <a href="logout.php" class="flex-1 text-center bg-red-600/90 hover:bg-red-600 text-white py-2 rounded-lg font-semibold transition">Logout</a>
        </div>
    </div>
</aside>

<script>
    function toggleAdminSidebar() {
        const sidebar  = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('adminSidebarBackdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }
</script>