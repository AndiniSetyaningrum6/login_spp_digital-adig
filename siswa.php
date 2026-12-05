<?php
include 'cek_admin.php';

$judul = "Data Siswa";
$pesan = "";
$tipe  = "";
$edit  = null;   // berisi data siswa yang sedang diedit

$notif = [
    'tambah' => "Data siswa berhasil ditambahkan.",
    'ubah'   => "Data siswa berhasil diubah.",
    'hapus'  => "Data siswa berhasil dihapus.",
];
if (isset($_GET['ok']) && isset($notif[$_GET['ok']])) {
    $pesan = $notif[$_GET['ok']];
    $tipe  = "ok";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // INSERT
    if (isset($_POST['tambah'])) {
        $nis      = trim($_POST['nis']);
        $nama     = trim($_POST['nama_siswa']);
        $jk       = $_POST['jenis_kelamin'];
        $id_kelas = (int) $_POST['id_kelas'];

        if ($nis === "" || $nama === "" || !in_array($jk, ['L', 'P']) || $id_kelas <= 0) {
            $pesan = "Semua kolom wajib diisi.";
            $tipe  = "error";
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, id_kelas) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssi", $nis, $nama, $jk, $id_kelas);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: siswa.php?ok=tambah");
                exit;
            }
            $pesan = (mysqli_errno($koneksi) == 1062) ? "NIS sudah terdaftar." : "Gagal menambah data siswa.";
            $tipe  = "error";
        }
    }

    // UPDATE (NIS tidak diubah karena menjadi kunci data)
    if (isset($_POST['ubah'])) {
        $nis      = $_POST['nis'];
        $nama     = trim($_POST['nama_siswa']);
        $jk       = $_POST['jenis_kelamin'];
        $id_kelas = (int) $_POST['id_kelas'];
        $edit     = ['nis' => $nis, 'nama_siswa' => $nama, 'jenis_kelamin' => $jk, 'id_kelas' => $id_kelas];

        if ($nama === "" || !in_array($jk, ['L', 'P']) || $id_kelas <= 0) {
            $pesan = "Semua kolom wajib diisi.";
            $tipe  = "error";
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE siswa SET nama_siswa = ?, jenis_kelamin = ?, id_kelas = ? WHERE nis = ?");
            mysqli_stmt_bind_param($stmt, "ssis", $nama, $jk, $id_kelas, $nis);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: siswa.php?ok=ubah");
                exit;
            }
            $pesan = "Gagal mengubah data siswa.";
            $tipe  = "error";
        }
    }

    // DELETE (tagihan milik siswa ikut terhapus)
    if (isset($_POST['hapus'])) {
        $nis = $_POST['nis'];
        $stmt = mysqli_prepare($koneksi, "DELETE FROM siswa WHERE nis = ?");
        mysqli_stmt_bind_param($stmt, "s", $nis);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: siswa.php?ok=hapus");
            exit;
        }
        $pesan = "Gagal menghapus data siswa.";
        $tipe  = "error";
    }
}

// Mode edit: ambil data lama untuk mengisi form
if ($edit === null && isset($_GET['edit'])) {
    $nis = $_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM siswa WHERE nis = ?");
    mysqli_stmt_bind_param($stmt, "s", $nis);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas");
$data  = mysqli_query($koneksi, "SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas ORDER BY s.nis");
include 'header_admin.php';
?>

<?php if (mysqli_num_rows($kelas) == 0) { ?>
    <p class="error">Belum ada data kelas. Tambahkan dulu di menu <a href="kelas.php">Data Kelas</a>.</p>
<?php } else { ?>
<form method="POST" class="form-tambah">
    <strong><?php echo $edit ? "Edit Siswa" : "Tambah Siswa"; ?></strong><br>
    <input type="text" name="nis" placeholder="NIS"
           value="<?php echo $edit ? htmlspecialchars($edit['nis']) : ''; ?>"
           <?php echo $edit ? 'readonly title="NIS tidak dapat diubah"' : 'required'; ?>>
    <input type="text" name="nama_siswa" placeholder="Nama siswa"
           value="<?php echo $edit ? htmlspecialchars($edit['nama_siswa']) : ''; ?>" required>
    <select name="jenis_kelamin" required>
        <option value="L" <?php if ($edit && $edit['jenis_kelamin'] == 'L') echo 'selected'; ?>>Laki-laki</option>
        <option value="P" <?php if ($edit && $edit['jenis_kelamin'] == 'P') echo 'selected'; ?>>Perempuan</option>
    </select>
    <select name="id_kelas" required>
        <?php while ($k = mysqli_fetch_assoc($kelas)) { ?>
            <option value="<?php echo $k['id_kelas']; ?>"
                <?php if ($edit && $edit['id_kelas'] == $k['id_kelas']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($k['nama_kelas']); ?>
            </option>
        <?php } ?>
    </select>
    <?php if ($edit) { ?>
        <input type="submit" name="ubah" value="Simpan Perubahan">
        <a href="siswa.php">Batal</a>
    <?php } else { ?>
        <input type="submit" name="tambah" value="Simpan">
    <?php } ?>
</form>
<?php } ?>

<table class="data">
    <tr><th>No</th><th>NIS</th><th>Nama Siswa</th><th>JK</th><th>Kelas</th><th>Aksi</th></tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($r['nis']); ?></td>
        <td><?php echo htmlspecialchars($r['nama_siswa']); ?></td>
        <td><?php echo $r['jenis_kelamin']; ?></td>
        <td><?php echo htmlspecialchars($r['nama_kelas']); ?></td>
        <td>
            <a class="btn-edit" href="siswa.php?edit=<?php echo urlencode($r['nis']); ?>">Edit</a>
            <form method="POST" onsubmit="return confirm('Hapus siswa ini beserta tagihannya?')">
                <input type="hidden" name="nis" value="<?php echo htmlspecialchars($r['nis']); ?>">
                <button class="btn-hapus" type="submit" name="hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php } ?>
    <?php if ($no == 1) { ?><tr><td colspan="6">Belum ada data siswa.</td></tr><?php } ?>
</table>
</div>
</body>
</html>
