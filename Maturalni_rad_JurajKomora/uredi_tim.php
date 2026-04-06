<?php
session_start();
require_once 'config/database.php';

// Samo admin može pristupiti
if (!isset($_SESSION['uloga']) || $_SESSION['uloga'] != 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: timovi.php");
    exit();
}

$tim_id = $_GET['id'];

// Dohvati podatke o timu
$stmt = $conn->prepare("SELECT * FROM Tim WHERE id = ?");
$stmt->execute([$tim_id]);
$tim = $stmt->fetch();

// Brisanje igrača
if (isset($_GET['obrisi'])) {
    $igrac_id = $_GET['obrisi'];
    
    // Obriši golove, kartone i igrača
    $conn->prepare("DELETE FROM Gol WHERE igrac_id = ?")->execute([$igrac_id]);
    $conn->prepare("DELETE FROM Karton WHERE igrac_id = ?")->execute([$igrac_id]);
    $conn->prepare("DELETE FROM Igrac WHERE id = ?")->execute([$igrac_id]);
    
    header("Location: uredi_tim.php?id=" . $tim_id);
    exit();
}

// Dodavanje novog igrača
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $broj = $_POST['broj_dresa'];
    $pozicija = $_POST['pozicija'];
    
    $conn->prepare("INSERT INTO Igrac (ime, prezime, broj_dresa, pozicija, tim_id) VALUES (?, ?, ?, ?, ?)")
         ->execute([$ime, $prezime, $broj, $pozicija, $tim_id]);
    
    header("Location: uredi_tim.php?id=" . $tim_id);
    exit();
}

// Dohvati igrače tima
$igraci = $conn->prepare("SELECT * FROM Igrac WHERE tim_id = ? ORDER BY broj_dresa");
$igraci->execute([$tim_id]);
$igraci = $igraci->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Uredi tim - <?php echo $tim['naziv']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .header a { color: white; text-decoration: none; margin-right: 15px; }
        .card { background: white; padding: 25px; border-radius: 10px; margin-bottom: 20px; }
        h2 { margin-top: 0; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #34495e; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f8f9fa; }
        .btn { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-back { background: #95a5a6; color: white; }
        input, select { padding: 8px; width: 100%; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="index.php"><i class="fas fa-home"></i> Početna</a>
            <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
            <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
            <span style="float: right;"><?php echo $_SESSION['ime']; ?> (Admin)</span>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-edit"></i> Uređivanje tima: <?php echo $tim['naziv']; ?></h2>
            <p><i class="fas fa-user-tie"></i> Trener: <?php echo $tim['trener_ime'] . ' ' . $tim['trener_prezime']; ?></p>
            <a href="tim_detail.php?id=<?php echo $tim_id; ?>" class="btn btn-back"><i class="fas fa-arrow-left"></i> Natrag</a>
        </div>
        
        <div class="card">
            <h3><i class="fas fa-users"></i> Igrači tima</h3>
            <table>
                <tr>
                    <th>Broj</th>
                    <th>Ime i prezime</th>
                    <th>Pozicija</th>
                    <th>Akcija</th>
                </tr>
                <?php foreach ($igraci as $igrac): ?>
                <tr>
                    <td>#<?php echo $igrac['broj_dresa']; ?></td>
                    <td><?php echo $igrac['ime'] . ' ' . $igrac['prezime']; ?></td>
                    <td><?php echo $igrac['pozicija']; ?></td>
                    <td>
                        <a href="?id=<?php echo $tim_id; ?>&obrisi=<?php echo $igrac['id']; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('Obrisati igrača?')">
                            <i class="fas fa-trash"></i> Obriši
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        <div class="card">
            <h3><i class="fas fa-user-plus"></i> Dodaj novog igrača</h3>
            <form method="POST">
                <div class="form-row">
                    <div>
                        <label>Ime:</label>
                        <input type="text" name="ime" required placeholder="Ime">
                    </div>
                    <div>
                        <label>Prezime:</label>
                        <input type="text" name="prezime" required placeholder="Prezime">
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label>Broj dresa:</label>
                        <input type="number" name="broj_dresa" required min="1" max="99">
                    </div>
                    <div>
                        <label>Pozicija:</label>
                        <select name="pozicija" required>
                            <option value="Vratar">Vratar</option>
                            <option value="Branič">Branič</option>
                            <option value="Vezni">Vezni</option>
                            <option value="Napadač">Napadač</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success"><i class="fas fa-plus"></i> Dodaj igrača</button>
            </form>
        </div>
    </div>
</body>
</html>