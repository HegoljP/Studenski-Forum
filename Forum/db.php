<?php
$conn = new mysqli("localhost", "root", "", "forum_db");

if ($conn->connect_error) {
    die("Greška spajanja na bazu");
}
?>
