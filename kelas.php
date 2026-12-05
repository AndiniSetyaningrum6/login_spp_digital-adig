<?php
include 'cek_admin.php';

$judul = "Data Kelas";
$pesan = "";
$tipe  = "";
$edit  = null;   // berisi data kelas yang sedang diedit

$notif = [
    'tambah' => "Data kelas berhasil ditambahkan.",
    'ubah'   => "Data kelas berhasil diubah.",
    'hapus'  => "Data kelas berhasil dihapus.",
];
if (isset($_GET['ok']) && isset($notif[$_GET['ok']])) {
    $pesan = $notif[$_GET['ok']];
    $tipe  = "ok";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // INSERT
    if (isset($_POST['tambah'])) {
        $nama  = trim($_POST['nama_kelas']);
        $tahun = trim($_POST['tahun_ajaran']);

        if ($nama === "" || $tahun === "") {
            $pesan = "Nama kelas dan tahun ajaran wajib diisi.";
            $tipe  = "error";
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO kelas (nama_kelas, tahun_ajaran) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $nama, $tahun);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: kelas.php?ok=tambah");
                exit;
            }
            $pesan = "Gagal menambah data kelas.";
            $tipe  = "error";
        }
    }

    // UPDATE
    if (isset($_POST['ubah'])) {
        $id    = (int) $_POST['id_kelas'];
        $nama  = trim($_POST['nama_kelas']);
        $tahun = trim($_POST['tahun_ajaran']);

        if ($nama === "" || $tahun === "") {
            $pesan = "Nama kelas dan tahun ajaran wajib diisi.";
            $tipe  = "error";
            $edit  = ['id_kelas' => $id, 'nama_kelas' => $nama, 'tahun_ajaran' => $tahun];
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE kelas SET nama_kelas = ?, tahun_ajaran = ? WHERE id_kelas = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $tahun, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: kelas.php?ok=ubah");
                exit;
            }
            $pesan = "Gagal mengubah data kelas.";
            $tipe  = "error";
            $edit  = ['id_kelas' => $id, 'nama_kelas' => $nama, 'tahun_ajaran' => $tahun];
        }
    }

    // DELETE
    if (isset($_POST['hapus'])) {
        $id = (int) $_POST['id_kelas'];
        $stmt = mysqli_prepare($koneksi, "DELETE FROM kelas WHERE id_kelas = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: kelas.php?ok=hapus");
            exit;
        }
        $pesan = (mysqli_errno($koneksi) == 1451)
            ? "Kelas tidak bisa dihapus karena masih memiliki siswa."
            : "Gagal menghapus data kelas.";
        $tipe = "error";
    }
}

// Mode edit: ambil data lama untuk mengisi form
if ($edit === null && isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM kelas WHERE id_kelas = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$data = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas");
include 'header_admin.php';
?>

<form method="POST" class="form-tambah">
    <strong><?php echo $edit ? "Edit Kelas" : "Tambah Kelas"; ?></strong><br>
    <?php if ($edit) { ?>
        <input type="hidden" name="id_kelas" value="<?php echo $edit['id_kelas']; ?>">
    <?php } ?>
    <input type="text" name="nama_kelas" placeholder="Nama kelas (mis. X-1)"
           value="<?php echo $edit ? htmlspecialchars($edit['nama_kelas']) : ''; ?>" required>
    <input type="text" name="tahun_ajaran" placeholder="Tahun ajaran (2026/2027)"
           value="<?php echo $edit ? htmlspecialchars($edit['tahun_ajaran']) : ''; ?>" required>
    <?php if ($edit) { ?>
        <input type="submit" name="ubah" value="Simpan Perubahan">
        <a href="kelas.php">Batal</a>
    <?php } else { ?>
        <input type="submit" name="tambah" value="Simpan">
    <?php } ?>
</form>

<table class="data">
    <tr><th>No</th><th>Nama Kelas</th><th>Tahun Ajaran</th><th>Aksi</th></tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($r['nama_kelas']); ?></td>
        <td><?php echo htmlspecialchars($r['tahun_ajaran']); ?></td>
        <td>
            <a class="btn-edit" href="kelas.php?edit=<?php echo $r['id_kelas']; ?>">Edit</a>
            <form method="POST" onsubmit="return confirm('Hapus kelas ini?')">
                <input type="hidden" name="id_kelas" value="<?php echo $r['id_kelas']; ?>">
                <button class="btn-hapus" type="submit" name="hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php } ?>
    <?php if ($no == 1) { ?><tr><td colspan="4">Belum ada data kelas.</td></tr><?php } ?>
</table>
</div>
</body>
</html>
