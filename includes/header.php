<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Proteksi login – kalau belum login, arahkan ke index.php
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Toko Kue Fadila</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'cream': '#FFF5E6',
            'brown-light': '#D2691E',
            'peach': '#FFDAB9',
            'brown-dark': '#4B3621',
            'border-light': '#E0C097'
          }
        }
      }
    }
  </script>
</head>
<body class="bg-cream text-brown-dark min-h-screen">

<!-- ========== SIDEBAR ========== -->
<div class="flex">
  <aside class="w-64 bg-white border-r-2 border-border-light h-screen fixed left-0 top-0 shadow-lg flex flex-col">
    <div class="p-6 border-b-2 border-border-light bg-gradient-to-r from-cream to-peach">
      <div class="flex items-center space-x-3">
        <div class="text-3xl">🍪</div>
        <div>
          <h1 class="text-lg font-bold text-brown-dark">Toko Kue Fadila</h1>
          <p class="text-xs opacity-70 text-brown-dark">Manajemen Toko</p>
        </div>
      </div>
    </div>

    <nav class="flex-1 p-4 space-y-2">
      <a href="dashboard.php" class="flex items-center p-3 rounded-lg hover:bg-peach transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-peach font-semibold' : ''; ?>">
        <i class="fas fa-chart-line mr-3 text-brown-light"></i> Dashboard
      </a>

      <a href="barang.php" class="flex items-center p-3 rounded-lg hover:bg-peach transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'barang.php' ? 'bg-peach font-semibold' : ''; ?>">
        <i class="fas fa-cookie-bite mr-3 text-brown-light"></i> Barang
      </a>

      <a href="pembeli.php" class="flex items-center p-3 rounded-lg hover:bg-peach transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'pembeli.php' ? 'bg-peach font-semibold' : ''; ?>">
        <i class="fas fa-users mr-3 text-brown-light"></i> Pembeli
      </a>

      <a href="transaksi.php" class="flex items-center p-3 rounded-lg hover:bg-peach transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'bg-peach font-semibold' : ''; ?>">
        <i class="fas fa-shopping-cart mr-3 text-brown-light"></i> Transaksi
      </a>
    </nav>

    <div class="p-4 border-t-2 border-border-light">
      <!-- Logout langsung kembali ke index.php -->
      <a href="index.php?logout" class="w-full flex items-center justify-center p-3 bg-gradient-to-r from-red-400 to-red-500 text-white rounded-lg hover:scale-105 transition-all">
        <i class="fas fa-sign-out-alt mr-2"></i> Logout
      </a>
    </div>
  </aside>

  <!-- ========== KONTEN UTAMA ========== -->
  <main class="ml-64 w-full p-8">
