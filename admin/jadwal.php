<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$notif = '';

if (isset($_POST['tambah_jadwal'])) {
    $hari        = mysqli_real_escape_string($conn, $_POST['hari']);
    $jam_mulai   = mysqli_real_escape_string($conn, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($conn, $_POST['jam_selesai']);
    $mata_kuliah = mysqli_real_escape_string($conn, $_POST['mata_kuliah']);
    $ruangan     = mysqli_real_escape_string($conn, $_POST['ruangan']);
    $dosen       = mysqli_real_escape_string($conn, $_POST['dosen']);

    mysqli_query($conn, "INSERT INTO jadwal (hari, jam_mulai, jam_selesai, mata_kuliah, ruangan, dosen) 
        VALUES ('$hari', '$jam_mulai', '$jam_selesai', '$mata_kuliah', '$ruangan', '$dosen')");
    $notif = "Jadwal kuliah berhasil ditambahkan!";
}

if (isset($_POST['edit_jadwal'])) {
    $id          = (int)$_POST['id'];
    $hari        = mysqli_real_escape_string($conn, $_POST['hari']);
    $jam_mulai   = mysqli_real_escape_string($conn, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($conn, $_POST['jam_selesai']);
    $mata_kuliah = mysqli_real_escape_string($conn, $_POST['mata_kuliah']);
    $ruangan     = mysqli_real_escape_string($conn, $_POST['ruangan']);
    $dosen       = mysqli_real_escape_string($conn, $_POST['dosen']);

    mysqli_query($conn, "UPDATE jadwal SET 
        hari='$hari', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai', 
        mata_kuliah='$mata_kuliah', ruangan='$ruangan', dosen='$dosen' WHERE id=$id");
    $notif = "Jadwal kuliah berhasil diperbarui!";
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM jadwal WHERE id=$id");
    header("Location: jadwal.php?msg=deleted");
    exit;
}

$edit_jadwal = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $edit_jadwal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jadwal WHERE id=$id_edit"));
}

$jadwal_list = mysqli_query($conn, "SELECT * FROM jadwal ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jam_mulai ASC");
$hari_opsi   = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal - Admin SI Reg 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="lg:ml-64 p-4 sm:p-6 md:p-8">
        <div class="max-w-5xl mx-auto">
            <div class="mb-6">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Kelola Jadwal Kuliah</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Jadwal otomatis dikelompokkan berdasarkan hari di halaman depan.</p>
            </div>

            <?php if ($notif || isset($_GET['msg'])): ?>
                <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                    <?= $notif ?: "Jadwal berhasil dihapus!" ?>
                </div>
            <?php endif; ?>

            <!-- Form Tambah / Edit -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                <h2 class="font-bold text-sm sm:text-base text-slate-800 mb-4"><?= $edit_jadwal ? 'Edit Jadwal Kuliah' : 'Tambah Jadwal Baru' ?></h2>
                <form method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php if ($edit_jadwal): ?>
                        <input type="hidden" name="id" value="<?= $edit_jadwal['id'] ?>">
                    <?php endif; ?>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Hari</label>
                        <select name="hari" required class="w-full border rounded-xl px-3 py-2.5 text-sm bg-white">
                            <?php foreach ($hari_opsi as $h): ?>
                                <option value="<?= $h ?>" <?= ($edit_jadwal && $edit_jadwal['hari'] == $h) ? 'selected' : '' ?>><?= $h ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" value="<?= $edit_jadwal ? $edit_jadwal['jam_mulai'] : '' ?>" required class="w-full border rounded-xl px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Jam Selesai</label>
                        <input type="time" name="jam_selesai" value="<?= $edit_jadwal ? $edit_jadwal['jam_selesai'] : '' ?>" required class="w-full border rounded-xl px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Mata Kuliah</label>
                        <input type="text" name="mata_kuliah" placeholder="Contoh: Sistem Enterprise" value="<?= $edit_jadwal ? e($edit_jadwal['mata_kuliah']) : '' ?>" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Ruang / Kelas</label>
                        <input type="text" name="ruangan" placeholder="Contoh: Gedung IOT 302" value="<?= $edit_jadwal ? e($edit_jadwal['ruangan']) : '' ?>" required class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Dosen Pengampu</label>
                        <input type="text" name="dosen" placeholder="Nama Dosen (Opsional)" value="<?= $edit_jadwal ? e($edit_jadwal['dosen']) : '' ?>" class="w-full border rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3 flex flex-wrap gap-2 pt-1">
                        <?php if ($edit_jadwal): ?>
                            <button type="submit" name="edit_jadwal" class="w-full sm:w-auto bg-amber-600 text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-amber-700 text-sm">Simpan Perubahan</button>
                            <a href="jadwal.php" class="w-full sm:w-auto text-center bg-slate-200 text-slate-700 font-semibold px-4 py-2.5 rounded-xl text-sm">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="tambah_jadwal" class="w-full sm:w-auto bg-red-800 text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-red-900 text-sm">+ Tambah Jadwal</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Tabel Jadwal Responsif -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm min-w-[640px]">
                        <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500">
                            <tr>
                                <th class="p-4">Hari</th>
                                <th class="p-4">Jam</th>
                                <th class="p-4">Mata Kuliah</th>
                                <th class="p-4">Kelas / Ruangan</th>
                                <th class="p-4">Dosen</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php while ($j = mysqli_fetch_assoc($jadwal_list)): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="p-4"><span class="bg-red-100 text-red-800 font-bold text-xs px-2.5 py-1 rounded-lg"><?= e($j['hari']) ?></span></td>
                                <td class="p-4 font-mono text-xs whitespace-nowrap"><?= date('H:i', strtotime($j['jam_mulai'])) ?> - <?= date('H:i', strtotime($j['jam_selesai'])) ?></td>
                                <td class="p-4 font-bold text-slate-900"><?= e($j['mata_kuliah']) ?></td>
                                <td class="p-4 text-slate-600"><?= e($j['ruangan']) ?></td>
                                <td class="p-4 text-slate-500 text-xs"><?= e($j['dosen']) ?></td>
                                <td class="p-4 text-right space-x-3 whitespace-nowrap">
                                    <a href="?edit=<?= $j['id'] ?>" class="text-amber-600 font-semibold hover:underline">Edit</a>
                                    <a href="?hapus=<?= $j['id'] ?>" onclick="return confirm('Hapus jadwal ini?')" class="text-red-600 font-semibold hover:underline">Hapus</a>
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