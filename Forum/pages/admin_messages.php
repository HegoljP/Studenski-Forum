<?php
include_once __DIR__ . '/../db.php';

// BRISANJE PORUKE
if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare("DELETE FROM kontakt_poruke WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// DOHVAT PORUKA
$res = $conn->query("
    SELECT p.id, p.ime, p.prezime, p.email, p.poruka, p.datum,
           d.naziv AS drzava
    FROM kontakt_poruke p
    LEFT JOIN drzave d ON p.drzava_id = d.id
    ORDER BY p.datum DESC
");
?>

<h2>Kontakt poruke</h2>

<table>
<tr>
    <th>Ime</th>
    <th>Email</th>
    <th>Država</th>
    <th>Poruka</th>
    <th>Datum</th>
    <th>Akcija</th>
</tr>

<?php while ($p = $res->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($p['ime'].' '.$p['prezime']) ?></td>
    <td><?= htmlspecialchars($p['email']) ?></td>
    <td><?= htmlspecialchars($p['drzava'] ?? '-') ?></td>
    <td><?= nl2br(htmlspecialchars($p['poruka'])) ?></td>
    <td><?= $p['datum'] ?></td>
    <td>
        <form method="post" onsubmit="return confirm('Obrisati poruku?');">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button type="submit" name="delete">Obriši</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>
