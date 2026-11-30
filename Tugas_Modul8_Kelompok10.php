
<?php
session_start();

class Queue {
    public $pembeli = [];

    function tambah($nama) {
        $this->pembeli[] = $nama;
    }

    function layani() {
        if (count($this->pembeli) > 0) {
            return array_shift($this->pembeli);
        }
        return "";
    }

    function jumlah() {
        return count($this->pembeli);
    }
}

if (!isset($_SESSION['pembeli'])) {
    $_SESSION['pembeli'] = [];
}
$antrian = new Queue();
$antrian->pembeli = $_SESSION['pembeli'];
$pesan = "";

if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    if ($nama == "") {
        $pesan = "Nama pembeli harus diisi!";
    } else {
        $antrian->tambah($nama);
        $pesan = "Pembeli berhasil ditambahkan!";
    }
}

if (isset($_POST['layani'])) {
    $nama = $antrian->layani();
    if ($nama != "") {
        $pesan = "$nama berhasil dilayani!";
    } else {
        $pesan = "Antrean masih kosong!";
    }
}
$_SESSION['pembeli'] = $antrian->pembeli;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sweet Cake</title>
    <style>
        body {
            font-family: Arial, sans-serif; background: #f8f0e8;
            color: #604735; margin: 0; }
        header {
            background: #a47758; color: white;
            text-align: center; padding: 22px; }
        header h1 {
            margin: 5px; font-size: 30px; }
        .container {
            width: 620px; max-width: 90%; margin: 30px auto; }
        .card {
            background: white; padding: 22px; border-radius: 12px;
            margin-bottom: 20px; box-shadow: 0 3px 10px #ddd; }
        h2 {
            color: #8b6246; margin-top: 0; }
        input {
            width: 95%; padding: 12px; margin: 12px 0;
            border: 1px solid #ddd; border-radius: 7px; }
        button {
            padding: 11px 16px; border: none; border-radius: 7px;
            cursor: pointer; margin: 5px 5px 5px 0; }
        .tambah {
            background: #a47758; color: white; }
        .layani {
            background: #ead8c7; color: #604735; }
        button:hover {
            opacity: 0.8; }
        .info, .pesan {
            background: #f5e8dc; padding: 12px; border-radius: 7px; margin: 15px 0; }
        .item {
            padding: 13px; border-bottom: 1px solid #eee;
            display: flex; justify-content: space-between; }
        .nomor {
            color: #a47758; font-weight: bold; }
        .status {
            color: #a47758; font-size: 13px; }
        .kosong {
            text-align: center; color: #999; padding: 15px; }
        footer {
            text-align: center; padding: 20px;
            color: #927761; font-size: 13px; }
    </style> 
</head>
<body>
<header>
    <h1>Sweet Cake</h1>
    <p>Queue Management System</p>
</header>
<div class="container">
    <div class="card">
        <h2>Antrean Pembelian Cake</h2>
        <p>Silakan masukkan nama pembeli.</p>
        <div class="info">
            Jumlah antrean: <b><?= $antrian->jumlah(); ?> orang</b>
        </div>
        <?php if ($pesan != "") { ?>
            <p class="pesan"><?= htmlspecialchars($pesan); ?></p>
        <?php } ?>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama pembeli">
            <button class="tambah" name="tambah">+ Tambah Pembeli</button>
            <button class="layani" name="layani">Layani Pembeli</button>
        </form>
    </div>
    <div class="card">
        <h2>Daftar Antrean</h2>
        <p>Daftar pembeli yang sedang menunggu.</p>
        <?php
        if ($antrian->jumlah() == 0) {
            echo "<div class='kosong'>Belum ada pembeli dalam antrean.</div>";
        } else {
            $nomor = 1;
            foreach ($antrian->pembeli as $nama) {
        ?>
            <div class="item">
                <span><b class="nomor"><?= $nomor; ?>.</b>
                    <?= htmlspecialchars($nama); ?></span>
                <span class="status">
                    <?= ($nomor == 1) ? "Berikutnya" : "Menunggu"; ?>
                </span>
            </div>
        <?php
                $nomor++;
            }
        }
        ?>
    </div>
</div>
<footer> Tugas Modul 8 ProgDas | Kelompok 10 Shift 02</footer>
</body>
</html>

