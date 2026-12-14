<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$notif = '';

function uploadFotoAnggota($fileInput) {
    if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($_FILES[$fileInput]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed)) {
        return null;
    }
    $fileName = 'mhs_' . time() . '_' . rand(100, 999) . '.' . $ext;
    $target   = "../uploads/" . $fileName;
    if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $target)) {
        return $fileName;
    }
    return null;
}

if (isset($_POST['tambah_pengurus'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $nim       = mysqli_real_escape_string($conn, $_POST['nim']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kata_kata = mysqli_real_escape_string($conn, $_POST['kata_kata']);
    $foto      = uploadFotoAnggota('foto');

    $foto_sql = $foto ? "'$foto'" : "NULL";
    mysqli_query($conn, "INSERT INTO pengurus (nama, nim, kategori, foto, kata_kata) VALUES ('$nama', '$nim', '$kategori', $foto_sql, '$kata_kata')");
    $notif = "Data baru berhasil ditambahkan!";
}

if (isset($_POST['edit_pengurus'])) {
    $id        = (int)$_POST['id'];
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $nim       = mysqli_real_escape_string($conn, $_POST['nim']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kata_kata = mysqli_real_escape_string($conn, $_POST['kata_kata']);

    $foto_baru = uploadFotoAnggota('foto');
    if ($foto_baru) {
        $q_old = mysqli_query($conn, "SELECT foto FROM pengurus WHERE id=$id");
        if ($old = mysqli_fetch_assoc($q_old)) {
            if (!empty($old['foto'])) @unlink("../uploads/" . $old['foto']);
        }
        mysqli_query($conn, "UPDATE pengurus SET nama='$nama', nim='$nim', kategori='$kategori', foto='$foto_baru', kata_kata='$kata_kata' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE pengurus SET nama='$nama', nim='$nim', kategori='$kategori', kata_kata='$kata_kata' WHERE id=$id");
    }
    $notif = "Data berhasil diperbarui!";
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $q_old = mysqli_query($conn, "SELECT foto FROM pengurus WHERE id=$id");
    if ($old = mysqli_fetch_assoc($q_old)) {
        if (!empty($old['foto'])) @unlink("../uploads/" . $old['foto']);
    }
    mysqli_query($conn, "DELETE FROM pengurus WHERE id=$id");
    header("Location: anggota.php?msg=deleted");
    exit;
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengurus WHERE id=$id_edit"));
}

$pengurus = mysqli_query($conn, "SELECT * FROM pengurus ORDER BY FIELD(kategori, 'wali_dosen', 'ketua', 'anggota'), id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wali, Ketua & Anggota - Admin SI Reg 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="lg:ml-64 p-4 sm:p-6 md:p-8">
        <div class="max-w-5xl mx-auto">
            <div class="mb-6">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Kelola Wali Dosen, Ketua & Anggota Kelas</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Atur foto profil, NIM, dan kata-kata/quotes yang muncul di pop-up saat kartu diklik.</p>
            </div>

            <?php if ($notif || isset($_GET['msg'])): ?>
                <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                    <?= $notif ?: "Data berhasil dihapus!" ?>
                </div>
            <?php endif; ?>

            <!-- Form Tambah / Edit -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                <h2 class="font-bold text-sm sm:text-base text-slate-800 mb-4"><?= $edit_data ? 'Edit Data, Foto & Kata-kata' : 'Tambah Data Baru' ?></h2>
                <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-xs font-semibold mb-1">Peran</label>
                        <select name="kategori" required class="w-full border rounded-xl px-3 py-2.5 text-sm bg-white">
                            <option value="anggota" <?= ($edit_data && $edit_data['kategori'] == 'anggota') ? 'selected' : '' ?>>Anggota Kelas</option>
                            <option value="ketua" <?= ($edit_data && $edit_data['kategori'] == 'ketua') ? 'selected' : '' ?>>Ketua Kelas</option>
                            <option value="wali_dosen" <?= ($edit_data && $edit_data['kategori'] == 'wali_dosen') ? 'selected' : '' ?>>Wali Dosen</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Nama Lengkap" value="<?= $edit_data ? e($edit_data['nama']) : '' ?>" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">NIM / NIP</label>
                        <input type="text" name="nim" placeholder="NIM / NIP" value="<?= $edit_data ? e($edit_data['nim']) : '' ?>" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Foto (JPG/PNG - Opsional)</label>
                        <input type="file" name="foto" accept="image/*" class="w-full border rounded-xl px-3 py-2 text-xs bg-slate-50">
                    </div>

                    <div class="sm:col-span-2 xl:col-span-4">
                        <label class="block text-xs font-semibold mb-1">Kata-Kata / Quotes / Bio (Muncul di bawah NIM & Pop-up)</label>
                        <input type="text" name="kata_kata" placeholder="Contoh: Tetap semangat ngoding walau error terus..." value="<?= $edit_data ? e($edit_data['kata_kata']) : '' ?>" class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>
                    
                    <div class="sm:col-span-2 xl:col-span-4 flex flex-wrap items-center gap-3 pt-1">
                        <?php if ($edit_data): ?>
                            <button type="submit" name="edit_pengurus" class="w-full sm:w-auto bg-amber-600 text-white font-semibold rounded-xl px-5 py-2.5 hover:bg-amber-700 text-sm">Simpan Perubahan</button>
                            <a href="anggota.php" class="w-full sm:w-auto text-center bg-slate-200 text-slate-700 font-semibold rounded-xl px-4 py-2.5 text-sm">Batal</a>
                            <?php if (!empty($edit_data['foto'])): ?>
                                <span class="text-xs text-slate-500 flex items-center gap-2">
                                    Foto saat ini: <img src="../uploads/<?= e($edit_data['foto']) ?>" class="w-8 h-8 rounded-full object-cover border">
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <button type="submit" name="tambah_pengurus" class="w-full sm:w-auto bg-red-800 text-white font-semibold rounded-xl px-5 py-2.5 hover:bg-red-900 text-sm">+ Tambah Data</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Responsif -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm min-w-[680px]">
                        <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500">
                            <tr>
                                <th class="p-4">No</th>
                                <th class="p-4">Foto</th>
                                <th class="p-4">Peran</th>
                                <th class="p-4">Nama & Kata-kata</th>
                                <th class="p-4">NIM / NIP</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php $no = 1; while ($p = mysqli_fetch_assoc($pengurus)): 
                                $words = explode(" ", $p['nama']);
                                $inisial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            ?>
                            <tr class="hover:bg-slate-50">
                                <td class="p-4 text-slate-400 text-xs"><?= $no++ ?></td>
                                <td class="p-4">
                                    <?php if (!empty($p['foto']) && file_exists("../uploads/" . $p['foto'])): ?>
                                        <img src="../uploads/<?= e($p['foto']) ?>" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                                    <?php else: ?>
                                        <div class="w-10 h-10 rounded-full bg-slate-200 text-slate-600 font-bold text-xs flex items-center justify-center">
                                            <?= $inisial ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <?php if ($p['kategori'] == 'wali_dosen'): ?>
                                        <span class="bg-slate-900 text-white text-xs px-2.5 py-1 rounded-full font-semibold">Wali Dosen</span>
                                    <?php elseif ($p['kategori'] == 'ketua'): ?>
                                        <span class="bg-red-700 text-white text-xs px-2.5 py-1 rounded-full font-semibold">Ketua Kelas</span>
                                    <?php else: ?>
                                        <span class="bg-slate-200 text-slate-700 text-xs px-2.5 py-1 rounded-full">Anggota</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4">
                                    <div class="font-semibold text-slate-900"><?= e($p['nama']) ?></div>
                                    <?php if (!empty($p['kata_kata'])): ?>
                                        <div class="text-xs text-slate-500 italic max-w-xs truncate">"<?= e($p['kata_kata']) ?>"</div>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 font-mono text-xs whitespace-nowrap"><?= e($p['nim']) ?></td>
                                <td class="p-4 text-right space-x-3 whitespace-nowrap">
                                    <a href="?edit=<?= $p['id'] ?>" class="text-amber-600 font-semibold hover:underline">Edit</a>
                                    <a href="?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus data ini?')" class="text-red-600 font-semibold hover:underline">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>