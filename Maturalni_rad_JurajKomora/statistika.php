<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistika - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-chart-bar"></i> Statistika turnira</h1>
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
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><i class="fas fa-trophy"></i> Ljestvica timova</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Tim</th>
                                <th>Pobjede</th>
                                <th>Porazi</th>
                                <th>Razlika</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->query("
                                SELECT naziv, broj_pobjeda, broj_poraza 
                                FROM Tim 
                                ORDER BY broj_pobjeda DESC, broj_poraza ASC
                            ");
                            
                            while($tim = $stmt->fetch()) {
                                echo "<tr>
                                    <td>" . $tim['naziv'] . "</td>
                                    <td>" . $tim['broj_pobjeda'] . "</td>
                                    <td>" . $tim['broj_poraza'] . "</td>
                                    <td>" . ($tim['broj_pobjeda'] - $tim['broj_poraza']) . "</td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="stat-card">
                    <h3><i class="fas fa-futbol"></i> Najbolji strijelci</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Igrač</th>
                                <th>Tim</th>
                                <th>Golovi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->query("
                                SELECT i.ime, i.prezime, t.naziv as tim_naziv, COUNT(g.id) as golovi 
                                FROM Igrac i 
                                LEFT JOIN Gol g ON i.id = g.igrac_id 
                                JOIN Tim t ON i.tim_id = t.id 
                                GROUP BY i.id 
                                ORDER BY golovi DESC 
                                LIMIT 10
                            ");
                            
                            while($igrac = $stmt->fetch()) {
                                echo "<tr>
                                    <td>" . $igrac['ime'] . " " . $igrac['prezime'] . "</td>
                                    <td>" . $igrac['tim_naziv'] . "</td>
                                    <td>" . $igrac['golovi'] . "</td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="stat-card">
                    <h3><i class="fas fa-redo"></i> Ukupna statistika</h3>
                    <div class="stats-numbers">
                        <?php
                        // Ukupno golova
                        $stmt = $conn->query("SELECT COUNT(*) as total FROM Gol");
                        $golovi = $stmt->fetch();
                        
                        // Ukupno kartona
                        $stmt = $conn->query("SELECT COUNT(*) as total FROM Karton");
                        $kartoni = $stmt->fetch();
                        
                        // Žuti kartoni
                        $stmt = $conn->query("SELECT COUNT(*) as total FROM Karton WHERE vrsta = 'Žuti'");
                        $zuti = $stmt->fetch();
                        
                        // Crveni kartoni
                        $stmt = $conn->query("SELECT COUNT(*) as total FROM Karton WHERE vrsta = 'Crveni'");
                        $crveni = $stmt->fetch();
                        ?>
                        
                        <div class="stat-number">
                            <h4>Ukupno golova</h4>
                            <p class="big-number"><?php echo $golovi['total']; ?></p>
                        </div>
                        
                        <div class="stat-number">
                            <h4>Ukupno utakmica</h4>
                            <?php
                            $stmt = $conn->query("SELECT COUNT(*) as total FROM Utakmica WHERE zavrsena = 1");
                            $utakmice = $stmt->fetch();
                            ?>
                            <p class="big-number"><?php echo $utakmice['total']; ?></p>
                        </div>
                        
                        <div class="stat-number">
                            <h4>Žuti kartoni</h4>
                            <p class="big-number yellow-card"><?php echo $zuti['total']; ?></p>
                        </div>
                        
                        <div class="stat-number">
                            <h4>Crveni kartoni</h4>
                            <p class="big-number red-card"><?php echo $crveni['total']; ?></p>
                        </div>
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