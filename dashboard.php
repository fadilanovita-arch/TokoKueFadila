<?php
include 'includes/config.php';
include 'includes/header.php';
?>

<div class="p-6">
  <h1 class="text-4xl font-bold text-brown-dark mb-6">🍪 Toko Kue Fadila </h1>
  <p class="text-brown-dark opacity-75 mb-10">Ringkasan data toko kue dan aktivitas penjualan</p>

  <?php
  // Total barang
  $totalBarang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang"))['total'];

  // Total pembeli
  $totalPembeli = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pembeli"))['total'];

  // Total transaksi
  $totalTransaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi"))['total'];

  // Total pendapatan
  $totalPendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM transaksi"))['total'];
  $totalPendapatan = $totalPendapatan ? $totalPendapatan : 0;

  // Barang terlaris
  $barangTerlaris = mysqli_fetch_assoc(mysqli_query($conn, "
      SELECT b.nama_barang, SUM(t.jumlah) AS total_terjual 
      FROM transaksi t 
      JOIN barang b ON t.id_barang = b.id_barang 
      GROUP BY t.id_barang 
      ORDER BY total_terjual DESC 
      LIMIT 1
  "));

  $namaBarangTerlaris = $barangTerlaris ? $barangTerlaris['nama_barang'] : '-';
  $jumlahTerjual = $barangTerlaris ? $barangTerlaris['total_terjual'] : 0;
  ?>

  <!-- ================= STATISTIK CARD ================= -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
  <!-- Total Barang -->
  <div class="bg-white border-2 border-border-light rounded-2xl shadow-lg p-6 mb-8 transition-all duration-300 p-5 flex flex-col items-center justify-center text-center">
    <div class="text-3xl mb-2">📦</div>
    <h3 class="text-base font-semibold text-brown-dark mb-1 tracking-wide">Total Barang</h3>
    <p class="text-2xl font-bold text-brown-dark mt-1"><?php echo $totalBarang; ?></p>
  </div>

  <!-- Total Pembeli -->
  <div class="bg-white border-2 border-border-light rounded-2xl shadow-lg p-6 mb-8 transition-all duration-300 p-5 flex flex-col items-center justify-center text-center">
    <div class="text-3xl mb-2">👥</div>
    <h3 class="text-base font-semibold text-brown-dark mb-1 tracking-wide">Total Pembeli</h3>
    <p class="text-2xl font-bold text-brown-dark mt-1"><?php echo $totalPembeli; ?></p>
  </div>

  <!-- Total Transaksi -->
   <div class="bg-white border-2 border-border-light rounded-2xl shadow-lg p-6 mb-8 transition-all duration-300 p-5 flex flex-col items-center justify-center text-center">
    <div class="text-3xl mb-2">🛒</div>
    <h3 class="text-base font-semibold text-brown-dark mb-1 tracking-wide">Total Transaksi</h3>
    <p class="text-2xl font-bold text-brown-dark mt-1"><?php echo $totalTransaksi; ?></p>
  </div>

  <!-- Total Pendapatan -->
  <div class="bg-white border-2 border-border-light rounded-2xl shadow-lg p-6 mb-8 transition-all duration-300 p-5 flex flex-col items-center justify-center text-center">
    <div class="text-3xl mb-2">💰</div>
    <h3 class="text-base font-semibold text-brown-dark mb-1 tracking-wide">Total Pendapatan</h3>
    <p class="text-2xl font-bold text-brown-dark mt-1">
      Rp <?php echo number_format($totalPendapatan, 0, ',', '.'); ?>
    </p>
  </div>
</div>

  <!-- ================= BARANG TERLARIS ================= -->
  <div class="bg-white border-2 border-border-light rounded-2xl shadow-lg p-6 mb-8">
  <h3 class="text-2xl font-semibold text-brown-dark mb-4">🏆 Barang Terlaris</h3>

  <?php
  // Ambil 5 barang terlaris berdasarkan total terjual
  $queryTerlaris = "
      SELECT b.nama_barang, SUM(t.jumlah) AS total_terjual
      FROM transaksi t
      JOIN barang b ON t.id_barang = b.id_barang
      GROUP BY b.id_barang
      ORDER BY total_terjual DESC
      LIMIT 3
  ";
  $resultTerlaris = mysqli_query($conn, $queryTerlaris);
  $rank = 1;

  while ($row = mysqli_fetch_assoc($resultTerlaris)) {
      $nama = strtoupper($row['nama_barang']);
      $terjual = $row['total_terjual'];

      // Warna berbeda untuk ranking pertama
      $bg = $rank == 1 ? 'bg-blue-50 border-blue-200' : 'bg-gray-50';
      echo "
      <div class='flex justify-between items-center mb-2 p-3 rounded-xl {$bg}'>
        <div class='flex items-center gap-3'>
          <span class='bg-brown-light text-white text-sm font-bold w-6 h-6 flex items-center justify-center rounded-full'>{$rank}</span>
          <span class='text-brown-dark font-semibold'>{$nama}</span>
        </div>
        <span class='text-brown-dark text-sm font-medium'>{$terjual} terjual</span>
      </div>
      ";
      $rank++;
  }
  ?>
</div>


  <!-- ================= GRAFIK PENDAPATAN ================= -->
  <div class="bg-white border-2 border-border-light rounded-2xl shadow-lg p-6">
    <h3 class="text-2xl font-bold text-brown-dark mb-6">📈 Grafik Pendapatan Harian</h3>
    <canvas id="chartPendapatan" height="100"></canvas>
  </div>

  <?php
  // Ambil data pendapatan harian
  $dataChart = mysqli_query($conn, "
      SELECT tanggal, SUM(total_harga) AS pendapatan 
      FROM transaksi 
      GROUP BY tanggal 
      ORDER BY tanggal ASC
  ");
  $tanggalArr = [];
  $pendapatanArr = [];
  while ($row = mysqli_fetch_assoc($dataChart)) {
      $tanggalArr[] = $row['tanggal'];
      $pendapatanArr[] = $row['pendapatan'];
  }
  ?>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
  const ctx = document.getElementById('chartPendapatan').getContext('2d');
  new Chart(ctx, {
      type: 'line',
      data: {
          labels: <?php echo json_encode($tanggalArr); ?>,
          datasets: [{
              label: 'Pendapatan Harian',
              data: <?php echo json_encode($pendapatanArr); ?>,
              borderColor: '#D2691E',
              backgroundColor: '#FFDAB9',
              borderWidth: 3,
              tension: 0.4,
              fill: true,
              pointBackgroundColor: '#D2691E',
          }]
      },
      options: {
          responsive: true,
          scales: {
              y: { beginAtZero: true }
          },
          plugins: {
              legend: { display: true, labels: { color: '#4B3621' } }
          }
      }
  });
  </script>
