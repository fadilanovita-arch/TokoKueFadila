<?php
include 'includes/config.php';
include 'includes/header.php';

// ----------- FUNGSI AUTO ID TRANSAKSI -----------
function generateID($conn) {
    $query = "SELECT * FROM transaksi ORDER BY CAST(SUBSTRING(id_transaksi, 4) AS UNSIGNED) DESC";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $lastID = mysqli_fetch_assoc($result)['id_transaksi'];
        $num = (int) substr($lastID, 3);
        return 'TRX' . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
    } else {
        return 'TRX001';
    }
}
$idBaru = generateID($conn);

// ----------- TAMBAH TRANSAKSI -----------
if (isset($_POST['tambah'])) {
    $id_pembeli = $_POST['id_pembeli'] ?? '';
    $id_barang  = $_POST['id_barang'] ?? '';
    $jumlah     = (int)($_POST['jumlah'] ?? 0);
    $tanggal    = date('Y-m-d');

    if (empty($id_pembeli) || empty($id_barang) || $jumlah <= 0) {
        echo "<script>alert('Pastikan semua data terisi.'); window.location='transaksi.php';</script>";
        exit;
    }

    $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id_barang'"));
    if (!$barang) {
        echo "<script>alert('Barang tidak ditemukan'); window.location='transaksi.php';</script>";
        exit;
    }

    if ($jumlah > $barang['stok']) {
        echo "<script>alert('Stok tidak cukup!'); window.location='transaksi.php';</script>";
        exit;
    }

    $idTransaksi = generateID($conn);
    $total = $barang['harga'] * $jumlah;

    $insert = mysqli_query($conn, "INSERT INTO transaksi (id_transaksi, id_pembeli, id_barang, jumlah, total_harga, tanggal)
        VALUES ('$idTransaksi','$id_pembeli','$id_barang','$jumlah','$total','$tanggal')");
    if ($insert) {
        mysqli_query($conn, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang='$id_barang'");
        echo "<script>alert('Transaksi berhasil ditambahkan!'); window.location='transaksi.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan transaksi');</script>";
    }
}

// ----------- HAPUS TRANSAKSI -----------
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $rows = mysqli_query($conn, "SELECT id_barang, jumlah FROM transaksi WHERE id_transaksi='$id'");
    while ($r = mysqli_fetch_assoc($rows)) {
        mysqli_query($conn, "UPDATE barang SET stok = stok + {$r['jumlah']} WHERE id_barang='{$r['id_barang']}'");
    }
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi='$id'");
    echo "<script>alert('Transaksi dihapus'); window.location='transaksi.php';</script>";
}

// ----------- FILTER TANGGAL -----------
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';
$where = '';
if ($start_date && $end_date) {
    $where = "WHERE t.tanggal BETWEEN '$start_date' AND '$end_date'";
}

$sql = "SELECT t.id_transaksi, t.tanggal, t.jumlah, t.total_harga, 
        p.nama_pembeli, b.nama_barang, p.id_pembeli, b.id_barang
        FROM transaksi t
        JOIN pembeli p ON t.id_pembeli=p.id_pembeli
        JOIN barang b ON t.id_barang=b.id_barang
        $where
        ORDER BY t.tanggal ASC, CAST(SUBSTRING(t.id_transaksi, 4) AS UNSIGNED) ASC";

$data = mysqli_query($conn, $sql);
$pembeli = mysqli_query($conn, "SELECT * FROM pembeli");
$barang = mysqli_query($conn, "SELECT * FROM barang");
?>

<div class="flex justify-between items-center mb-6">
  <h2 class="text-4xl font-bold">🛒 Kelola Transaksi</h2>
  <div class="flex gap-2">
    <button onclick="cetakTransaksi()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
      <i class="fas fa-print mr-1"></i> Cetak PDF
    </button>
    <button onclick="document.getElementById('modalTambah').showModal()" class="bg-brown-light text-white px-6 py-3 rounded-xl hover:bg-brown-dark transition-all">
      + Tambah Transaksi
    </button>
  </div>
</div>

<form method="GET" class="flex gap-2 items-end mb-4">
    <div>
        <label>Dari:</label>
        <input type="date" name="start_date" class="border rounded px-2 py-1" value="<?= htmlspecialchars($start_date) ?>">
    </div>
    <div>
        <label>Sampai:</label>
        <input type="date" name="end_date" class="border rounded px-2 py-1" value="<?= htmlspecialchars($end_date) ?>">
    </div>
    <button type="submit" class="bg-brown-light text-white px-4 py-2 rounded hover:bg-brown-dark">Filter</button>
</form>

<div class="bg-white rounded-2xl shadow-lg border border-[#E0C097] overflow-hidden">
  <table class="w-full min-w-[900px] border-collapse">
    <thead class="bg-gradient-to-r from-peach to-cream">
      <tr>
        <th class="px-5 py-3 text-left">ID Transaksi</th>
        <th class="px-5 py-4 text-left">Tanggal</th>
        <th class="px-6 py-4 text-left">Pembeli</th>
        <th class="px-6 py-4 text-left">Barang</th>
        <th class="px-5 py-3 text-left">Jumlah</th>
        <th class="px-6 py-4 text-left">Total Harga</th>
        <th class="px-6 py-4 text-left">Aksi</th>
      </tr>
    </thead>
   <tbody class="divide-y divide-border-light">
      <?php
      $total = 0;
      if (mysqli_num_rows($data) == 0) {
          echo "<tr><td colspan='7' class='text-center py-4 text-gray-500'>Tidak ada data transaksi</td></tr>";
      } else {
          while ($r = mysqli_fetch_assoc($data)) {
              $total += $r['total_harga'];
              echo "<tr class='hover:bg-cream transition-all'>
                  <td class='px-5 py-3'>{$r['id_transaksi']}</td>
                  <td class='px-5 py-3'>{$r['tanggal']}</td>
                  <td class='px-6 py-3'>{$r['nama_pembeli']}</td>
                  <td class='px-6 py-3'>{$r['nama_barang']}</td>
                  <td class='px-5 py-3'>{$r['jumlah']}</td>
                  <td class='px-6 py-4 font-semibold'>Rp " . number_format($r['total_harga'],0,',','.') . "</td>
                  <td class='px-6 py-4'>
                    <a href='?hapus={$r['id_transaksi']}' onclick='return confirm(\"Hapus transaksi {$r['id_transaksi']}?\")' class='bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600'>
                      <i class='fas fa-trash'></i>
                    </a>
                  </td>
              </tr>";
          }
          echo "<tr class='bg-gray-200 font-bold'>
            <td colspan='5' class='text-right px-6 py-4'>Total Keseluruhan:</td>
            <td class='px-6 py-4'>Rp " . number_format($total,0,',','.') . "</td>
            <td></td>
          </tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<!-- Modal Tambah -->
<dialog id="modalTambah" class="p-0 rounded-2xl shadow-2xl">
  <form method="POST" class="bg-white p-8 rounded-2xl w-[420px] border">
    <h3 class="text-2xl font-bold mb-4">Tambah Transaksi</h3>
    <label>ID Transaksi</label>
    <input type="text" value="<?= htmlspecialchars($idBaru) ?>" readonly class="w-full mb-3 p-3 border rounded bg-gray-100 font-bold">

    <label>Pembeli</label>
    <select name="id_pembeli" required class="w-full mb-3 p-3 border rounded">
      <option value="">-- Pilih Pembeli --</option>
      <?php while ($p = mysqli_fetch_assoc($pembeli)) {
        echo "<option value='{$p['id_pembeli']}'>{$p['id_pembeli']} - {$p['nama_pembeli']}</option>";
      } ?>
    </select>

    <label>Barang</label>
    <select name="id_barang" id="barangSelect" required class="w-full mb-3 p-3 border rounded" onchange="updateHarga()">
      <option value="">-- Pilih Barang --</option>
      <?php 
      mysqli_data_seek($barang, 0);
      while ($b = mysqli_fetch_assoc($barang)) {
        $stok = $b['stok'];
        $dis = $stok <= 0 ? 'disabled' : '';
        echo "<option value='{$b['id_barang']}' data-harga='{$b['harga']}' data-stok='{$stok}' {$dis}>{$b['nama_barang']} (Stok: {$stok})</option>";
      }
      ?>
    </select>

    <label>Jumlah</label>
    <input type="number" name="jumlah" id="jumlahBarang" value="1" min="1" class="w-full mb-3 p-3 border rounded" oninput="updateHarga()">

    <label>Total Harga</label>
    <input type="text" id="totalHarga" readonly class="w-full mb-3 p-3 border rounded bg-gray-100 font-semibold">

    <div class="flex justify-between mt-4">
      <button type="submit" name="tambah" class="bg-green-500 text-white px-5 py-2 rounded-lg">Simpan</button>
      <button type="button" onclick="document.getElementById('modalTambah').close()" class="bg-gray-400 text-white px-5 py-2 rounded-lg">Batal</button>
    </div>
  </form>
</dialog>

<script>
function toInt(v){return parseInt(v)||0;}
function updateHarga(){
  const sel=document.getElementById('barangSelect');
  const opt=sel.options[sel.selectedIndex];
  const harga=opt?parseFloat(opt.dataset.harga||0):0;
  const stok=opt?parseInt(opt.dataset.stok||0):0;
  const jumlah=toInt(document.getElementById('jumlahBarang').value);
  if(jumlah>stok && stok>0){
    document.getElementById('jumlahBarang').value=stok;
    alert('Jumlah melebihi stok tersedia ('+stok+')');
  }
  const total=harga*toInt(document.getElementById('jumlahBarang').value);
  document.getElementById('totalHarga').value=total?'Rp '+total.toLocaleString('id-ID'):'';
}

// CETAK 
function cetakTransaksi(){
  const printWindow=window.open('','', 'width=900,height=600');
  printWindow.document.write(`
    <html><head><title>Laporan Transaksi</title>
    <style>
      body{font-family:Arial;margin:20px;}
      h2{text-align:center;}
      table{width:100%;border-collapse:collapse;margin-top:20px;}
      th,td{border:1px solid #999;padding:8px;text-align:left;}
      th{background:#f7c6a7;}
    </style>
    </head><body>
      <h2>Laporan Transaksi</h2>
      ${document.querySelector('table').outerHTML}
      <p style="text-align:right;margin-top:20px;">Dicetak: ${new Date().toLocaleString('id-ID')}</p>
    </body></html>
  `);
  printWindow.document.close();
  printWindow.print();
}
</script>
