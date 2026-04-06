<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malo nogometni turnir - Tehnička škola Daruvar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-futbol"></i> Malonogometni turnir - Tehnička škola Daruvar</h1>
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
            <div class="hero">
                <h2>Futsal Kup Tehnička škola Daruvar</h2>
                <p>Dobrodošli na stranicu malonogometnog turnira. Pratite sve utakmice, rezultate i statistiku!</p>
            </div>

            <div class="dashboard">
                <div class="dashboard-item">
                    <h3><i class="fas fa-users"></i> Ukupno timova</h3>
                    <?php
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM Tim");
                    $result = $stmt->fetch();
                    echo "<p class='number'>" . $result['total'] . "</p>";
                    ?>
                </div>

                <div class="dashboard-item">
                    <h3><i class="fas fa-futbol"></i> Ukupno igrača</h3>
                    <?php
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM Igrac");
                    $result = $stmt->fetch();
                    echo "<p class='number'>" . $result['total'] . "</p>";
                    ?>
                </div>

                <div class="dashboard-item">
                    <h3><i class="fas fa-calendar-check"></i> Odigrane utakmice</h3>
                    <?php
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM Utakmica WHERE zavrsena = 1");
                    $result = $stmt->fetch();
                    echo "<p class='number'>" . $result['total'] . "</p>";
                    ?>
                </div>

                <div class="dashboard-item">
                    <h3><i class="fas fa-trophy"></i> Najbolji strijelac</h3>
                    <?php
                    $stmt = $conn->query("
                        SELECT i.ime, i.prezime, COUNT(g.id) as golovi 
                        FROM Igrac i 
                        LEFT JOIN Gol g ON i.id = g.igrac_id 
                        GROUP BY i.id 
                        ORDER BY golovi DESC 
                        LIMIT 1
                    ");
                    $result = $stmt->fetch();
                    if ($result) {
                        echo "<p>" . $result['ime'] . " " . $result['prezime'] . " (" . $result['golovi'] . " golova)</p>";
                    } else {
                        echo "<p>Nema golova</p>";
                    }
                    ?>
                </div>
            </div>

            <section class="upcoming-matches">
                <h3><i class="fas fa-forward"></i> Nadolazeće utakmice</h3>
                <?php
                $stmt = $conn->query("
                    SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv 
                    FROM Utakmica u 
                    JOIN Tim t1 ON u.tim1_id = t1.id 
                    JOIN Tim t2 ON u.tim2_id = t2.id 
                    WHERE u.zavrsena = 0 
                    ORDER BY u.datum ASC 
                    LIMIT 5
                ");
                
                while($utakmica = $stmt->fetch()) {
                    echo "<div class='match-card'>
                        <div class='match-teams'>
                            <span>" . $utakmica['tim1_naziv'] . "</span>
                            <span class='vs'>VS</span>
                            <span>" . $utakmica['tim2_naziv'] . "</span>
                        </div>
                        <div class='match-info'>
                            <span><i class='far fa-calendar'></i> " . date('d.m.Y.', strtotime($utakmica['datum'])) . "</span>
                            <span><i class='far fa-clock'></i> " . date('H:i', strtotime($utakmica['datum'])) . "</span>
                            <span class='phase'>" . $utakmica['faza'] . "</span>
                        </div>
                    </div>";
                }
                ?>
            </section>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
</body>
</html>