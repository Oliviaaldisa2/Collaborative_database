<?php
session_start();
require __DIR__ . '/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'simpan_barang') {
        $id = (int) ($_POST['id'] ?? 0);
        $kode = trim($_POST['kode_barang'] ?? '');
        $nama = trim($_POST['nama_barang'] ?? '');
        $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
        $satuan = trim($_POST['satuan'] ?? '');
        $stok = (int) ($_POST['stok_saat_ini'] ?? 0);
        $minimum = (int) ($_POST['stok_minimum'] ?? 0);

        if ($kode === '' || $nama === '' || $kategoriId < 1 || $satuan === '' || $stok < 0 || $minimum < 0) {
            $error = 'Data barang belum lengkap atau tidak valid.';
        } elseif ($id > 0) {
            $stmt = mysqli_prepare($conn, 'UPDATE barang SET kode_barang=?, nama_barang=?, kategori_id=?, satuan=?, stok_saat_ini=?, stok_minimum=? WHERE id=?');
            mysqli_stmt_bind_param($stmt, 'ssisisi', $kode, $nama, $kategoriId, $satuan, $stok, $minimum, $id);
            $message = mysqli_stmt_execute($stmt) ? 'Data barang berhasil diperbarui.' : 'Gagal memperbarui barang. Kode barang mungkin sudah digunakan.';
            if (!str_starts_with($message, 'Gagal')) $error = '';
        } else {
            $stmt = mysqli_prepare($conn, 'INSERT INTO barang (kode_barang,nama_barang,kategori_id,satuan,stok_saat_ini,stok_minimum) VALUES (?,?,?,?,?,?)');
            mysqli_stmt_bind_param($stmt, 'ssisis', $kode, $nama, $kategoriId, $satuan, $stok, $minimum);
            $ok = mysqli_stmt_execute($stmt);
            if ($ok) $message = 'Barang baru berhasil ditambahkan.';
            else $error = 'Gagal menambahkan barang. Kode barang mungkin sudah digunakan.';
        }
    }

    if ($action === 'transaksi') {
        $barangId = (int) ($_POST['barang_id'] ?? 0);
        $jenis = $_POST['jenis_transaksi'] ?? '';
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $catatan = trim($_POST['catatan'] ?? '');

        $stmt = mysqli_prepare($conn, 'SELECT stok_saat_ini FROM barang WHERE id=?');
        mysqli_stmt_bind_param($stmt, 'i', $barangId);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$row || $jumlah < 1 || !in_array($jenis, ['penerimaan','pengeluaran','penyesuaian'], true)) {
            $error = 'Transaksi tidak valid.';
        } else {
            $stokLama = (int) $row['stok_saat_ini'];
            $stokBaru = $jenis === 'penerimaan' ? $stokLama + $jumlah : ($jenis === 'pengeluaran' ? $stokLama - $jumlah : $jumlah);
            if ($stokBaru < 0) {
                $error = 'Stok tidak boleh menjadi negatif.';
            } else {
                mysqli_begin_transaction($conn);
                $stmt = mysqli_prepare($conn, 'UPDATE barang SET stok_saat_ini=? WHERE id=?');
                mysqli_stmt_bind_param($stmt, 'ii', $stokBaru, $barangId);
                $ok1 = mysqli_stmt_execute($stmt);
                $stmt = mysqli_prepare($conn, 'INSERT INTO transaksi_stok (barang_id,user_id,jenis_transaksi,jumlah,catatan) VALUES (?,?,?,?,?)');
                $userId = (int) $_SESSION['user_id'];
                mysqli_stmt_bind_param($stmt, 'iisis', $barangId, $userId, $jenis, $jumlah, $catatan);
                $ok2 = mysqli_stmt_execute($stmt);
                if ($ok1 && $ok2) {
                    mysqli_commit($conn);
                    $message = 'Transaksi stok berhasil disimpan.';
                } else {
                    mysqli_rollback($conn);
                    $error = 'Transaksi stok gagal disimpan.';
                }
            }
        }
    }

    if ($action === 'hapus_barang') {
        if ($_SESSION['role'] !== 'admin') {
            $error = 'Hanya administrator yang dapat menghapus barang.';
        } else {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = mysqli_prepare($conn, 'DELETE FROM barang WHERE id=?');
            mysqli_stmt_bind_param($stmt, 'i', $id);
            $message = mysqli_stmt_execute($stmt) ? 'Barang berhasil dihapus.' : 'Barang tidak dapat dihapus karena memiliki riwayat transaksi.';
        }
    }
}

