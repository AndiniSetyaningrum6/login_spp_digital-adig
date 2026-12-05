<?php
include 'cek_admin.php';

$judul = "Data Tagihan";
$pesan = "";
$tipe  = "";
$edit  = null;   // berisi data tagihan yang sedang diedit

$notif = [
    'tambah' => "Tagihan berhasil ditambahkan.",
    'ubah'   => "Tagihan berhasil diubah.",
    'hapus'  => "Tagihan berhasil dihapus.",
];
if (isset($_GET['ok']) && isset($notif[$_GET['ok']])) {
    $pesan = $notif[$_GET['ok']];
    $tipe  = "ok";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // INSERT
    if (isset($_POST['tambah'])) {
        $nis     = $_POST['nis'];
        $periode = trim($_POST['periode']);
        $nominal = (int) $_POST['nominal'];
        $jt      = $_POST['jatuh_tempo'];

        if ($nis === "" || $periode === "" || $nominal <= 0 || !DateTime::createFromFormat('Y-m-d', $jt)) {
            $pesan = "Semua kolom wajib diisi dengan benar.";
            $tipe  = "error";
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO tagihan (nis, periode, nominal, jatuh_tempo) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssis", $nis, $periode, $nominal, $jt);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: tagihan.php?ok=tambah");
                exit;
            }
            $pesan = "Gagal menambah tagihan.";
            $tipe  = "error";
        }
    }

    // UPDATE
    if (isset($_POST['ubah'])) {
        $id      = (int) $_POST['id_tagihan'];
        $nis     = $_POST['nis'];
        $periode = trim($_POST['periode']);
        $nominal = (int) $_POST['nominal'];
        $jt      = $_POST['jatuh_tempo'];
        $status  = $_POST['status'];
        $edit    = ['id_tagihan' => $id, 'nis' => $nis, 'periode' => $periode,
                    'nominal' => $nominal, 'jatuh_tempo' => $jt, 'status' => $status];

        if ($nis === "" || $periode === "" || $nominal <= 0 || !DateTime::createFromFormat('Y-m-d', $jt)
            || !in_array($status, ['belum_lunas', 'lunas'])) {
            $pesan = "Semua kolom wajib diisi dengan benar.";
            $tipe  = "error";
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE tagihan SET nis = ?, periode = ?, nominal = ?, jatuh_tempo = ?, status = ? WHERE id_tagihan = ?");
            mysqli_stmt_bind_param($stmt, "ssissi", $nis, $periode, $nominal, $jt, $status, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: tagihan.php?ok=ubah");
                exit;
            }
            $pesan = "Gagal mengubah tagihan.";
            $tipe  = "error";
        }
    }

    // DELETE
    if (isset($_POST['hapus'])) {
        $id = (int) $_POST['id_tagihan'];
        $stmt = mysqli_prepare($koneksi, "DELETE FROM tagihan WHERE id_tagihan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: tagihan.php?ok=hapus");
            exit;
        }
        $pesan = "Gagal menghapus tagihan.";
        $tipe  = "error";
    }
}

// Mode edit: ambil data lama untuk mengisi form
if ($edit === null && isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tagihan WHERE id_tagihan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$siswa = mysqli_query($koneksi, "SELECT nis, nama_siswa FROM siswa ORDER BY nama_siswa");
$data  = mysqli_query($koneksi, "SELECT t.*, s.nama_siswa FROM tagihan t JOIN siswa s ON t.nis = s.nis ORDER BY t.jatuh_tempo DESC");
include 'header_admin.php';
?>

<?php if (mysqli_num_rows($siswa) == 0) { ?>
    <p class="error">Belum ada data siswa. Tambahkan dulu di menu <a href="siswa.php">Data Siswa</a>.</p>
<?php } else { ?>
<form method="POST" class="form-tambah">
    <strong><?php echo $edit ? "Edit Tagihan" : "Tambah Tagihan"; ?></strong><br>
    <?php if ($edit) { ?>
        <input type="hidden" name="id_tagihan" value="<?php echo $edit['id_tagihan']; ?>">
    <?php } ?>
    <select name="nis" required>
        <?php while ($s = mysqli_fetch_assoc($siswa)) { ?>
            <option value="<?php echo htmlspecialchars($s['nis']); ?>"
                <?php if ($edit && $edit['nis'] == $s['nis']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($s['nis'] . " - " . $s['nama_siswa']); ?>
            </option>
        <?php } ?>
    </select>
    <input type="text" name="periode" placeholder="Periode (mis. Januari 2027)"
           value="<?php echo $edit ? htmlspecialchars($edit['periode']) : ''; ?>" required>
    <input type="number" name="nominal" placeholder="Nominal" min="1"
           value="<?php echo $edit ? (int) $edit['nominal'] : ''; ?>" required>
    <input type="date" name="jatuh_tempo"
           value="<?php echo $edit ? htmlspecialchars($edit['jatuh_tempo']) : ''; ?>" required>
    <?php if ($edit) { ?>
        <select name="status" required>
            <option value="belum_lunas" <?php if ($edit['status'] == 'belum_lunas') echo 'selected'; ?>>Belum lunas</option>
            <option value="lunas" <?php if ($edit['status'] == 'lunas') echo 'selected'; ?>>Lunas</option>
        </select>
        <input type="submit" name="ubah" value="Simpan Perubahan">
        <a href="tagihan.php">Batal</a>
    <?php } else { ?>
        <input type="submit" name="tambah" value="Simpan">
    <?php } ?>
</form>
<?php } ?>

<table class="data">
    <tr><th>No</th><th>NIS</th><th>Nama</th><th>Periode</th><th>Nominal</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr>
    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($r['nis']); ?></td>
        <td><?php echo htmlspecialchars($r['nama_siswa']); ?></td>
        <td><?php echo htmlspecialchars($r['periode']); ?></td>
        <td>Rp <?php echo number_format($r['nominal'], 0, ',', '.'); ?></td>
        <td><?php echo $r['jatuh_tempo']; ?></td>
        <td><?php echo str_replace('_', ' ', $r['status']); ?></td>
        <td>
            <a class="btn-edit" href="tagihan.php?edit=<?php echo $r['id_tagihan']; ?>">Edit</a>
            <form method="POST" onsubmit="return confirm('Hapus tagihan ini?')">
                <input type="hidden" name="id_tagihan" value="<?php echo $r['id_tagihan']; ?>">
                <button class="btn-hapus" type="submit" name="hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php } ?>
    <?php if ($no == 1) { ?><tr><td colspan="8">Belum ada data tagihan.</td></tr><?php } ?>
</table>
</div>
</body>
</html>
