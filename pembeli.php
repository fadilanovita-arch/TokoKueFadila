<?php 
include 'includes/config.php'; 
include 'includes/header.php'; 
?>

<div class="flex justify-between items-center mb-6">
  <h2 class="text-4xl font-bold text-brown-dark">👥 Kelola Pembeli</h2>
  <button onclick="document.getElementById('modalTambahPembeli').showModal()" 
          class="bg-brown-light text-white px-6 py-3 rounded-xl hover:bg-brown-dark transition-all">
    <i class="fas fa-plus mr-2"></i>Tambah Pembeli
  </button>
</div>

<?php
// ----------- FUNGSI AUTO ID OTOMATIS -----------
function generateIDPembeli($conn) {
    $query = "SELECT id_pembeli FROM pembeli ORDER BY id_pembeli DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $lastID = mysqli_fetch_assoc($result)['id_pembeli'] ?? null;

    if ($lastID) {
        $num = (int)substr($lastID, 3);
        $newID = 'PBL' . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newID = 'PBL001';
    }
    return $newID;
}

// ----------- CREATE TABLE -----------
if (isset($_POST['tambah'])) {
    $id_pembeli = generateIDPembeli($conn);
    $nama   = trim($_POST['nama_pembeli']);
    $alamat = trim($_POST['alamat']);

    if (empty($nama) || empty($alamat)) {
        echo "<script>alert('Nama dan alamat harus diisi!');</script>";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO pembeli (id_pembeli, nama_pembeli, alamat) VALUES ('$id_pembeli', '$nama', '$alamat')");
        if ($insert) {
            echo "<script>alert('Pembeli $nama berhasil ditambahkan dengan ID $id_pembeli!'); window.location='pembeli.php';</script>";
        } else {
            echo "<script>alert('Gagal menambah pembeli.');</script>";
        }
    }
}

// ----------- UPDATE PEMBELI -----------
if (isset($_POST['update'])) {
    $id     = $_POST['id_pembeli'];
    $nama   = trim($_POST['nama_pembeli']);
    $alamat = trim($_POST['alamat']);

    if (empty($nama) || empty($alamat)) {
        echo "<script>alert('Nama dan alamat tidak boleh kosong!');</script>";
    } else {
        mysqli_query($conn, "UPDATE pembeli SET nama_pembeli='$nama', alamat='$alamat' WHERE id_pembeli='$id'");
        echo "<script>alert('Data pembeli berhasil diperbarui!'); window.location='pembeli.php';</script>";
    }
}

// ----------- DELETE PEMBELI -----------
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    if (mysqli_query($conn, "DELETE FROM pembeli WHERE id_pembeli='$id'")) {
        echo "<script>alert('Data pembeli berhasil dihapus!'); window.location='pembeli.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!-- ==================== TABEL DATA PEMBELI ==================== -->
<div class="bg-white rounded-2xl shadow-lg border border-[#E0C097] overflow-hidden">
  <table class="w-full min-w-[900px] border-collapse">
    <thead class="bg-gradient-to-r from-peach to-cream">
      <tr>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">ID</th>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">Nama Pembeli</th>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">Alamat</th>
        <th class="px-6 py-4 text-left font-bold text-brown-dark">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-border-light">
      <?php 
      $pembeli = mysqli_query($conn, "SELECT * FROM pembeli ORDER BY id_pembeli ASC");
      while ($row = mysqli_fetch_assoc($pembeli)) { 
      ?>
      <tr class="hover:bg-cream transition-all">
        <td class="px-6 py-2 font-mono"><?php echo $row['id_pembeli']; ?></td>
        <td class="px-6 py-2 font-semibold"><?php echo $row['nama_pembeli']; ?></td>
        <td class="px-6 py-2"><?php echo $row['alamat']; ?></td>
        <td class="px-6 py-2 flex space-x-2">
          <button onclick="editPembeli('<?php echo $row['id_pembeli']; ?>', '<?php echo $row['nama_pembeli']; ?>', '<?php echo $row['alamat']; ?>')" 
                  class="px-2 py-1 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all">
            <i class="fas fa-edit"></i>
          </button>
          <a href="?hapus=<?php echo $row['id_pembeli']; ?>" 
             onclick="return confirm('Yakin hapus pembeli ini?')" 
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
<dialog id="modalTambahPembeli" class="p-0 rounded-2xl shadow-2xl">
  <form method="POST" class="bg-white p-8 rounded-2xl w-[400px] border-2 border-border-light">
    <h3 class="text-2xl font-bold text-brown-dark mb-4">👤 Tambah Pembeli</h3>
    
    <?php $nextID = generateIDPembeli($conn); ?>
    <input type="text" value="<?php echo $nextID; ?>" readonly 
           class="w-full mb-3 p-3 border-2 rounded-lg bg-peach font-bold text-brown-dark">

    <input type="text" name="nama_pembeli" placeholder="Nama Lengkap" required class="w-full mb-3 p-3 border-2 rounded-lg">
    <textarea name="alamat" placeholder="Alamat Pembeli" required class="w-full mb-3 p-3 border-2 rounded-lg"></textarea>
    <div class="flex justify-between mt-4">
      <button type="submit" name="tambah" class="bg-green-500 text-white px-5 py-2 rounded-lg hover:bg-green-600">Simpan</button>
      <button type="button" onclick="document.getElementById('modalTambahPembeli').close()" class="bg-gray-400 text-white px-5 py-2 rounded-lg hover:bg-gray-500">Batal</button>
    </div>
  </form>
</dialog>

<!-- ==================== MODAL EDIT ==================== -->
<dialog id="modalEditPembeli" class="p-0 rounded-2xl shadow-2xl">
  <form method="POST" class="bg-white p-8 rounded-2xl w-[400px] border-2 border-border-light">
    <h3 class="text-2xl font-bold text-brown-dark mb-4">✏️ Edit Pembeli</h3>
    <input type="hidden" name="id_pembeli" id="edit_id">
    <input type="text" name="nama_pembeli" id="edit_nama" required class="w-full mb-3 p-3 border-2 rounded-lg">
    <textarea name="alamat" id="edit_alamat" required class="w-full mb-3 p-3 border-2 rounded-lg"></textarea>
    <div class="flex justify-between mt-4">
      <button type="submit" name="update" class="bg-blue-500 text-white px-5 py-2 rounded-lg hover:bg-blue-600">Update</button>
      <button type="button" onclick="document.getElementById('modalEditPembeli').close()" class="bg-gray-400 text-white px-5 py-2 rounded-lg hover:bg-gray-500">Batal</button>
    </div>
  </form>
</dialog>

<script>
function editPembeli(id, nama, alamat) {
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_alamat').value = alamat;
  document.getElementById('modalEditPembeli').showModal();
}
</script>
