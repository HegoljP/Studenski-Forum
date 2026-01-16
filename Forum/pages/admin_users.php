<?php
include_once __DIR__ . '/../db.php';

// Promjena role ili aktivacije
if (isset($_POST['update_user'])) {
    $id = (int)$_POST['id'];
    $role = $_POST['role'];
    $active = isset($_POST['active']) ? 1 : 0;

    $stmt = $conn->prepare("
        UPDATE korisnici
        SET role = ?, active = ?
        WHERE id = ?
    ");
    $stmt->bind_param("sii", $role, $active, $id);
    $stmt->execute();
    $stmt->close();
}

$res = $conn->query("
    SELECT id, ime, prezime, email, username, role, active
    FROM korisnici
    ORDER BY id DESC
");
?>

<h2>Korisnici</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Ime</th>
    <th>Korisničko ime</th>
    <th>Email</th>
    <th>Rola</th>
    <th>Aktivan</th>
    <th>Spremi</th>
</tr>

<?php while ($u = $res->fetch_assoc()): ?>
<tr>
<form method="post">
    <td><?= htmlspecialchars($u['ime'].' '.$u['prezime']) ?></td>
    <td><?= htmlspecialchars($u['username']) ?></td>
    <td><?= htmlspecialchars($u['email']) ?></td>

    <td>
        <select name="role">
            <option value="user" <?= $u['role']=='user'?'selected':'' ?>>User</option>
            <option value="editor" <?= $u['role']=='editor'?'selected':'' ?>>Editor</option>
            <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
        </select>
    </td>

    <td>
        <input type="checkbox" name="active" <?= $u['active'] ? 'checked' : '' ?>>
    </td>

    <td>
        <input type="hidden" name="id" value="<?= $u['id'] ?>">
        <button type="submit" name="update_user">Spremi</button>
    </td>
</form>
</tr>
<?php endwhile; ?>
</table>
