

<?php
include_once __DIR__ . '/../db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$poruka = "";

if (isset($_POST['submit'])) {
    $login = $_POST['login'];
    $pass = $_POST['lozinka'];

    $stmt = $conn->prepare("
        SELECT id, username, lozinka, role 
        FROM korisnici 
        WHERE (email=? OR username=?) AND active=1
    ");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $u = $res->fetch_assoc();
        if (password_verify($pass, $u['lozinka'])) {
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['username'] = $u['username'];
            $_SESSION['role'] = $u['role'];

            header("Location: index.php?menu=8");
            exit;
        }
    }
    $poruka = "<p style='color:red'>Neispravni podaci ili korisnik nije aktiviran.</p>";
}
?>

<h1>Prijava</h1>
<?php echo $poruka; ?>

<form method="post">
    <label>Korisničko ime ili e-mail</label>
    <input type="text" name="login" required>

    <label>Lozinka</label>
    <input type="password" name="lozinka" required>

    <input type="submit" name="submit" value="Prijavi se">
</form>
