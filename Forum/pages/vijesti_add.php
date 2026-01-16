<?php
include_once __DIR__ . '/../db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!in_array($_SESSION['role'], ['admin','editor','user'])) {
    exit("Zabranjen pristup");
}

if (isset($_POST['submit'])) {
    $naslov = $_POST['naslov'];
    $tekst = $_POST['tekst'];
    $autor = $_SESSION['user_id'];
    $odobreno = ($_SESSION['role'] !== 'user') ? 1 : 0;

    $stmt = $conn->prepare("
        INSERT INTO vijesti (naslov, tekst, autor_id, odobreno)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssii", $naslov, $tekst, $autor, $odobreno);
    $stmt->execute();

    echo "<p>Vijest spremljena.</p>";
}
?>

<h2>Unos vijesti</h2>

<form method="post">
    <label>Naslov</label>
    <input type="text" name="naslov" required>

    <label>Tekst</label>
    <textarea name="tekst" required></textarea>

    <input type="submit" name="submit" value="Spremi">
</form>
