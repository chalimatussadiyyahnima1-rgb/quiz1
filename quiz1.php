<?php

class Database {
    public static function koneksi() {
        return new PDO(
            "mysql:host=localhost;dbname=uang_kas",
            "root",
            ""
        );
    }
}

class Orang {
    protected $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }
}

class Anggota extends Orang {
    private $db;

    public function __construct($nama, $db) {
        parent::__construct($nama);
        $this->db = $db;
    }

    public function tambah() {
        $sql = $this->db->prepare(
            "INSERT INTO anggota (nama) VALUES (?)"
        );
        $sql->execute([$this->nama]);
    }

    public static function tampil($db) {
        return $db->query("SELECT * FROM anggota")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function ubah($db, $id, $nama) {
        $sql = $db->prepare(
            "UPDATE anggota SET nama=? WHERE id=?"
        );
        $sql->execute([$nama, $id]);
    }

    public static function hapus($db, $id) {
        $db->beginTransaction();

        $sql = $db->prepare(
            "DELETE FROM pembayaran WHERE anggota_id=?"
        );
        $sql->execute([$id]);

        $sql = $db->prepare(
            "DELETE FROM anggota WHERE id=?"
        );
        $sql->execute([$id]);

        $db->commit();
    }
}

class Pengurus extends Orang {
    public function status() {
        return "Pengurus Kas";
    }
}

class Pembayaran {
    private $jumlah;

    public function __construct($jumlah) {
        $this->jumlah = $jumlah;
    }

    public function tambah($db, $anggota_id) {
        $sql = $db->prepare(
            "INSERT INTO pembayaran (anggota_id, jumlah, tanggal)
             VALUES (?, ?, CURDATE())"
        );
        $sql->execute([$anggota_id, $this->jumlah]);
    }

    public static function tampil($db) {
        $sql = "SELECT pembayaran.*, anggota.nama
                FROM pembayaran
                JOIN anggota ON pembayaran.anggota_id = anggota.id
                ORDER BY pembayaran.id DESC";

        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function ubah($db, $id, $jumlah) {
        $sql = $db->prepare(
            "UPDATE pembayaran SET jumlah=? WHERE id=?"
        );
        $sql->execute([$jumlah, $id]);
    }

    public static function hapus($db, $id) {
        $sql = $db->prepare(
            "DELETE FROM pembayaran WHERE id=?"
        );
        $sql->execute([$id]);
    }
}

class Kas {
    public static function total($db) {
        return $db->query(
            "SELECT SUM(jumlah) FROM pembayaran"
        )->fetchColumn() ?? 0;
    }
}

// Menghubungkan database
$db = Database::koneksi();

// Menjalankan CRUD
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aksi = $_POST["aksi"];

    if ($aksi == "tambah_anggota") {
        $anggota = new Anggota($_POST["nama"], $db);
        $anggota->tambah();
    }

    if ($aksi == "ubah_anggota") {
        Anggota::ubah($db, $_POST["id"], $_POST["nama"]);
    }

    if ($aksi == "hapus_anggota") {
        Anggota::hapus($db, $_POST["id"]);
    }

    if ($aksi == "tambah_pembayaran") {
        $bayar = new Pembayaran($_POST["jumlah"]);
        $bayar->tambah($db, $_POST["anggota_id"]);
    }

    if ($aksi == "ubah_pembayaran") {
        Pembayaran::ubah($db, $_POST["id"], $_POST["jumlah"]);
    }

    if ($aksi == "hapus_pembayaran") {
        Pembayaran::hapus($db, $_POST["id"]);
    }

    header("Location: quiz1.php");
    exit;
}

$anggota = Anggota::tampil($db);
$pembayaran = Pembayaran::tampil($db);
?>

<h2>Sistem Pengelolaan Uang Kas Anak Rumahan</h2>

<h3>Tambah Anggota</h3>
<form method="POST">
    <input type="hidden" name="aksi" value="tambah_anggota">
    Nama anggota:
    <input type="text" name="nama" required>
    <button type="submit">Simpan</button>
</form>

<h3>Data Anggota</h3>

<?php foreach ($anggota as $a) { ?>
    <p>
        ID: <?= $a["id"] ?> |
        Nama: <?= htmlspecialchars($a["nama"]) ?>

        <form method="POST">
            <input type="hidden" name="aksi" value="ubah_anggota">
            <input type="hidden" name="id" value="<?= $a["id"] ?>">
            <input type="text" name="nama"
                   value="<?= htmlspecialchars($a["nama"]) ?>" required>
            <button type="submit">Ubah</button>
        </form>

        <form method="POST">
            <input type="hidden" name="aksi" value="hapus_anggota">
            <input type="hidden" name="id" value="<?= $a["id"] ?>">
            <button type="submit">Hapus</button>
        </form>
    </p>
<?php } ?>

<hr>

<h3>Tambah Pembayaran Kas</h3>
<form method="POST">
    <input type="hidden" name="aksi" value="tambah_pembayaran">

    Anggota:
    <select name="anggota_id" required>
        <?php foreach ($anggota as $a) { ?>
            <option value="<?= $a["id"] ?>">
                <?= htmlspecialchars($a["nama"]) ?>
            </option>
        <?php } ?>
    </select>

    Jumlah:
    <input type="number" name="jumlah" min="1" required>

    <button type="submit">Simpan Pembayaran</button>
</form>

<h3>Riwayat Pembayaran</h3>

<?php foreach ($pembayaran as $p) { ?>
    <p>
        Anggota: <?= htmlspecialchars($p["nama"]) ?> |
        Jumlah: Rp<?= number_format($p["jumlah"], 0, ",", ".") ?> |
        Tanggal: <?= $p["tanggal"] ?>

        <form method="POST">
            <input type="hidden" name="aksi" value="ubah_pembayaran">
            <input type="hidden" name="id" value="<?= $p["id"] ?>">
            <input type="number" name="jumlah"
                   value="<?= $p["jumlah"] ?>" min="1" required>
            <button type="submit">Ubah</button>
        </form>

        <form method="POST">
            <input type="hidden" name="aksi" value="hapus_pembayaran">
            <input type="hidden" name="id" value="<?= $p["id"] ?>">
            <button type="submit">Hapus</button>
        </form>
    </p>
<?php } ?>

<h3>Total Uang Kas</h3>
<p>Rp<?= number_format(Kas::total($db), 0, ",", ".") ?></p>
