<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$notif = '';
$error = '';

if (isset($_POST['upload_galeri'])) {
    $judul      = mysqli_real_escape_string($conn, $_POST['judul']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $tanggal    = mysqli_real_escape_string($conn, $_POST['tanggal']);

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $fileName = 'si2_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $target   = "../uploads/" . $fileName;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
                mysqli_query($conn, "INSERT INTO galeri (judul, keterangan, gambar, tanggal) VALUES ('$judul', '$keterangan', '$fileName', '$tanggal')");
                $notif = "Foto kegiatan berhasil diunggah ke galeri!";
            } else {
                $error = "Gagal memindahkan file. Pastikan folder uploads/ tersedia.";
            }
        } else {
            $error = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
        }
    } else {
        $error = "Pilih file foto terlebih dahulu.";
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $q_foto = mysqli_query($conn, "SELECT gambar FROM galeri WHERE id=$id");
    if ($foto = mysqli_fetch_assoc($q_foto)) {
        $path = "../uploads/" . $foto['gambar'];
        if (file_exists($path)) unlink($path);
    }
    mysqli_query($conn, "DELETE FROM galeri WHERE id=$id");
    header("Location: galeri.php?msg=deleted");
    exit;
}

$galeri_list = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kegiatan - Admin SI Reg 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="lg:ml-64 p-4 sm:p-6 md:p-8">
        <div class="max-w-5xl mx-auto">
            <div class="mb-6">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Galeri Kegiatan SI Reg 2</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Upload dokumentasi kegiatan kelas untuk ditampilkan pada carousel publik.</p>
            </div>

            <?php if ($notif || isset($_GET['msg'])): ?>
                <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                    <?= $notif ?: "Foto berhasil dihapus dari galeri!" ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <!-- Form Upload -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm mb-8">
                <h2 class="font-bold text-sm sm:text-base text-slate-800 mb-4">Upload Foto Baru</h2>
                <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Judul Kegiatan</label>
                        <input type="text" name="judul" placeholder="Contoh: Makrab SI Reg 2" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required class="w-full border rounded-xl px-3.5 py-2 text-sm">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1">
                        <label class="block text-xs font-semibold mb-1">File Foto (JPG/PNG/WEBP)</label>
                        <input type="file" name="gambar" accept="image/*" required class="w-full border rounded-xl px-3 py-2 text-xs bg-slate-50">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="block text-xs font-semibold mb-1">Keterangan Singkat</label>
                        <input type="text" name="keterangan" placeholder="Cerita singkat momen foto ini..." class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <button type="submit" name="upload_galeri" class="w-full sm:w-auto bg-red-800 text-white font-semibold px-6 py-2.5 rounded-xl hover:bg-red-900 text-sm transition">
                            + Upload ke Galeri
                        </button>
                    </div>
                </form>
            </div>

            <!-- Grid Daftar Foto Responsif -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php while ($g = mysqli_fetch_assoc($galeri_list)): ?>
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="h-44 overflow-hidden bg-slate-200">
                            <img src="../uploads/<?= e($g['gambar']) ?>" alt="<?= e($g['judul']) ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="p-4">
                            <div class="text-[11px] text-slate-400 font-semibold"><?= date('d M Y', strtotime($g['tanggal'])) ?></div>
                            <h3 class="font-bold text-slate-900 text-base mt-0.5"><?= e($g['judul']) ?></h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed"><?= e($g['keterangan']) ?></p>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 text-right">
                        <a href="?hapus=<?= $g['id'] ?>" onclick="return confirm('Hapus foto ini secara permanen?')" class="text-xs font-bold text-red-600 hover:underline">
                            Hapus Foto
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

</body>
</html>