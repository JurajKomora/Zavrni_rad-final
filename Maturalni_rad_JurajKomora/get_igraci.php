<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if (isset($_GET['tim_id'])) {
    $tim_id = $_GET['tim_id'];
    
    $stmt = $conn->prepare("SELECT id, ime, prezime, broj_dresa FROM Igrac WHERE tim_id = ? ORDER BY broj_dresa");
    $stmt->execute([$tim_id]);
    $igraci = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($igraci);
} else {
    echo json_encode([]);
}
?>