<?php
require 'config.php';
date_default_timezone_set('Asia/Jakarta');

$error_komentar = '';

// PROSES KIRIM KOMENTAR PENGUNJUNG (MAKSIMAL 500 KATA)
if (isset($_POST['kirim_komentar'])) {
    $nama_pengunjung = trim($_POST['nama_komentar']);
    $isi_komentar    = trim($_POST['isi_komentar']);

    $kata_array  = preg_split('/\s+/', $isi_komentar, -1, PREG_SPLIT_NO_EMPTY);
    $jumlah_kata = count($kata_array);

    if (empty($nama_pengunjung) || empty($isi_komentar)) {
        $error_komentar = "Nama dan komentar wajib diisi!";
    } elseif ($jumlah_kata > 500) {
        $error_komentar = "Komentar terlalu panjang ($jumlah_kata kata). Maksimal 500 kata!";
    } else {
        $nama_sql = mysqli_real_escape_string($conn, $nama_pengunjung);
        $isi_sql  = mysqli_real_escape_string($conn, $isi_komentar);
        mysqli_query($conn, "INSERT INTO komentar (nama, isi_komentar) VALUES ('$nama_sql', '$isi_sql')");
        header("Location: index.php?komen=sukses#komentar");
        exit;
    }
}

// Ambil profil kelas
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelas WHERE id = 1"));

// Ambil Semua Pengumuman
$pengumuman_list = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC, id DESC");

// Ambil Wali Dosen & Ketua Kelas
$wali_dosen  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengurus WHERE kategori = 'wali_dosen' LIMIT 1"));
$ketua_kelas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengurus WHERE kategori = 'ketua' LIMIT 1"));

// Ambil 36 Anggota Kelas
$anggota_query = mysqli_query($conn, "SELECT * FROM pengurus WHERE kategori = 'anggota' ORDER BY id ASC");
$total_anggota = mysqli_num_rows($anggota_query);

// Ambil Galeri
$galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal DESC");

// Ambil Komentar Pengunjung
$komentar_list  = mysqli_query($conn, "SELECT * FROM komentar ORDER BY created_at DESC");
$total_komentar = mysqli_num_rows($komentar_list);

// Logika Hari Ini
$map_hari = [
    'Sunday'    => 'Minggu',
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu'
];
$hari_ini    = $map_hari[date('l')];
$daftar_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$tab_aktif   = in_array($hari_ini, $daftar_hari) ? $hari_ini : 'Senin';

