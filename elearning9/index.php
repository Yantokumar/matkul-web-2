<?php
session_start();

if (isset($_POST['submit'])) {
    $_SESSION["nama"] = $_POST["nama"];
    $_SESSION["umur"] = $_POST["umur"];
    $_SESSION["email"] = $_POST["email"];
    header("Location: index.php?step=2");
}
$step = isset($_GET['step']) ? $_GET['step'] : 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktikum Modul 7 - Bahrudin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-md border-t-4 border-blue-500">
        
        <?php if ($step == 1): ?>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang</h1>
            <p class="text-sm text-gray-500 mb-6">Silakan isi identitas Anda di bawah ini:</p>
            
            <form action="" method="post" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full border-2 border-gray-100 rounded-lg p-2 focus:border-blue-400 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600">Umur</label>
                    <input type="number" name="umur" required class="w-full border-2 border-gray-100 rounded-lg p-2 focus:border-blue-400 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600">Alamat Email</label>
                    <input type="email" name="email" required class="w-full border-2 border-gray-100 rounded-lg p-2 focus:border-blue-400 outline-none transition">
                </div>
                <button type="submit" name="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 shadow-lg transition">Kirim Data</button>
            </form>

        <?php elseif ($step == 2): ?>
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Halo, <?php echo $_SESSION["nama"] ?? 'Tamu'; ?>!</h1>
                <div class="mt-6 p-4 bg-gray-50 rounded-lg text-left space-y-2">
                    <p class="text-gray-600 italic">Data yang tersimpan di Session:</p>
                    <p><strong>Umur:</strong> <?php echo $_SESSION["umur"] ?? '-'; ?> tahun</p>
                    <p><strong>Email:</strong> <?php echo $_SESSION["email"] ?? '-'; ?></p>
                </div>
                <div class="mt-8">
                    <a href="index.php?step=3" class="text-blue-600 font-semibold hover:underline">Hancurkan Session & Keluar →</a>
                </div>
            </div>

        <?php elseif ($step == 3): ?>
            <?php session_destroy(); ?>
            <div class="text-center">
                <h2 class="text-xl font-bold text-red-500 mb-4">Session Telah Dihapus!</h2>
                <p class="text-gray-600 mb-6">Data Anda sudah tidak ada di memori server.</p>
                <a href="index.php" class="inline-block bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900 transition">Kembali ke Form</a>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>    </div>

</body>
</html>