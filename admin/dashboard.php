<?php
require_once '../config.php';
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 1. Statistik Utama
$total_mhs        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengurus WHERE kategori IN ('ketua', 'anggota')"))['total'];
$mhs_punya_foto   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengurus WHERE kategori IN ('ketua', 'anggota') AND foto IS NOT NULL AND foto != ''"))['total'];
$mhs_tanpa_foto   = $total_mhs - $mhs_punya_foto;

$total_jadwal     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM jadwal"))['total'];
$total_galeri     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM galeri"))['total'];
$total_komentar   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM komentar"))['total'];
$total_pengumuman = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengumuman"))['total'];

// 2. Data Grafik Jadwal Kuliah per Hari (Senin - Sabtu)
$daftar_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$data_jadwal_hari = [];
foreach ($daftar_hari as $h) {
    $q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM jadwal WHERE hari = '$h'"));
    $data_jadwal_hari[] = (int)$q['jml'];
}

// 3. Jadwal Hari Ini
$map_hari = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];
$hari_ini = $map_hari[date('l')];
$jadwal_hari_ini = mysqli_query($conn, "SELECT * FROM jadwal WHERE hari = '$hari_ini' ORDER BY jam_mulai ASC");

// 4. Pengumuman & Komentar Terbaru
$info_terbaru    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC, id DESC LIMIT 1"));
$komentar_terbaru = mysqli_query($conn, "SELECT * FROM komentar ORDER BY created_at DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SI Reg 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="lg:ml-64 p-4 sm:p-6 md:p-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <!-- Header Banner Selamat Datang -->
            <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-red-950 text-white p-6 sm:p-7 rounded-3xl shadow-lg relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="relative z-10">
                    <span class="inline-block bg-white/10 text-rose-300 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-2">
                        Panel Kendali Kelas
                    </span>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                        Halo, <?= e($_SESSION['admin_nama']) ?>!
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1">
                        Hari ini <strong class="text-white"><?= $hari_ini ?>, <?= date('d M Y') ?></strong> &bull; Pantau statistik kelas & kelola konten website publik.
                    </p>
                </div>

                <div class="relative z-10 flex flex-wrap gap-2.5">
                    <a href="profil.php" class="bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                        + Pengumuman
                    </a>
                    <a href="galeri.php" class="bg-red-700 hover:bg-red-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow transition">
                        + Upload Galeri
                    </a>
                </div>
            </div>

            <!-- 4 KARTU STATISTIK UTAMA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                <!-- Card Mahasiswa -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Mahasiswa</div>
                            <div class="text-3xl font-extrabold text-slate-900 mt-1.5"><?= $total_mhs ?></div>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-red-50 text-red-700 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500"><?= $mhs_punya_foto ?> sudah upload foto</span>
                        <a href="anggota.php" class="font-bold text-red-700 hover:underline">Kelola &rarr;</a>
                    </div>
                </div>

                <!-- Card Jadwal -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Mata Kuliah</div>
                            <div class="text-3xl font-extrabold text-slate-900 mt-1.5"><?= $total_jadwal ?></div>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Senin – Sabtu</span>
                        <a href="jadwal.php" class="font-bold text-amber-700 hover:underline">Atur &rarr;</a>
                    </div>
                </div>

                <!-- Card Galeri -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Foto Galeri</div>
                            <div class="text-3xl font-extrabold text-slate-900 mt-1.5"><?= $total_galeri ?></div>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Dokumentasi kegiatan</span>
                        <a href="galeri.php" class="font-bold text-indigo-600 hover:underline">Upload &rarr;</a>
                    </div>
                </div>

                <!-- Card Komentar & Pengumuman -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Komentar Publik</div>
                            <div class="text-3xl font-extrabold text-slate-900 mt-1.5"><?= $total_komentar ?></div>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500"><?= $total_pengumuman ?> info aktif</span>
                        <a href="profil.php" class="font-bold text-emerald-700 hover:underline">Moderasi &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- BARIS GRAFIK (CHART.JS) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Grafik Batang: Jadwal per Hari -->
                <div class="lg:col-span-8 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="font-bold text-base text-slate-900">Distribusi Jadwal Kuliah per Hari</h2>
                            <p class="text-xs text-slate-500">Jumlah mata kuliah aktif dari Senin hingga Sabtu</p>
                        </div>
                        <span class="bg-red-50 text-red-800 text-xs font-bold px-3 py-1 rounded-full">Total: <?= $total_jadwal ?> Matkul</span>
                    </div>
                    <div class="h-64">
                        <canvas id="chartJadwal"></canvas>
                    </div>
                </div>

                <!-- Grafik Donat: Kelengkapan Foto Anggota -->
                <div class="lg:col-span-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
                    <div>
                        <h2 class="font-bold text-base text-slate-900">Kelengkapan Foto Profil</h2>
                        <p class="text-xs text-slate-500">Persentase anggota dengan foto vs inisial</p>
                    </div>
                    <div class="h-48 my-3 flex items-center justify-center">
                        <canvas id="chartFoto"></canvas>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-center text-xs bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <div>
                            <span class="font-extrabold text-red-700 text-sm block"><?= $mhs_punya_foto ?></span>
                            <span class="text-slate-500">Sudah Foto</span>
                        </div>
                        <div class="border-l border-slate-200">
                            <span class="font-extrabold text-slate-700 text-sm block"><?= $mhs_tanpa_foto ?></span>
                            <span class="text-slate-500">Belum Foto</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BARIS BAWAH: JADWAL HARI INI & KOMENTAR TERBARU -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Jadwal Kuliah Hari Ini -->
                <div class="lg:col-span-6 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-base text-slate-900">Jadwal Hari Ini (<?= $hari_ini ?>)</h2>
                        <a href="jadwal.php" class="text-xs font-semibold text-red-700 hover:underline">Semua Jadwal &rarr;</a>
                    </div>

                    <?php if (mysqli_num_rows($jadwal_hari_ini) > 0): ?>
                        <div class="space-y-3">
                            <?php while ($jh = mysqli_fetch_assoc($jadwal_hari_ini)): ?>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-bold text-sm text-slate-900 truncate"><?= e($jh['mata_kuliah']) ?></div>
                                    <div class="text-xs text-slate-500 mt-0.5">Ruang: <?= e($jh['ruangan']) ?> <?= !empty($jh['dosen']) ? '• ' . e($jh['dosen']) : '' ?></div>
                                </div>
                                <span class="bg-red-100 text-red-800 font-mono font-bold text-xs px-2.5 py-1 rounded-lg shrink-0">
                                    <?= date('H:i', strtotime($jh['jam_mulai'])) ?> - <?= date('H:i', strtotime($jh['jam_selesai'])) ?>
                                </span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-8 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 text-xs text-slate-500">
                            Tidak ada jadwal perkuliahan pada hari <?= $hari_ini ?>.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Komentar Terbaru & Pengumuman Aktif -->
                <div class="lg:col-span-6 space-y-6">
                    <!-- Pengumuman Terakhir -->
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="font-bold text-base text-slate-900">Pengumuman Terbaru</h2>
                            <a href="profil.php" class="text-xs font-semibold text-red-700 hover:underline">Kelola &rarr;</a>
                        </div>
                        <?php if ($info_terbaru): ?>
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                                <div class="font-bold text-sm text-amber-950"><?= e($info_terbaru['judul']) ?> <span class="text-xs font-normal text-amber-700 ml-1">(<?= date('d M Y', strtotime($info_terbaru['tanggal'])) ?>)</span></div>
                                <p class="text-xs text-slate-700 mt-1 leading-relaxed"><?= nl2br(e($info_terbaru['isi'])) ?></p>
                            </div>
                        <?php else: ?>
                            <p class="text-xs text-slate-500">Belum ada pengumuman aktif.</p>
                        <?php endif; ?>
                    </div>

                    <!-- 3 Komentar Terbaru -->
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="font-bold text-base text-slate-900">Komentar Terbaru Pengunjung</h2>
                            <a href="profil.php" class="text-xs font-semibold text-red-700 hover:underline">Semua &rarr;</a>
                        </div>
                        <?php if (mysqli_num_rows($komentar_terbaru) > 0): ?>
                            <div class="divide-y divide-slate-100">
                                <?php while ($kt = mysqli_fetch_assoc($komentar_terbaru)): ?>
                                <div class="py-2.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-slate-800"><?= e($kt['nama']) ?></span>
                                        <span class="text-slate-400"><?= date('d M, H:i', strtotime($kt['created_at'])) ?></span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 line-clamp-2"><?= e($kt['isi_komentar']) ?></p>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-xs text-slate-500">Belum ada komentar masuk.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Inisialisasi Chart.js -->
    <script>
        // 1. Bar Chart: Jadwal per Hari
        const ctxJadwal = document.getElementById('chartJadwal').getContext('2d');
        new Chart(ctxJadwal, {
            type: 'bar',
            data: {
                labels: <?= json_encode($daftar_hari) ?>,
                datasets: [{
                    label: 'Jumlah Mata Kuliah',
                    data: <?= json_encode($data_jadwal_hari) ?>,
                    backgroundColor: [
                        '#991b1b', '#b91c1c', '#dc2626', '#e11d48', '#f43f5e', '#fb7185'
                    ],
                    borderRadius: 8,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 2. Doughnut Chart: Kelengkapan Foto Profil
        const ctxFoto = document.getElementById('chartFoto').getContext('2d');
        new Chart(ctxFoto, {
            type: 'doughnut',
            data: {
                labels: ['Sudah Upload Foto', 'Belum Upload Foto'],
                datasets: [{
                    data: [<?= $mhs_punya_foto ?>, <?= $mhs_tanpa_foto ?>],
                    backgroundColor: ['#991b1b', '#e2e8f0'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });
    </script>

</body>
</html>