// Ambil Jadwal per Hari
$jadwal_per_hari = [];
foreach ($daftar_hari as $h) {
    $jadwal_per_hari[$h] = [];
}
$q_jadwal = mysqli_query($conn, "SELECT * FROM jadwal ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jam_mulai ASC");
while ($row_j = mysqli_fetch_assoc($q_jadwal)) {
    $jadwal_per_hari[$row_j['hari']][] = $row_j;
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($profil['nama_kelas']) ?> - <?= e($profil['kampus']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
        // Terapkan tema sebelum halaman dirender agar tidak berkedip
        if (localStorage.getItem('tema_web') === 'dark' || (!('tema_web' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-grid {
            background-size: 32px 32px;
            background-image: radial-gradient(circle, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.92) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal { animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-red-700 selection:text-white transition-colors duration-300">

    <!-- Floating Navbar -->
    <nav class="fixed top-4 inset-x-0 z-40 px-4">
        <div class="max-w-6xl mx-auto bg-slate-950/85 dark:bg-slate-900/90 backdrop-blur-xl border border-white/10 text-white px-5 py-3.5 rounded-2xl shadow-2xl flex justify-between items-center">
            <a href="#" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-red-700 to-rose-500 flex items-center justify-center font-extrabold text-sm shadow-lg shadow-red-900/40 group-hover:scale-105 transition">SI</span>
                <span class="font-bold tracking-tight text-base">SI REG 2 <span class="text-rose-400 font-semibold text-xs ml-1 bg-rose-500/10 px-2 py-0.5 rounded-md border border-rose-500/20">TUP '26</span></span>
            </a>

            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-300">
                <a href="#pengumuman" class="hover:text-white transition">Pengumuman</a>
                <a href="#jadwal" class="hover:text-white transition">Jadwal</a>
                <a href="#struktur" class="hover:text-white transition">Anggota</a>
                <a href="#galeri" class="hover:text-white transition">Galeri</a>
                <a href="#komentar" class="hover:text-white transition">Komentar</a>
            </div>

            <div class="flex items-center gap-2">
                <!-- Tombol Toggle Gelap / Terang -->
                <button type="button" onclick="toggleTema()" title="Ganti Mode Gelap / Terang"
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 flex items-center justify-center text-amber-300 transition">
                    <!-- Icon Matahari (Muncul saat Dark Mode) -->
                    <svg id="iconSun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <!-- Icon Bulan (Muncul saat Light Mode) -->
                    <svg id="iconMoon" class="w-4 h-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>

                <a href="<?= e($profil['instagram_url']) ?>" target="_blank" class="bg-gradient-to-r from-rose-600 to-red-700 hover:from-rose-500 hover:to-red-600 text-white text-xs sm:text-sm font-semibold px-3.5 py-2 rounded-xl transition shadow-md shadow-red-900/30">
                    @__si2_26
                </a>
                <a href="admin/login.php" class="bg-white/10 hover:bg-white/20 text-slate-200 text-xs sm:text-sm font-medium px-3 py-2 rounded-xl border border-white/10 transition">
                    Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative bg-slate-950 text-white pt-36 pb-28 px-4 overflow-hidden">
        <div class="absolute inset-0 bg-grid"></div>
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[700px] h-[380px] bg-gradient-to-r from-red-700/35 via-rose-600/25 to-amber-500/20 blur-[130px] rounded-full pointer-events-none"></div>

        <div class="relative max-w-5xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-semibold text-rose-300 mb-6 shadow-inner">
                <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                <?= e($profil['kampus']) ?>
            </div>

            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.15] bg-gradient-to-b from-white via-white to-slate-400 bg-clip-text text-transparent mb-6">
                <?= e($profil['nama_kelas']) ?>
            </h1>

            <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed mb-10">
                <?= nl2br(e($profil['deskripsi'])) ?>
            </p>

            <div class="flex flex-wrap justify-center gap-4 mb-14">
                <a href="#jadwal" class="bg-white text-slate-950 font-bold px-7 py-3.5 rounded-xl hover:bg-slate-100 hover:-translate-y-0.5 transition shadow-xl">
                    Cek Jadwal Hari Ini (<?= $hari_ini ?>)
                </a>
                <a href="#struktur" class="bg-white/10 hover:bg-white/15 border border-white/15 text-white font-semibold px-7 py-3.5 rounded-xl backdrop-blur-sm hover:-translate-y-0.5 transition">
                    Kenalan 37 Anggota
                </a>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-3 max-w-xl mx-auto gap-4 bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-md shadow-2xl">
                <div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-white"><?= $total_anggota + ($ketua_kelas ? 1 : 0) ?></div>
                    <div class="text-xs text-slate-400 mt-0.5">Total Mahasiswa</div>
                </div>
                <div class="border-x border-white/10">
                    <div class="text-2xl sm:text-3xl font-extrabold text-rose-400">SI-02</div>
                    <div class="text-xs text-slate-400 mt-0.5">Reguler 2026</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-white">TUP</div>
                    <div class="text-xs text-slate-400 mt-0.5">Purwokerto</div>
                </div>
            </div>
        </div>
    </header>

    <!-- PAPAN PENGUMUMAN (HORIZONTAL SLIDER) -->
    <section id="pengumuman" class="max-w-6xl mx-auto px-4 -mt-10 relative z-10">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 p-5 sm:p-6 rounded-3xl shadow-xl shadow-slate-200/60 dark:shadow-black/40 transition-colors">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="bg-red-700 text-white font-bold px-3 py-1 rounded-lg text-xs uppercase tracking-wider flex items-center gap-1.5">
                        <span class="w-2 h-2 bg-white rounded-full animate-ping"></span>
                        Pengumuman Kelas
                    </span>
                    <span class="text-xs text-slate-400 hidden sm:inline">Geser ke samping untuk info lainnya &rarr;</span>
                </div>

                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="geserSlider('sliderPengumuman', -360)" class="w-8 h-8 rounded-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 hover:bg-red-700 hover:text-white hover:border-red-700 flex items-center justify-center transition">&larr;</button>
                    <button type="button" onclick="geserSlider('sliderPengumuman', 360)" class="w-8 h-8 rounded-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 hover:bg-red-700 hover:text-white hover:border-red-700 flex items-center justify-center transition">&rarr;</button>
                </div>
            </div>

            <div id="sliderPengumuman" class="flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar pb-1">
                <?php if (mysqli_num_rows($pengumuman_list) > 0): ?>
                    <?php while ($info = mysqli_fetch_assoc($pengumuman_list)): ?>
                    <div class="min-w-[280px] sm:min-w-[360px] max-w-[380px] snap-start bg-gradient-to-br from-amber-50 to-orange-50/50 dark:from-slate-800 dark:to-slate-800/80 border border-amber-200/80 dark:border-slate-700 p-4 rounded-2xl shrink-0 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <h3 class="font-bold text-amber-950 dark:text-amber-300 text-sm"><?= e($info['judul']) ?></h3>
                                <span class="text-[11px] font-medium text-amber-800 dark:text-amber-200 bg-amber-200/60 dark:bg-amber-500/20 px-2 py-0.5 rounded-full shrink-0">
                                    <?= date('d M Y', strtotime($info['tanggal'])) ?>
                                </span>
                            </div>
                            <p class="text-slate-700 dark:text-slate-300 text-xs sm:text-sm leading-relaxed">
                                <?= nl2br(e($info['isi'])) ?>
                            </p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="w-full text-sm text-slate-500 dark:text-slate-400 p-4 bg-slate-50 dark:bg-slate-800 rounded-xl">Belum ada pengumuman saat ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- JADWAL KULIAH PER HARI -->
    <section id="jadwal" class="max-w-6xl mx-auto px-4 pt-20 pb-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-red-700 dark:text-rose-400 font-bold text-xs uppercase tracking-widest">Akademik & Perkuliahan</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-1">Jadwal Mata Kuliah</h2>
                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Hari ini: <strong class="text-slate-800 dark:text-slate-200"><?= $hari_ini ?>, <?= date('d M Y') ?></strong></p>
            </div>

            <div class="flex flex-wrap gap-2 bg-slate-200/70 dark:bg-slate-900 p-1.5 rounded-2xl border border-transparent dark:border-slate-800">
                <?php foreach ($daftar_hari as $h): 
                    $is_today  = ($h === $hari_ini);
                    $is_active = ($h === $tab_aktif);
                ?>
                <button type="button" onclick="pilihHari('<?= $h ?>')" id="btn-hari-<?= $h ?>"
                    class="tab-hari-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center gap-1.5 <?= $is_active ? 'bg-red-800 text-white shadow' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-white/60 dark:hover:bg-slate-800' ?>">
                    <?= $h ?>
                    <?php if ($is_today): ?>
                        <span class="w-2 h-2 rounded-full <?= $is_active ? 'bg-amber-300' : 'bg-red-600' ?>" title="Hari Ini"></span>
                    <?php endif; ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach ($daftar_hari as $h): 
            $list_matkul = $jadwal_per_hari[$h];
            $is_active   = ($h === $tab_aktif);
        ?>
        <div id="panel-hari-<?= $h ?>" class="panel-hari <?= $is_active ? 'block' : 'hidden' ?>">
            <?php if ($h === $hari_ini): ?>
                <div class="inline-flex items-center gap-2 bg-amber-100 dark:bg-amber-500/15 text-amber-900 dark:text-amber-300 border border-transparent dark:border-amber-500/20 text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                    <span>Jadwal Kuliah Hari Ini (<?= $h ?>)</span>
                </div>
            <?php endif; ?>

            <?php if (count($list_matkul) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php foreach ($list_matkul as $mk): ?>
                    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-red-300 dark:hover:border-rose-500/50 transition duration-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="bg-red-50 dark:bg-rose-500/10 text-red-800 dark:text-rose-300 border border-red-200 dark:border-rose-500/20 text-xs font-extrabold px-3 py-1 rounded-lg font-mono">
                                    <?= date('H:i', strtotime($mk['jam_mulai'])) ?> - <?= date('H:i', strtotime($mk['jam_selesai'])) ?> WIB
                                </span>
                                <span class="text-xs font-semibold text-slate-400"><?= e($mk['hari']) ?></span>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white leading-snug mb-3">
                                <?= e($mk['mata_kuliah']) ?>
                            </h3>
                        </div>

                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-1.5 text-xs sm:text-sm">
                            <div class="flex items-center gap-2 text-slate-700 dark:text-slate-300 font-semibold">
                                <svg class="w-4 h-4 text-red-700 dark:text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>Kelas: <?= e($mk['ruangan']) ?></span>
                            </div>
                            <?php if (!empty($mk['dosen'])): ?>
                            <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span><?= e($mk['dosen']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-800 rounded-2xl p-10 text-center">
                    <p class="text-slate-600 dark:text-slate-300 font-semibold">Tidak ada jadwal mata kuliah di hari <?= $h ?>.</p>
                    <p class="text-xs text-slate-400 mt-1">Waktunya istirahat atau mengerjakan tugas praktikum.</p>
                </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- STRUKTUR KELAS & 37 MAHASISWA -->
    <section id="struktur" class="max-w-6xl mx-auto px-4 py-16">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-red-700 dark:text-rose-400 font-bold text-xs uppercase tracking-widest">Struktur & Keluarga Besar</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-2">Sistem Informasi Reg 2</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm sm:text-base">Klik pada kartu Wali Dosen, Ketua Kelas, atau Anggota untuk melihat profil & kata-katanya.</p>
        </div>

        <!-- TOP TIER: WALI DOSEN & KETUA KELAS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto mb-16">
            <?php if ($wali_dosen): 
                $foto_wd = (!empty($wali_dosen['foto']) && file_exists("uploads/" . $wali_dosen['foto'])) ? "uploads/" . $wali_dosen['foto'] : "";
                $kata_wd = !empty($wali_dosen['kata_kata']) ? $wali_dosen['kata_kata'] : "Membimbing dan mendampingi perjalanan akademik SI Reg 2.";
            ?>
            <div onclick="bukaModalAnggota(this)"
                 data-nama="<?= e($wali_dosen['nama']) ?>"
                 data-nim="<?= e($wali_dosen['nim']) ?>"
                 data-peran="Wali Dosen SI Reg 2"
                 data-foto="<?= e($foto_wd) ?>"
                 data-inisial="WD"
                 data-kata="<?= e($kata_wd) ?>"
                 class="cursor-pointer group relative bg-gradient-to-br from-slate-900 to-slate-800 dark:from-slate-900 dark:to-slate-800/90 text-white p-7 rounded-3xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-200 overflow-hidden border border-slate-700 flex items-center gap-5">
                <div class="absolute top-0 right-0 w-32 h-32 bg-red-600/20 rounded-full blur-2xl"></div>
                <?php if ($foto_wd): ?>
                    <img src="<?= e($foto_wd) ?>" alt="<?= e($wali_dosen['nama']) ?>" class="w-20 h-20 rounded-2xl object-cover border-2 border-white/20 shrink-0 relative z-10 group-hover:scale-105 transition">
                <?php else: ?>
                    <div class="w-20 h-20 rounded-2xl bg-white/10 text-rose-300 font-extrabold text-2xl flex items-center justify-center shrink-0 border border-white/10">WD</div>
                <?php endif; ?>
                <div class="relative z-10 min-w-0 flex-1">
                    <span class="inline-block bg-white/10 text-rose-300 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-2">
                        Wali Dosen
                    </span>
                    <h3 class="text-lg sm:text-xl font-bold leading-snug truncate"><?= e($wali_dosen['nama']) ?></h3>
                    <p class="text-slate-400 text-xs sm:text-sm mt-0.5 font-mono"><?= e($wali_dosen['nim']) ?></p>
                    <p class="text-slate-300 text-xs italic mt-2 truncate">"<?= e($kata_wd) ?>"</p>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($ketua_kelas): 
                $foto_km = (!empty($ketua_kelas['foto']) && file_exists("uploads/" . $ketua_kelas['foto'])) ? "uploads/" . $ketua_kelas['foto'] : "";
                $kata_km = !empty($ketua_kelas['kata_kata']) ? $ketua_kelas['kata_kata'] : "Siap mengkoordinir kelas SI Reg 2 tetap kompak!";
            ?>
            <div onclick="bukaModalAnggota(this)"
                 data-nama="<?= e($ketua_kelas['nama']) ?>"
                 data-nim="NIM: <?= e($ketua_kelas['nim']) ?>"
                 data-peran="Ketua Kelas (#01 dari 37)"
                 data-foto="<?= e($foto_km) ?>"
                 data-inisial="KM"
                 data-kata="<?= e($kata_km) ?>"
                 class="cursor-pointer group relative bg-gradient-to-br from-red-800 to-rose-900 text-white p-7 rounded-3xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-200 overflow-hidden border border-red-700 flex items-center gap-5">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <?php if ($foto_km): ?>
                    <img src="<?= e($foto_km) ?>" alt="<?= e($ketua_kelas['nama']) ?>" class="w-20 h-20 rounded-2xl object-cover border-2 border-white/30 shrink-0 relative z-10 group-hover:scale-105 transition">
                <?php else: ?>
                    <div class="w-20 h-20 rounded-2xl bg-white/15 text-white font-extrabold text-2xl flex items-center justify-center shrink-0 border border-white/20">KM</div>
                <?php endif; ?>
                <div class="relative z-10 min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="inline-block bg-white text-red-900 text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full">
                            Ketua Kelas
                        </span>
                        <span class="text-xs text-red-200 font-semibold">#01</span>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold leading-snug truncate"><?= e($ketua_kelas['nama']) ?></h3>
                    <p class="text-red-200 text-xs sm:text-sm mt-0.5 font-mono">NIM: <?= e($ketua_kelas['nim']) ?></p>
                    <p class="text-red-100 text-xs italic mt-2 truncate">"<?= e($kata_km) ?>"</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Divider & Search Bar Anggota -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 dark:border-slate-800 pb-5 mb-8">
            <div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white">Anggota Kelas <span class="text-sm font-semibold text-red-700 dark:text-rose-300 bg-red-100 dark:bg-rose-500/15 px-2.5 py-0.5 rounded-full ml-1"><?= $total_anggota ?> Mahasiswa</span></h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Klik salah satu kartu mahasiswa untuk melihat detail & kata-kata</p>
            </div>

            <div class="relative w-full sm:w-72">
                <input type="text" id="searchAnggota" placeholder="Cari nama atau NIM..." 
                    class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-white rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:border-red-700 dark:focus:border-rose-500 transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        <!-- GRID 36 ANGGOTA KELAS -->
        <div id="gridAnggota" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php 
            $no = 2;
            while ($mhs = mysqli_fetch_assoc($anggota_query)): 
                $words      = explode(" ", $mhs['nama']);
                $inisial    = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                $punya_foto = (!empty($mhs['foto']) && file_exists("uploads/" . $mhs['foto']));
                $foto_url   = $punya_foto ? "uploads/" . $mhs['foto'] : "";
                $kata_mhs   = !empty($mhs['kata_kata']) ? $mhs['kata_kata'] : "Mahasiswa Sistem Informasi Reg 2 Telkom University Purwokerto.";
                $nomor_urut = str_pad($no++, 2, '0', STR_PAD_LEFT);
            ?>
            <div onclick="bukaModalAnggota(this)"
                 data-nama="<?= e($mhs['nama']) ?>"
                 data-nim="NIM: <?= e($mhs['nim']) ?>"
                 data-peran="Anggota Kelas #<?= $nomor_urut ?>"
                 data-foto="<?= e($foto_url) ?>"
                 data-inisial="<?= $inisial ?>"
                 data-kata="<?= e($kata_mhs) ?>"
                 data-search="<?= strtolower(e($mhs['nama'] . ' ' . $mhs['nim'] . ' ' . $kata_mhs)) ?>"
                 class="anggota-card cursor-pointer group bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/90 dark:border-slate-800 hover:border-red-400 dark:hover:border-rose-500/50 hover:shadow-lg hover:-translate-y-0.5 transition duration-200 flex items-start gap-3.5">
                
                <?php if ($punya_foto): ?>
                    <img src="<?= e($foto_url) ?>" alt="<?= e($mhs['nama']) ?>" class="w-12 h-12 rounded-xl object-cover border border-slate-200 dark:border-slate-700 shrink-0 group-hover:scale-105 transition">
                <?php else: ?>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700 text-slate-700 dark:text-slate-200 group-hover:from-red-700 group-hover:to-rose-600 group-hover:text-white font-bold text-sm flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-700 transition">
                        <?= $inisial ?>
                    </div>
                <?php endif; ?>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-400">#<?= $nomor_urut ?></span>
                        <span class="text-[10px] text-red-700 dark:text-rose-400 font-semibold opacity-0 group-hover:opacity-100 transition">Lihat &rarr;</span>
                    </div>
                    <h4 class="font-bold text-slate-800 dark:text-white text-sm truncate group-hover:text-red-800 dark:group-hover:text-rose-400 transition" title="<?= e($mhs['nama']) ?>"><?= e($mhs['nama']) ?></h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-mono truncate"><?= e($mhs['nim']) ?></p>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 italic truncate mt-1">"<?= e($kata_mhs) ?>"</p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- GALERI KEGIATAN (HORIZONTAL SLIDER) -->
    <section id="galeri" class="bg-slate-900 dark:bg-slate-900/60 border-y border-transparent dark:border-slate-800/80 text-white py-20 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-rose-400 font-bold text-xs uppercase tracking-widest">Dokumentasi</span>
                    <h2 class="text-3xl font-extrabold mt-1">Galeri Momen SI Reg 2</h2>
                    <p class="text-xs text-slate-400 mt-1">Geser ke samping untuk melihat foto kegiatan lainnya</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="geserSlider('sliderGaleri', -360)" class="w-10 h-10 rounded-full border border-slate-700 bg-slate-800 hover:bg-rose-600 hover:border-rose-600 text-white flex items-center justify-center transition">&larr;</button>
                        <button type="button" onclick="geserSlider('sliderGaleri', 360)" class="w-10 h-10 rounded-full border border-slate-700 bg-slate-800 hover:bg-rose-600 hover:border-rose-600 text-white flex items-center justify-center transition">&rarr;</button>
                    </div>
                    <a href="<?= e($profil['instagram_url']) ?>" target="_blank" class="text-sm text-rose-400 hover:text-rose-300 font-semibold ml-2 hidden sm:inline">
                        IG @__si2_26 &rarr;
                    </a>
                </div>
            </div>

            <?php if (mysqli_num_rows($galeri) > 0): ?>
            <div id="sliderGaleri" class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar pb-4">
                <?php while ($g = mysqli_fetch_assoc($galeri)): ?>
                <div class="min-w-[290px] sm:min-w-[350px] max-w-[360px] snap-start shrink-0 group bg-slate-800/80 border border-slate-700/80 rounded-2xl overflow-hidden hover:border-rose-500/50 transition">
                    <div class="overflow-hidden h-56 relative">
                        <img src="uploads/<?= e($g['gambar']) ?>" alt="<?= e($g['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 bg-slate-950/75 backdrop-blur-sm text-slate-200 text-xs px-3 py-1 rounded-full">
                            <?= date('d M Y', strtotime($g['tanggal'])) ?>
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-white truncate" title="<?= e($g['judul']) ?>"><?= e($g['judul']) ?></h3>
                        <p class="text-slate-400 text-sm mt-2 leading-relaxed line-clamp-2"><?= e($g['keterangan']) ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="bg-slate-800/40 border border-dashed border-slate-700 rounded-2xl p-12 text-center text-slate-400">
                Belum ada foto dokumentasi yang diunggah.
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- KOMENTAR PENGUNJUNG (MAKSIMAL 500 KATA) -->
    <section id="komentar" class="max-w-6xl mx-auto px-4 py-20">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-red-700 dark:text-rose-400 font-bold text-xs uppercase tracking-widest">Buku Tamu & Aspirasi</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-2">Komentar Pengunjung</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">Tinggalkan pesan, sapaan, atau masukan untuk kelas Sistem Informasi Reg 2 (maksimal 500 kata).</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
                <h3 class="font-bold text-lg text-slate-900 dark:text-white mb-4">Tulis Komentar Baru</h3>

                <?php if (isset($_GET['komen']) && $_GET['komen'] == 'sukses'): ?>
                    <div class="bg-emerald-100 dark:bg-emerald-500/15 border border-emerald-300 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-300 px-4 py-3 rounded-xl text-sm mb-4">
                        Terima kasih! Komentar kamu berhasil dikirim.
                    </div>
                <?php endif; ?>

                <?php if ($error_komentar): ?>
                    <div class="bg-red-100 dark:bg-red-500/15 border border-red-300 dark:border-red-500/30 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl text-sm mb-4">
                        <?= $error_komentar ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="formKomentar" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1.5">Nama Kamu</label>
                        <input type="text" name="nama_komentar" placeholder="Masukkan nama atau panggilan..." required 
                            class="w-full bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-red-700 dark:focus:border-rose-500">
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Isi Komentar</label>
                            <span id="wordCountBadge" class="text-xs font-semibold text-slate-500 dark:text-slate-400">0 / 500 kata</span>
                        </div>
                        <textarea name="isi_komentar" id="inputKomentar" rows="5" placeholder="Tulis pesan atau komentar di sini (maksimal 500 kata)..." required
                            class="w-full bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-white rounded-xl p-4 text-sm focus:outline-none focus:border-red-700 dark:focus:border-rose-500 leading-relaxed"></textarea>
                    </div>

                    <button type="submit" name="kirim_komentar" id="btnKirimKomentar"
                        class="w-full bg-red-800 hover:bg-red-700 text-white font-bold py-3 rounded-xl text-sm transition shadow-md shadow-red-900/20">
                        Kirim Komentar
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-200 dark:border-slate-800">
                    <span class="font-bold text-slate-800 dark:text-white text-sm">Semua Komentar (<?= $total_komentar ?>)</span>
                    <span class="text-xs text-slate-400">Terbaru di atas</span>
                </div>

                <?php if ($total_komentar > 0): ?>
                    <div class="space-y-4 max-h-[520px] overflow-y-auto pr-1">
                        <?php while ($k = mysqli_fetch_assoc($komentar_list)): 
                            $inisial_k = strtoupper(substr($k['nama'], 0, 1));
                        ?>
                        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm">
                            <div class="flex items-center gap-3 mb-2.5">
                                <div class="w-9 h-9 rounded-full bg-red-100 dark:bg-rose-500/15 text-red-800 dark:text-rose-300 font-extrabold text-sm flex items-center justify-center shrink-0">
                                    <?= $inisial_k ?>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 dark:text-white text-sm"><?= e($k['nama']) ?></h4>
                                    <span class="text-[11px] text-slate-400"><?= date('d M Y, H:i', strtotime($k['created_at'])) ?> WIB</span>
                                </div>
                            </div>
                            <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed whitespace-pre-line"><?= e($k['isi_komentar']) ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-800 rounded-2xl p-10 text-center text-slate-500 dark:text-slate-400 text-sm">
                        Belum ada komentar. Jadilah yang pertama menulis komentar untuk kelas SI Reg 2!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-10 px-4 border-t border-slate-900 text-sm">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4">
            <p>&copy; <?= date('Y') ?> <strong class="text-white"><?= e($profil['nama_kelas']) ?></strong> — <?= e($profil['kampus']) ?>.</p>
            <a href="<?= e($profil['instagram_url']) ?>" target="_blank" class="text-rose-400 hover:text-rose-300 font-medium">
                Instagram: @__si2_26
            </a>
        </div>
    </footer>

    <!-- POP-UP MODAL DETAIL ANGGOTA & KATA-KATA -->
    <div id="modalAnggota" onclick="tutupModalLuar(event)" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="animate-modal bg-white dark:bg-slate-900 w-full max-w-md rounded-3xl overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800 relative">
            <div class="h-24 bg-gradient-to-r from-slate-900 via-red-900 to-rose-800 relative">
                <button type="button" onclick="tutupModalAnggota()" class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center text-sm font-bold transition">
                    &times;
                </button>
            </div>

            <div class="px-6 pb-7 text-center -mt-12 relative">
                <div id="modalFotoContainer" class="w-24 h-24 rounded-2xl mx-auto overflow-hidden border-4 border-white dark:border-slate-900 shadow-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                    <img id="modalFotoImg" src="" alt="Foto" class="w-full h-full object-cover hidden">
                    <span id="modalFotoInisial" class="text-2xl font-extrabold text-red-800 dark:text-rose-400"></span>
                </div>

                <span id="modalPeran" class="inline-block mt-3 bg-red-100 dark:bg-rose-500/15 text-red-800 dark:text-rose-300 text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full"></span>
                <h3 id="modalNama" class="text-xl font-extrabold text-slate-900 dark:text-white mt-2"></h3>
                <p id="modalNim" class="text-xs font-mono text-slate-500 dark:text-slate-400 mt-0.5"></p>

                <div class="mt-5 bg-slate-50 dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 relative">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Kata-Kata / Bio</div>
                    <p id="modalKata" class="text-slate-700 dark:text-slate-300 text-sm italic leading-relaxed"></p>
                </div>

                <button type="button" onclick="tutupModalAnggota()" class="mt-5 w-full bg-slate-900 dark:bg-red-800 hover:bg-slate-800 dark:hover:bg-red-700 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Script Interaktif & Dark Mode -->
    <script>
        // 0. Toggle Mode Gelap / Terang
        function updateIconTema() {
            const isDark = document.documentElement.classList.contains('dark');
            document.getElementById('iconSun').classList.toggle('hidden', !isDark);
            document.getElementById('iconMoon').classList.toggle('hidden', isDark);
        }
        updateIconTema();

        function toggleTema() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            localStorage.setItem('tema_web', html.classList.contains('dark') ? 'dark' : 'light');
            updateIconTema();
        }

        // 1. Pop-up Modal Detail Anggota
        function bukaModalAnggota(el) {
            const nama    = el.getAttribute('data-nama');
            const nim     = el.getAttribute('data-nim');
            const peran   = el.getAttribute('data-peran');
            const foto    = el.getAttribute('data-foto');
            const inisial = el.getAttribute('data-inisial');
            const kata    = el.getAttribute('data-kata');

            document.getElementById('modalNama').textContent  = nama;
            document.getElementById('modalNim').textContent   = nim;
            document.getElementById('modalPeran').textContent = peran;
            document.getElementById('modalKata').textContent  = '"' + kata + '"';

            const imgEl     = document.getElementById('modalFotoImg');
            const inisialEl = document.getElementById('modalFotoInisial');

            if (foto !== '') {
                imgEl.src = foto;
                imgEl.classList.remove('hidden');
                inisialEl.classList.add('hidden');
            } else {
                imgEl.classList.add('hidden');
                inisialEl.textContent = inisial;
                inisialEl.classList.remove('hidden');
            }

            document.getElementById('modalAnggota').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function tutupModalAnggota() {
            document.getElementById('modalAnggota').classList.add('hidden');
            document.body.style.overflow = '';
        }

        function tutupModalLuar(e) {
            if (e.target.id === 'modalAnggota') tutupModalAnggota();
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutupModalAnggota();
        });

        // 2. Geser Slider Horizontal
        function geserSlider(elementId, jarak) {
            const container = document.getElementById(elementId);
            if (container) container.scrollBy({ left: jarak, behavior: 'smooth' });
        }

        // 3. Tab Jadwal per Hari
        function pilihHari(hari) {
            document.querySelectorAll('.panel-hari').forEach(p => p.classList.add('hidden'));
            document.getElementById('panel-hari-' + hari).classList.remove('hidden');

            document.querySelectorAll('.tab-hari-btn').forEach(btn => {
                btn.classList.remove('bg-red-800', 'text-white', 'shadow');
                btn.classList.add('text-slate-600', 'dark:text-slate-400', 'hover:text-slate-900', 'dark:hover:text-white', 'hover:bg-white/60', 'dark:hover:bg-slate-800');
            });

            const activeBtn = document.getElementById('btn-hari-' + hari);
            activeBtn.classList.remove('text-slate-600', 'dark:text-slate-400', 'hover:text-slate-900', 'dark:hover:text-white', 'hover:bg-white/60', 'dark:hover:bg-slate-800');
            activeBtn.classList.add('bg-red-800', 'text-white', 'shadow');
        }

        // 4. Live Search Anggota
        document.getElementById('searchAnggota').addEventListener('input', function() {
            const keyword = this.value.toLowerCase();
            const cards = document.querySelectorAll('.anggota-card');
            cards.forEach(card => {
                const text = card.getAttribute('data-search');
                card.style.display = text.includes(keyword) ? 'flex' : 'none';
            });
        });

        // 5. Penghitung Kata Komentar (Max 500 Kata)
        const inputKomentar  = document.getElementById('inputKomentar');
        const wordCountBadge = document.getElementById('wordCountBadge');
        const btnKirim       = document.getElementById('btnKirimKomentar');

        inputKomentar.addEventListener('input', function() {
            const text  = this.value.trim();
            const words = text === '' ? [] : text.split(/\s+/);
            const count = words.length;

            wordCountBadge.textContent = count + ' / 500 kata';

            if (count > 500) {
                wordCountBadge.classList.remove('text-slate-500', 'dark:text-slate-400');
                wordCountBadge.classList.add('text-red-600', 'font-bold');
                btnKirim.disabled = true;
                btnKirim.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                wordCountBadge.classList.remove('text-red-600', 'font-bold');
                wordCountBadge.classList.add('text-slate-500', 'dark:text-slate-400');
                btnKirim.disabled = false;
                btnKirim.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });
    </script>

</body>
</html>