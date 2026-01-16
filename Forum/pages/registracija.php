<?php
include_once __DIR__ . '/../db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$poruka = "";

if (isset($_POST['submit'])) {

    $ime = trim($_POST['ime']);
    $prezime = trim($_POST['prezime']);
    $email = trim($_POST['email']);
    $drzava_id = (int)$_POST['drzava'];
    $grad = trim($_POST['grad']);
    $ulica = trim($_POST['ulica']);
    $datum = $_POST['datum_rodj'];
    $lozinka_plain = substr(str_shuffle("abcdefghjkmnpqrstuvwxyz23456789"), 0, 8);
    $lozinka = password_hash($lozinka_plain, PASSWORD_DEFAULT);

    // username = prvo slovo imena + prezime
    $username = strtolower(substr($ime, 0, 1) . $prezime);

    // provjera username
    $i = 1;
    $base = $username;
    while (true) {
        $chk = $conn->prepare("SELECT id FROM korisnici WHERE username=?");
        $chk->bind_param("s", $username);
        $chk->execute();
        if ($chk->get_result()->num_rows === 0) break;
        $username = $base . $i++;
    }

    $stmt = $conn->prepare("
        INSERT INTO korisnici
        (username, ime, prezime, email, drzava_id, grad, ulica, datum_rodj, lozinka)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssissss",
        $username, $ime, $prezime, $email, $drzava_id, $grad, $ulica, $datum, $lozinka
    );

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['username'] = $username;

        $poruka = "<p style='color:green'>
            Registracija uspješna!<br>
            Korisničko ime: <b>$username</b><br>
            Lozinka: <b>$lozinka_plain</b>
        </p>";
    } else {
        $poruka = "<p style='color:red'>Greška!</p>";
    }
}
?>

<h1>Registracija</h1>
<?php echo $poruka; ?>

<form method="post">
    <label>Ime</label>
    <input type="text" name="ime" required>

    <label>Prezime</label>
    <input type="text" name="prezime" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Država</label>
    <select name="drzava" required>
        <option value="">-- Odaberi --</option>
        <?php
        $res = $conn->query("SELECT id, naziv FROM drzave");
        while ($r = $res->fetch_assoc()) {
            echo "<option value='{$r['id']}'>{$r['naziv']}</option>";
        }
        ?>
    </select>

    <label>Grad</label>
    <input type="text" name="grad">

    <label>Ulica</label>
    <input type="text" name="ulica">

    <label>Datum rođenja</label>
    <input type="date" name="datum_rodj">

    <input type="submit" name="submit" value="Registriraj se">
</form>
