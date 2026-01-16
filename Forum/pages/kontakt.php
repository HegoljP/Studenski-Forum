<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/../db.php';

$ime = $prezime = $email = "";
$drzava_id = "";
$poruka_txt = "";
$msg = "";

// Ako je korisnik prijavljen → povuci podatke
$user_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("
        SELECT ime, prezime, email, drzava_id
        FROM korisnici
        WHERE id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if ($u) {
        $ime = $u['ime'];
        $prezime = $u['prezime'];
        $email = $u['email'];
        $drzava_id = $u['drzava_id'];
    }
    $stmt->close();
}

// SLANJE FORME
if (isset($_POST['submit'])) {

    $ime = trim($_POST['ime']);
    $prezime = trim($_POST['prezime']);
    $email = trim($_POST['email']);
    $drzava_id = $_POST['drzava'] ?: null;
    $poruka_txt = trim($_POST['poruka']);

    $stmt = $conn->prepare("
        INSERT INTO kontakt_poruke
        (user_id, ime, prezime, email, drzava_id, poruka)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "isssis",
        $user_id,
        $ime,
        $prezime,
        $email,
        $drzava_id,
        $poruka_txt
    );

    if ($stmt->execute()) {
        $msg = "<p style='color:green'>Poruka je uspješno poslana.</p>";
        $poruka_txt = "";
    } else {
        $msg = "<p style='color:red'>Greška pri slanju poruke.</p>";
    }

    $stmt->close();
}
?>

<h1>Kontakt</h1>
<?= $msg ?>

<p>
    <a href="https://www.google.com/maps/place/Zagreb" target="_blank">
        Pogledajte našu lokaciju na Google karti
    </a>
</p>

<form method="post">

    <label>Ime *</label>
    <input type="text" name="ime" value="<?= htmlspecialchars($ime) ?>" required>

    <label>Prezime *</label>
    <input type="text" name="prezime" value="<?= htmlspecialchars($prezime) ?>" required>

    <label>E-mail *</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

    <label>Država</label>
    <select name="drzava">
        <option value="">-- Odaberite državu --</option>
        <?php
        $res = $conn->query("SELECT id, naziv FROM drzave ORDER BY naziv");
        while ($row = $res->fetch_assoc()) {
            $sel = ($row['id'] == $drzava_id) ? "selected" : "";
            echo "<option value='{$row['id']}' $sel>{$row['naziv']}</option>";
        }
        ?>
    </select>

    <label>Poruka *</label>
    <textarea name="poruka" rows="5" required><?= htmlspecialchars($poruka_txt) ?></textarea>

    <input type="submit" name="submit" value="Pošalji">
</form>
