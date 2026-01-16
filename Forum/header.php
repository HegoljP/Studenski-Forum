<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="site-header">
    <div class="banner">
        <h1>Studentski Forum</h1>
        <p>Mjesto za pitanja i razmjenu znanja</p>
    </div>

    <?php include 'nav.php'; ?>
</header>
