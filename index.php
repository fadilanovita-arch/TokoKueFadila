<?php
session_start();
include 'includes/config.php';

// =================== LOGOUT ===================
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// =================== LOGIN CHECK ===================
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// =================== LOGIN PROCESS ===================
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // demo login sederhana (bisa diganti tabel user di DB)
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Kue Fadila - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        body {
            background:url('assets/kue.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
        }

        .login-box {
            background-color: rgba(255, 248, 240, 0.9);
            border: 2px solid #e6c9a8;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            border-radius: 20px;
            padding: 2rem;
            width: 380px;
            position: relative;
            z-index: 2;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>
    <div class="login-box">
        <div class="text-center mb-6">
            <div class="text-6xl mb-3">🍪</div>
            <h1 class="text-2xl font-bold text-[#8b5a2b]">Toko Kue Fadila</h1>
            <p class="text-sm text-[#b87333] opacity-70">Sistem Manajemen Toko</p>
        </div>

        <?php if (!empty($error)): ?>
            <p class="bg-red-100 text-red-600 px-4 py-2 rounded-lg mb-4 text-center"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#8b5a2b] mb-1">Username</label>
                <input type="text" name="username" required
                    class="w-full border-2 border-[#e6c9a8] rounded-lg p-3 focus:ring-2 focus:ring-[#b87333]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#8b5a2b] mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border-2 border-[#e6c9a8] rounded-lg p-3 focus:ring-2 focus:ring-[#b87333]">
            </div>

            <button type="submit" name="login"
                class="w-full bg-[#b87333] text-white py-3 rounded-lg hover:bg-[#8b5a2b] transition-all shadow-md font-semibold flex justify-center items-center gap-2 active:scale-95 focus:ring-2 focus:ring-[#b87333] focus:outline-none">
                <i class="fas fa-sign-in-alt"></i>
                <span>Masuk</span>
            </button>
        </form>

        <div class="text-center text-xs text-[#8b5a2b] mt-6 opacity-70">
        <p class="text-xs text-gray-500 mt-5">© <?= date('Y') ?> Fadila Novitasari</p>
        </div>
    </div>
</body>
</html>