$search = trim($_GET['q'] ?? '');
$sql = 'SELECT b.*, k.nama_kategori FROM barang b JOIN kategori k ON k.id=b.kategori_id';
$params = [];
$types = '';
if ($search !== '') {
    $sql .= ' WHERE b.kode_barang LIKE ? OR b.nama_barang LIKE ? OR k.nama_kategori LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like];
    $types = 'sss';
}
$sql .= ' ORDER BY b.id ASC';
$stmt = mysqli_prepare($conn, $sql);
if ($params) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$barang = mysqli_stmt_get_result($stmt);

$kategori = mysqli_query($conn, 'SELECT id,nama_kategori FROM kategori ORDER BY nama_kategori');
$jumlahBarang = (int) mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM barang'))[0];
$stokMenipis = (int) mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM barang WHERE stok_saat_ini <= stok_minimum'))[0];
$stokTotal = (int) mysqli_fetch_row(mysqli_query($conn, 'SELECT COALESCE(SUM(stok_saat_ini),0) FROM barang'))[0];
$riwayat = mysqli_query($conn, 'SELECT t.*, b.nama_barang, u.nama_lengkap FROM transaksi_stok t JOIN barang b ON b.id=t.barang_id JOIN users u ON u.id=t.user_id ORDER BY t.tanggal_transaksi DESC LIMIT 8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory - Kelompok 3</title>
    <style>
        :root { --blue:#1d4ed8; --navy:#0f172a; --line:#e2e8f0; --muted:#64748b; --green:#15803d; --red:#b91c1c; --amber:#b45309; }
        * { box-sizing:border-box; }
        body { margin:0; background:#f1f5f9; color:#172033; font-family:Inter,"Segoe UI",Arial,sans-serif; }
        .layout { display:grid; grid-template-columns:230px 1fr; min-height:100vh; }
        aside { background:var(--navy); color:white; padding:24px 18px; }
        .brand { font-size:18px; font-weight:800; margin-bottom:30px; }
        nav a { display:block; color:#cbd5e1; text-decoration:none; padding:11px 12px; border-radius:8px; margin-bottom:5px; }
        nav a.active,nav a:hover { background:#1e293b; color:white; }
        main { padding:28px; min-width:0; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .topbar h1 { margin:0; font-size:24px; }
        .user { color:var(--muted); font-size:13px; }
        .cards { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:20px; }
        .card { background:white; border:1px solid var(--line); border-radius:12px; padding:18px; }
        .card small { color:var(--muted); }
        .card strong { display:block; font-size:28px; margin-top:7px; }
        .panel { background:white; border:1px solid var(--line); border-radius:12px; padding:18px; margin-bottom:20px; }
        .panel-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px; }
        .search { display:flex; gap:8px; }
        input,select { border:1px solid #cbd5e1; border-radius:8px; padding:9px 10px; font:inherit; }
        .btn { border:0; border-radius:8px; padding:9px 12px; background:var(--blue); color:white; text-decoration:none; font-weight:700; cursor:pointer; }
        .btn.secondary { background:#475569; }
        .btn.danger { background:var(--red); }
        .btn.small { padding:6px 8px; font-size:12px; }
        table { width:100%; border-collapse:collapse; font-size:13px; }
        th,td { border-bottom:1px solid var(--line); padding:10px 8px; text-align:left; vertical-align:middle; }
        th { color:#475569; background:#f8fafc; }
        .badge { display:inline-block; border-radius:999px; padding:4px 8px; background:#dbeafe; color:#1e40af; }
        .alert { padding:11px 13px; border-radius:8px; margin-bottom:16px; }
        .alert.ok { background:#dcfce7; color:#166534; } .alert.bad { background:#fee2e2; color:#991b1b; }
        dialog { border:0; border-radius:14px; padding:0; width:min(620px,calc(100% - 28px)); box-shadow:0 20px 60px rgba(15,23,42,.25); }
        dialog::backdrop { background:rgba(15,23,42,.55); }
        .modal { padding:20px; } .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .form-grid label { display:block; font-size:12px; font-weight:700; margin-bottom:5px; } .field { margin-bottom:10px; }
        .modal-actions { display:flex; justify-content:flex-end; gap:8px; margin-top:12px; }
        .wrap { overflow:auto; }
        @media (max-width:900px) { .layout { grid-template-columns:1fr; } aside { display:flex; align-items:center; justify-content:space-between; } nav { display:flex; } .brand { margin:0; } main { padding:18px; } .cards { grid-template-columns:1fr; } }
        @media (max-width:600px) { .topbar,.panel-head { align-items:flex-start; flex-direction:column; } .form-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<div class="layout">
    <aside>
        <div class="brand">⌂ Inventory K3</div>
        <nav><a class="active" href="index.php">Dashboard</a><a href="berita_acara.html">Berita Acara</a></nav>
    </aside>
    <main>
        <div class="topbar">
            <div><h1>Dashboard Inventori</h1><div class="user">Halo, <?= e($_SESSION['nama']) ?> · <?= e($_SESSION['role']) ?></div></div>
            <a class="btn secondary" href="logout.php">Keluar</a>
        </div>
        <?php if ($message): ?><div class="alert ok"><?= e($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert bad"><?= e($error) ?></div><?php endif; ?>

        <section class="cards">
            <div class="card"><small>Jenis Barang</small><strong><?= $jumlahBarang ?></strong></div>
            <div class="card"><small>Total Stok</small><strong><?= $stokTotal ?></strong></div>
            <div class="card"><small>Perlu Diperiksa</small><strong><?= $stokMenipis ?></strong></div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Daftar Barang</h2>
                <form class="search" method="get"><input name="q" value="<?= e($search) ?>" placeholder="Cari barang..."><button class="btn secondary" type="submit">Cari</button></form>
                <div><button class="btn" onclick="openBarang()">+ Barang</button> <button class="btn secondary" onclick="openTransaksi()">+ Transaksi</button></div>
            </div>
            <div class="wrap"><table>
                <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th>Stok</th><th>Minimum</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($barang)): ?>
                    <tr>
                        <td><span class="badge"><?= e($row['kode_barang']) ?></span></td><td><?= e($row['nama_barang']) ?></td><td><?= e($row['nama_kategori']) ?></td><td><?= e($row['satuan']) ?></td>
                        <td><b><?= (int)$row['stok_saat_ini'] ?></b></td><td><?= (int)$row['stok_minimum'] ?></td>
                        <td>
                            <button class="btn small" onclick='editBarang(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                            <?php if ($_SESSION['role'] === 'admin'): ?><form method="post" style="display:inline" onsubmit="return confirm('Hapus barang ini?')"><input type="hidden" name="action" value="hapus_barang"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn small danger">Hapus</button></form><?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table></div>
        </section>

        <section class="panel"><div class="panel-head"><h2>Transaksi Terakhir</h2></div><div class="wrap"><table><thead><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Petugas</th><th>Catatan</th></tr></thead><tbody>
        <?php while ($row = mysqli_fetch_assoc($riwayat)): ?><tr><td><?= e(date('d/m/Y H:i', strtotime($row['tanggal_transaksi']))) ?></td><td><?= e($row['nama_barang']) ?></td><td><?= e($row['jenis_transaksi']) ?></td><td><?= (int)$row['jumlah'] ?></td><td><?= e($row['nama_lengkap']) ?></td><td><?= e($row['catatan'] ?: '-') ?></td></tr><?php endwhile; ?>
        </tbody></table></div></section>
    </main>
</div>

<dialog id="barangDialog"><form method="post" class="modal"><input type="hidden" name="action" value="simpan_barang"><input type="hidden" name="id" id="barangId"><h2 id="barangTitle">Tambah Barang</h2><div class="form-grid">
    <div class="field"><label>Kode Barang</label><input name="kode_barang" id="kodeBarang" required></div><div class="field"><label>Nama Barang</label><input name="nama_barang" id="namaBarang" required></div>
    <div class="field"><label>Kategori</label><select name="kategori_id" id="kategoriId" required><?php mysqli_data_seek($kategori,0); while($k=mysqli_fetch_assoc($kategori)): ?><option value="<?= (int)$k['id'] ?>"><?= e($k['nama_kategori']) ?></option><?php endwhile; ?></select></div><div class="field"><label>Satuan</label><input name="satuan" id="satuanBarang" required></div>
    <div class="field"><label>Stok Saat Ini</label><input name="stok_saat_ini" id="stokBarang" type="number" min="0" value="0" required></div><div class="field"><label>Stok Minimum</label><input name="stok_minimum" id="minimumBarang" type="number" min="0" value="0" required></div>
</div><div class="modal-actions"><button type="button" class="btn secondary" onclick="barangDialog.close()">Batal</button><button class="btn">Simpan</button></div></form></dialog>

<dialog id="transaksiDialog"><form method="post" class="modal"><input type="hidden" name="action" value="transaksi"><h2>Catat Transaksi Stok</h2><div class="form-grid">
    <div class="field"><label>Barang</label><select name="barang_id" required><?php mysqli_query($conn,'SELECT 1'); $list=mysqli_query($conn,'SELECT id,kode_barang,nama_barang FROM barang ORDER BY nama_barang'); while($b=mysqli_fetch_assoc($list)): ?><option value="<?= (int)$b['id'] ?>"><?= e($b['kode_barang'].' - '.$b['nama_barang']) ?></option><?php endwhile; ?></select></div>
    <div class="field"><label>Jenis</label><select name="jenis_transaksi"><option value="penerimaan">Penerimaan (+)</option><option value="pengeluaran">Pengeluaran (-)</option><option value="penyesuaian">Penyesuaian (=)</option></select></div>
    <div class="field"><label>Jumlah</label><input name="jumlah" type="number" min="1" required></div><div class="field"><label>Catatan</label><input name="catatan" placeholder="Opsional"></div>
</div><div class="modal-actions"><button type="button" class="btn secondary" onclick="transaksiDialog.close()">Batal</button><button class="btn">Simpan Transaksi</button></div></form></dialog>
<script>
function openBarang(){ document.getElementById('barangTitle').textContent='Tambah Barang'; document.getElementById('barangId').value=''; document.querySelector('#barangDialog form').reset(); barangDialog.showModal(); }
function editBarang(row){ document.getElementById('barangTitle').textContent='Edit Barang'; document.getElementById('barangId').value=row.id; document.getElementById('kodeBarang').value=row.kode_barang; document.getElementById('namaBarang').value=row.nama_barang; document.getElementById('kategoriId').value=row.kategori_id; document.getElementById('satuanBarang').value=row.satuan; document.getElementById('stokBarang').value=row.stok_saat_ini; document.getElementById('minimumBarang').value=row.stok_minimum; barangDialog.showModal(); }
function openTransaksi(){ transaksiDialog.showModal(); }
</script>
</body></html>