<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<p>Nemate pravo pristupa.</p>";
    exit;
}

$admin_menu = $_GET['admin'] ?? 'users';
?>

<h1>Administracija</h1>

<div class="admin-nav">
    <a href="index.php?menu=8&admin=users">Upravljanje korisnicima</a>
    <a href="index.php?menu=8&admin=messages">Poruke</a>
</div>



<hr>

<?php
switch ($admin_menu) {
    case 'messages':
        include __DIR__ . '/admin_messages.php';
        break;

    case 'users':
    default:
        include __DIR__ . '/admin_users.php';
        break;
}
