<?php 
include 'includes/config.php'; 
include 'includes/header.php'; 
?>

<div class="flex justify-between items-center mb-6">
  <h2 class="text-4xl font-bold text-brown-dark">🍪 Kelola Barang</h2>
  <button onclick="document.getElementById('modalTambah').showModal()" 
          class="bg-brown-light text-white px-6 py-3 rounded-xl hover:bg-brown-dark transition-all">
    <i class="fas fa-plus mr-2"></i>Tambah Barang
  </button>
</div>

<?php
// ==================FUNGSI: Generate ID====================//
function generateID($conn) {
    $query = "SELECT id_barang FROM barang ORDER BY id_barang DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $lastID = mysqli_fetch_assoc($result)['id_barang'] ?? null;

    if ($lastID) {
        $num = (int)substr($lastID, 3);
        $newID = 'BRG' . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newID = 'BRG001';
    }
    return $newID;
}

// ==================CREATE BARANG=====================//
if (isset($_POST['tambah'])) {
    $id_barang = generateID($conn);
    $nama = strtoupper($_POST['nama_barang']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if ($stok < 0) {
        echo "<script>alert('Stok tidak boleh negatif!');</script>";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO barang (id_barang, nama_barang, harga, stok) VALUES ('$id_barang', '$nama', '$harga', '$stok')");
        if ($insert) {
            echo "<script>alert('Barang $nama berhasil ditambahkan dengan ID $id_barang!'); window.location='barang.php';</script>";
        } else {
            echo "<script>alert('Gagal menambah barang.');</script>";
        }
    }
}

// =======================UPDATE BARANG======================//
if (isset($_POST['update'])) {
    $id = $_POST['id_barang'];
    $nama = strtoupper($_POST['nama_barang']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if ($stok < 0) {
        echo "<script>alert('Stok tidak boleh negatif!');</script>";
    } else {
        $update = mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', harga='$harga', stok='$stok' WHERE id_barang='$id'");
        if ($update) {
            echo "<script>alert('Barang berhasil diperbarui!'); window.location='barang.php';</script>";
        }
    }
}

// ====================DELETE BARANG======================== //
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    $query = "DELETE FROM barang WHERE id_barang='$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Barang berhasil dihapus!'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal hapus: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!-- ==================== TABEL DATA BARANG ==================== -->
<div class="bg-white rounded-2xl shadow-lg border border-[#E0C097] overflow-hidden">
  <table class="w-full min-w-[900px] border-collapse">
    <thead class="bg-gradient-to-r from-peach to-cream">
      <tr>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">ID</th>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">Nama Barang</th>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">Harga</th>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">Stok</th>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-border-light">
      <?php 
      $barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang ASC");
      while ($row = mysqli_fetch_assoc($barang)) { 
      ?>
      <tr class="hover:bg-cream transition-all">
        <td class="px-6 py-2 font-mono"><?php echo $row['id_barang']; ?></td>
        <td class="px-6 py-2 font-semibold"><?php echo $row['nama_barang']; ?></td>
        <td class="px-6 py-2">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
        <td class="px-6 py-2"><?php echo $row['stok']; ?></td>
        <td class="px-6 py-2 flex space-x-2">
          <button onclick="editBarang('<?php echo $row['id_barang']; ?>', '<?php echo $row['nama_barang']; ?>', '<?php echo $row['harga']; ?>', '<?php echo $row['stok']; ?>')" 
                  class="px-2 py-1 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all">
            <i class="fas fa-edit"></i>
          </button>
          <a href="?hapus=<?php echo $row['id_barang']; ?>" onclick="return confirm('Yakin hapus barang ini?')" 
             class="px-2 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all">
            <i class="fas fa-trash"></i>
          </a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<!-- ==================== MODAL TAMBAH ==================== -->
<dialog id="modalTambah" class="p-0 rounded-2xl shadow-2xl">
  <form method="POST" class="bg-white p-8 rounded-2xl w-[400px] border-2 border-border-light">
    <h3 class="text-2xl font-bold text-brown-dark mb-4">🍰 Tambah Barang</h3>
    
    <!-- ID otomatis ditampilkan -->
    <?php $nextID = generateID($conn); ?>
    <input type="text" value="<?php echo $nextID; ?>" readonly 
           class="w-full mb-3 p-3 border-2 rounded-lg bg-peach font-bold text-brown-dark">

    <input type="text" name="nama_barang" placeholder="Nama Barang" required 
           class="w-full mb-3 p-3 border-2 rounded-lg" oninput="this.value = this.value.toUpperCase()">
    <input type="number" name="harga" placeholder="Harga (Rp)" required class="w-full mb-3 p-3 border-2 rounded-lg">
    <input type="number" name="stok" placeholder="Stok" required class="w-full mb-3 p-3 border-2 rounded-lg">

    <div class="flex justify-between mt-4">
      <button type="submit" name="tambah" class="bg-green-500 text-white px-5 py-2 rounded-lg hover:bg-green-600">Simpan</button>
      <button type="button" onclick="document.getElementById('modalTambah').close()" class="bg-gray-400 text-white px-5 py-2 rounded-lg hover:bg-gray-500">Batal</button>
    </div>
  </form>
</dialog>

<!-- ==================== MODAL EDIT ==================== -->
<dialog id="modalEdit" class="p-0 rounded-2xl shadow-2xl">
  <form method="POST" class="bg-white p-8 rounded-2xl w-[400px] border-2 border-border-light">
    <h3 class="text-2xl font-bold text-brown-dark mb-4">✏️ Edit Barang</h3>
    <input type="hidden" name="id_barang" id="edit_id">
    <input type="text" name="nama_barang" id="edit_nama" required class="w-full mb-3 p-3 border-2 rounded-lg" 
           oninput="this.value = this.value.toUpperCase()">
    <input type="number" name="harga" id="edit_harga" required class="w-full mb-3 p-3 border-2 rounded-lg">
    <input type="number" name="stok" id="edit_stok" required class="w-full mb-3 p-3 border-2 rounded-lg">
    <div class="flex justify-between mt-4">
      <button type="submit" name="update" class="bg-blue-500 text-white px-5 py-2 rounded-lg hover:bg-blue-600">Update</button>
      <button type="button" onclick="document.getElementById('modalEdit').close()" class="bg-gray-400 text-white px-5 py-2 rounded-lg hover:bg-gray-500">Batal</button>
    </div>
  </form>
</dialog>

<script>
function editBarang(id, nama, harga, stok) {
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_harga').value = harga;
  document.getElementById('edit_stok').value = stok;
  document.getElementById('modalEdit').showModal();
}
</script>
