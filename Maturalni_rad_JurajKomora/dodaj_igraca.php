<?php
session_start();
require_once 'config/database.php';
require_once 'admin_check.php';

if (!isset($_GET['tim_id'])) {
    header("Location: timovi.php");
    exit();
}

$tim_id = $_GET['tim_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $broj_dresa = $_POST['broj_dresa'];
    $pozicija = $_POST['pozicija'];
    
    $stmt = $conn->prepare("INSERT INTO Igrac (ime, prezime, tim_id, broj_dresa, pozicija) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$ime, $prezime, $tim_id, $broj_dresa, $pozicija]);
    
    header("Location: tim_detail.php?id=" . $tim_id . "&success=1");
    exit();
}

// Dohvati podatke o timu za naslov
$stmt = $conn->prepare("SELECT naziv FROM Tim WHERE id = ?");
$stmt->execute([$tim_id]);
$tim = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj igrača - <?php echo $tim['naziv']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-user-plus"></i> Dodaj igrača timu: <?php echo $tim['naziv']; ?></h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
                
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php"><i class="fas fa-chart-bar"></i> bracket</a>
                
                <a href="igraci.php"><i class="fas fa-user-friends"></i> Lista igrača</a>

                <?php if (isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin'): ?>
        <a href="dodaj_tim.php" style="background: #27ae60;">
            <i class="fas fa-plus"></i> Dodaj Tim
        </a>
        <a href="unos_utakmice.php" style="background: #e67e22;">
            <i class="fas fa-futbol"></i> Unesi utakmicu
        </a>
    <?php endif; ?>

     <?php if (isset($_SESSION['korisnik_id'])): ?>
        <span style="color: white; margin-left: auto; padding: 8px 15px; background: #34495e; border-radius: 5px;">
            <i class="fas fa-user"></i> <?php echo $_SESSION['ime']; ?>
            <?php if ($_SESSION['uloga'] == 'admin'): ?>
                <span style="color: #f1c40f;"> (Admin)</span>
            <?php endif; ?>
        </span>
        <a href="logout.php" style="background: #e74c3c;">
            <i class="fas fa-sign-out-alt"></i> Odjava
        </a>
    <?php else: ?>
        <a href="login.php" style="margin-left: auto; background: #27ae60;">
            <i class="fas fa-sign-in-alt"></i> Prijava
        </a>
        <a href="registracija.php" style="background: #3498db;">
            <i class="fas fa-user-plus"></i> Registracija
        </a>
    <?php endif; ?>
            </nav>
        </header>

        <main>
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Ime igrača:</label>
                        <input type="text" name="ime" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Prezime igrača:</label>
                        <input type="text" name="prezime" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-tshirt"></i> Broj dresa:</label>
                        <input type="number" name="broj_dresa" min="1" max="99" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-futbol"></i> Pozicija:</label>
                        <select name="pozicija" required>
                            <option value="">Odaberi poziciju</option>
                            <option value="Vratar">Vratar</option>
                            <option value="Branič">Branič</option>
                            <option value="Vezni">Vezni</option>
                            <option value="Napadač">Napadač</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Spremi igrača</button>
                        <a href="tim_detail.php?id=<?php echo $tim_id; ?>" class="btn-cancel"><i class="fas fa-times"></i> Odustani</a>
                    </div>
                </form>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
</body>
</html>