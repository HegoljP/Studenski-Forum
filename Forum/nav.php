<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav>
    <ul>
        <li><a href="index.php?menu=1">Početna</a></li>
        <li><a href="index.php?menu=2">Novosti</a></li>
        <li><a href="index.php?menu=3">Kontakt</a></li>
        <li><a href="index.php?menu=4">O nama</a></li>
        <li><a href="index.php?menu=5">Galerija</a></li>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <li><a href="index.php?menu=6">Registracija</a></li>
            <li><a href="index.php?menu=7">Prijava</a></li>
        <?php else: ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="index.php?menu=8">Administracija</a></li>
            <?php endif; ?>

            <li>
                <a href="index.php?menu=0">
                    Odjava (<?= htmlspecialchars($_SESSION['username'] ?? 'korisnik') ?>)
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
