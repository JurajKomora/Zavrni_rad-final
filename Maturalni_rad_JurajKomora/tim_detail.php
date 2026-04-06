<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: timovi.php");
    exit();
}

$tim_id = $_GET['id'];

// Dohvati podatke o timu
$stmt = $conn->prepare("SELECT * FROM Tim WHERE id = ?");
$stmt->execute([$tim_id]);
$tim = $stmt->fetch();

// Dohvati igrače tima
$stmt = $conn->prepare("SELECT * FROM Igrac WHERE tim_id = ? ORDER BY broj_dresa");
$stmt->execute([$tim_id]);
$igraci = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tim['naziv']; ?> - Detalji</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-info-circle"></i> Detalji tima: <?php echo $tim['naziv']; ?></h1>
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
            <div class="team-detail">
                <div class="team-info-card">
                    <div class="team-header">
                        <h2><?php echo $tim['naziv']; ?></h2>
                        <div class="team-record">
                            <span class="wins">Pobjede: <?php echo $tim['broj_pobjeda']; ?></span>
                            <span class="losses">Porazi: <?php echo $tim['broj_poraza']; ?></span>
                        </div>
                    </div>
                    
                    <div class="team-coach">
                        <h3><i class="fas fa-user-tie"></i> Trener</h3>
                        <p><?php echo $tim['trener_ime'] . " " . $tim['trener_prezime']; ?></p>
                    </div>
                    
                    <div class="team-players">
                        <h3><i class="fas fa-users"></i> Igrači (<?php echo count($igraci); ?>)</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Broj</th>
                                    <th>Ime i prezime</th>
                                    <th>Pozicija</th>
                                    <th>Golovi</th>
                                    <th>Kartoni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($igraci as $igrac): 
                                    // Broj golova po igraču
                                    $stmt = $conn->prepare("SELECT COUNT(*) as golovi FROM Gol WHERE igrac_id = ?");
                                    $stmt->execute([$igrac['id']]);
                                    $golovi = $stmt->fetch();
                                    
                                    // Broj kartona po igraču
                                    $stmt = $conn->prepare("SELECT COUNT(*) as kartoni FROM Karton WHERE igrac_id = ?");
                                    $stmt->execute([$igrac['id']]);
                                    $kartoni = $stmt->fetch();
                                ?>
                                 <tr onclick="window.location='igrac_detail.php?id=<?php echo $igrac['id']; ?>'" style="cursor: pointer;">
                                    <td><?php echo $igrac['broj_dresa']; ?></td>
                                    <td><?php echo $igrac['ime'] . " " . $igrac['prezime']; ?></td>
                                    <td><?php echo $igrac['pozicija']; ?></td>
                                    <td><?php echo $golovi['golovi']; ?></td>
                                    <td><?php echo $kartoni['kartoni']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="team-actions">
                        <a href="timovi.php" class="btn"><i class="fas fa-arrow-left"></i> Natrag na timove</a>
                        <a href="dodaj_igraca.php?tim_id=<?php echo $tim_id; ?>" class="btn"><i class="fas fa-user-plus"></i> Dodaj novog igrača</a>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
</body>
</html>