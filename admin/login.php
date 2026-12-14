<?php
require '../config.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$username'");
    if ($admin = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SI Reg 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md border border-slate-200">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Login Admin</h2>
        <p class="text-sm text-slate-500 mb-6">Kelola konten publik web SI Reg 2</p>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg text-sm mb-4"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <input type="text" name="username" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-red-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-red-700">
            </div>
            <button type="submit" class="w-full bg-red-800 text-white font-semibold py-2.5 rounded-lg hover:bg-red-900 transition">
                Masuk Dashboard
            </button>
        </form>
        <div class="text-center text-sm text-slate-600 mt-5">
            <a href="../index.php" class="hover:text-red-800 hover:underline">&larr; Kembali ke Web Publik</a>
        </div>
    </div>
</body>
</html>