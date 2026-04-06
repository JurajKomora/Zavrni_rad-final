<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timovi - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-users"></i> Svi timovi</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
                
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php"><i class="fas fa-sitemap"></i> Bracket</a>
                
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
            <div class="team-grid">
                <?php
                $stmt = $conn->query("SELECT * FROM Tim ORDER BY naziv");
                while($tim = $stmt->fetch()) {
                    // Broj igrača u timu
                    $stmt2 = $conn->prepare("SELECT COUNT(*) as broj_igraca FROM Igrac WHERE tim_id = ?");
                    $stmt2->execute([$tim['id']]);
                    $igraci = $stmt2->fetch();
                ?>
                
                <div class="team-card">
                    <div class="team-header">
                        <h3><?php echo $tim['naziv']; ?></h3>
                        <span class="team-stats"><?php echo $tim['broj_pobjeda']; ?>P - <?php echo $tim['broj_poraza']; ?>I</span>
                    </div>
                    <div class="team-info">
                        <p><i class="fas fa-user-tie"></i> Trener: <?php echo $tim['trener_ime'] . ' ' . $tim['trener_prezime']; ?></p>
                        <p><i class="fas fa-user-friends"></i> Igrači: <?php echo $igraci['broj_igraca']; ?></p>
                    </div>
                    <div class="team-actions">
                        <a href="tim_detail.php?id=<?php echo $tim['id']; ?>" class="btn"><i class="fas fa-eye"></i> Detalji</a>
                        
                        <?php if (isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin'): ?>
                        <a href="uredi_tim.php?id=<?php echo $tim['id']; ?>" class="btn" style="background: #3498db;">
                            <i class="fas fa-edit"></i> Uredi igrače
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php
                }
                ?>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
</body>
</html>