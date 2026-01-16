<?php
session_start();

// Uništi sve session varijable
$_SESSION = array();

// Ako postoji session cookie, brišemo ga
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Uništi session
session_destroy();

// Preusmjeri korisnika na početnu stranicu
header("Location: index.php?menu=1");
exit;
?>
