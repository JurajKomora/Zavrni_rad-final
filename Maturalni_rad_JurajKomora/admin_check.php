<?php


if (!isset($_SESSION['uloga']) || $_SESSION['uloga'] != 'admin') {
    
    header("Location: index.php?error=nedozvoljen_pristup");
    exit();
}
?>