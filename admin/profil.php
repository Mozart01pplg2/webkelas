<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$notif = '';

if (isset($_POST['update_profil'])) {
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $kampus     = mysqli_real_escape_string($conn, $_POST['kampus']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $ig_url     = mysqli_real_escape_string($conn, $_POST['instagram_url']);

    mysqli_query($conn, "UPDATE profil_kelas SET 
        nama_kelas='$nama_kelas', kampus='$kampus', deskripsi='$deskripsi', instagram_url='$ig_url' WHERE id=1");
    $notif = "Profil kelas berhasil diperbarui!";
}

if (isset($_POST['tambah_pengumuman'])) {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);

    mysqli_query($conn, "INSERT INTO pengumuman (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')");
    $notif = "Pengumuman baru berhasil ditambahkan ke slider!";
}

if (isset($_GET['hapus_info'])) {
    $id = (int)$_GET['hapus_info'];
    mysqli_query($conn, "DELETE FROM pengumuman WHERE id=$id");
    header("Location: profil.php?msg=deleted");
    exit;
}

if (isset($_GET['hapus_komen'])) {
    $id = (int)$_GET['hapus_komen'];
    mysqli_query($conn, "DELETE FROM komentar WHERE id=$id");
    header("Location: profil.php?msg=deleted");
    exit;
}

$profil          = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelas WHERE id = 1"));
$pengumuman_list = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC, id DESC");
$komentar_list   = mysqli_query($conn, "SELECT * FROM komentar ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Pengumuman - Admin SI Reg 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="lg:ml-64 p-4 sm:p-6 md:p-8">
        <div class="max-w-5xl mx-auto space-y-6 sm:space-y-8">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Profil, Pengumuman & Komentar</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Atur identitas kelas, tambah pengumuman geser (slider), dan kelola komentar pengunjung.</p>
            </div>

            <?php if ($notif || isset($_GET['msg'])): ?>
                <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    <?= $notif ?: "Data berhasil dihapus!" ?>
                </div>
            <?php endif; ?>

            <!-- 1. IDENTITAS KELAS -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h2 class="font-bold text-sm sm:text-base text-red-800 mb-4 border-b pb-2">1. Identitas Utama Kelas</h2>
                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Nama Kelas</label>
                            <input type="text" name="nama_kelas" value="<?= e($profil['nama_kelas']) ?>" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Nama Kampus</label>
                            <input type="text" name="kampus" value="<?= e($profil['kampus']) ?>" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Link Instagram Kelas</label>
                        <input type="url" name="instagram_url" value="<?= e($profil['instagram_url']) ?>" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Deskripsi Hero Section</label>
                        <textarea name="deskripsi" rows="3" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm"><?= e($profil['deskripsi']) ?></textarea>
                    </div>
                    <button type="submit" name="update_profil" class="w-full sm:w-auto bg-red-800 text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-red-900 text-sm transition">
                        Simpan Identitas
                    </button>
                </form>
            </div>

            <!-- 2. KELOLA PENGUMUMAN -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h2 class="font-bold text-sm sm:text-base text-red-800 mb-4 border-b pb-2">2. Pengumuman Kelas (Tampil Geser ke Samping)</h2>
                <form method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6 bg-slate-50 p-4 rounded-xl border">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Judul Info</label>
                        <input type="text" name="judul" placeholder="Mis: Info Kuis SAP" required class="w-full border rounded-xl px-3 py-2 text-sm bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required class="w-full border rounded-xl px-3 py-2 text-sm bg-white">
                    </div>
                    <div class="sm:col-span-2 lg:col-span-1">
                        <label class="block text-xs font-semibold mb-1">Isi Singkat Pengumuman</label>
                        <input type="text" name="isi" placeholder="Isi pengumuman..." required class="w-full border rounded-xl px-3 py-2 text-sm bg-white">
                    </div>
                    <div class="sm:col-span-2 lg:col-span-3">
                        <button type="submit" name="tambah_pengumuman" class="w-full sm:w-auto bg-emerald-600 text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-emerald-700 text-sm transition">
                            + Tambah Pengumuman
                        </button>
                    </div>
                </form>

                <div class="divide-y divide-slate-100">
                    <?php while ($info = mysqli_fetch_assoc($pengumuman_list)): ?>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="font-bold text-sm text-slate-900"><?= e($info['judul']) ?></span>
                            <span class="text-xs text-slate-400 ml-1">(<?= date('d M Y', strtotime($info['tanggal'])) ?>)</span>
                            <p class="text-xs text-slate-600 mt-1"><?= e($info['isi']) ?></p>
                        </div>
                        <a href="?hapus_info=<?= $info['id'] ?>" onclick="return confirm('Hapus pengumuman ini?')" class="text-xs text-red-600 font-bold hover:underline self-start sm:self-center shrink-0">Hapus</a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- 3. MODERASI KOMENTAR -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h2 class="font-bold text-sm sm:text-base text-red-800 mb-4 border-b pb-2">3. Moderasi Komentar Pengunjung</h2>
                <?php if (mysqli_num_rows($komentar_list) > 0): ?>
                    <div class="divide-y divide-slate-100">
                        <?php while ($k = mysqli_fetch_assoc($komentar_list)): ?>
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                            <div>
                                <div class="font-bold text-sm text-slate-900"><?= e($k['nama']) ?> <span class="text-xs font-normal text-slate-400 ml-1">• <?= date('d M Y H:i', strtotime($k['created_at'])) ?></span></div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed break-words"><?= e($k['isi_komentar']) ?></p>
                            </div>
                            <a href="?hapus_komen=<?= $k['id'] ?>" onclick="return confirm('Hapus komentar ini?')" class="text-xs text-red-600 font-bold hover:underline self-start shrink-0">Hapus</a>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-500">Belum ada komentar dari pengunjung.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>