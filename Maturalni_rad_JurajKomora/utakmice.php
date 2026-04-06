<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utakmice - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-calendar-alt"></i> Raspored utakmica</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
            
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php"><i class="fas fa-sitemap"></i> bracket</a>
                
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
            <div class="faze-container">
                <?php
                $faze = ['Šesnaestina', 'Osmina', 'Četvrtfinale', 'Polufinale', 'Finale'];
                
                foreach ($faze as $faza) {
                    echo "<div class='faza-section'>
                        <h3><i class='fas fa-trophy'></i> " . $faza . "</h3>";
                    
                    $stmt = $conn->prepare("
                        SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv 
                        FROM Utakmica u 
                        JOIN Tim t1 ON u.tim1_id = t1.id 
                        JOIN Tim t2 ON u.tim2_id = t2.id 
                        WHERE u.faza = ? 
                        ORDER BY u.datum ASC
                    ");
                    $stmt->execute([$faza]);
                    
                    if ($stmt->rowCount() > 0) {
                        while($utakmica = $stmt->fetch()) {
                             echo "<div class='match-card " . ($utakmica['zavrsena'] ? 'finished' : 'upcoming') . "' onclick=\"window.location='utakmica_detail.php?id=" . $utakmica['id'] . "'\" style='cursor: pointer;'>
                                <div class='match-teams'>
                                    <div class='team'>
                                        <span>" . $utakmica['tim1_naziv'] . "</span>
                                        <span class='score'>" . ($utakmica['zavrsena'] ? $utakmica['golovi_tim1'] : '') . "</span>
                                    </div>
                                    <span class='vs'>VS</span>
                                    <div class='team'>
                                        <span class='score'>" . ($utakmica['zavrsena'] ? $utakmica['golovi_tim2'] : '') . "</span>
                                        <span>" . $utakmica['tim2_naziv'] . "</span>
                                    </div>
                                </div>
                                <div class='match-info'>
                                    <span><i class='far fa-calendar'></i> " . date('d.m.Y.', strtotime($utakmica['datum'])) . "</span>
                                    <span><i class='far fa-clock'></i> " . date('H:i', strtotime($utakmica['datum'])) . "</span>
                                    <span class='status'>" . ($utakmica['zavrsena'] ? 'Završeno' : 'U pripremi') . "</span>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<p class='no-matches'>Nema utakmica u ovoj fazi</p>";
                    }
                    
                    echo "</div>";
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