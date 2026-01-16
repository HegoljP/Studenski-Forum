<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$menu = isset($_GET['menu']) ? (int)$_GET['menu'] : 1;
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Studentski Forum</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Studentski forum za pitanja i razmjenu znanja">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include 'header.php'; ?>

<main>
<?php
switch ($menu) {
    case 0: include 'pages/logout.php'; break;
    case 1: include 'pages/home.php'; break;
    case 2: include 'pages/novosti.php'; break;
    case 3: include 'pages/kontakt.php'; break;
    case 4: include 'pages/o-nama.php'; break;
    case 5: include 'pages/galerija.php'; break;
    case 6: include 'pages/registracija.php'; break;
    case 7: include 'pages/login.php'; break;
    case 8: include 'pages/admin.php'; break;
    default: include 'pages/home.php'; break;
}
?>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
