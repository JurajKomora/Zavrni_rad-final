<?php
session_start();
require_once 'config/database.php';

// Dohvati sve timove
$timovi = $conn->query("SELECT id, naziv, trener_ime, trener_prezime FROM Tim ORDER BY naziv")->fetchAll();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Igrači - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-users"></i> Igrači</h1>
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
            <div class="simple-stats">
                <h2><i class="fas fa-trophy"></i> Top strijelci</h2>
                <?php
                $top = $conn->query("
                    SELECT i.id, i.ime, i.prezime, i.broj_dresa, t.naziv as tim_naziv, 
                    COUNT(g.id) as golovi
                    FROM Igrac i
                    JOIN Tim t ON i.tim_id = t.id
                    LEFT JOIN Gol g ON i.id = g.igrac_id
                    GROUP BY i.id, i.ime, i.prezime, i.broj_dresa, t.naziv
                    ORDER BY golovi DESC, i.prezime ASC
                    LIMIT 5

                ")->fetchAll();
                
                if (count($top) > 0): ?>
                <table class="simple-table">
                    <tr>
                        <th>Igrač</th>
                        <th>Tim</th>
                        <th>Broj</th>
                        <th>Golovi</th>
                    </tr>
                    <?php foreach ($top as $igrac): ?>
                    <tr onclick="window.location='igrac_detail.php?id=<?php echo $igrac['id']; ?>'">
                        <td><?php echo $igrac['ime'] . ' ' . $igrac['prezime']; ?></td>
                        <td><?php echo $igrac['tim_naziv']; ?></td>
                        <td>#<?php echo $igrac['broj_dresa']; ?></td>
                        <td><strong><?php echo $igrac['golovi']; ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <?php else: ?>
                <p>Još nema golova.</p>
                <?php endif; ?>
            </div>

            <h2 style="margin-top: 40px;"><i class="fas fa-list"></i> Igrači po timovima</h2>
            
            <?php foreach ($timovi as $tim): 
                $igraci = $conn->prepare("
                    SELECT i.*, 
                           (SELECT COUNT(*) FROM Gol WHERE igrac_id = i.id) as golovi,
                           (SELECT COUNT(*) FROM Karton WHERE igrac_id = i.id AND vrsta = 'Žuti') as zuti,
                           (SELECT COUNT(*) FROM Karton WHERE igrac_id = i.id AND vrsta = 'Crveni') as crveni
                    FROM Igrac i 
                    WHERE tim_id = ? 
                    ORDER BY broj_dresa
                ");
                $igraci->execute([$tim['id']]);
                $igraci_tima = $igraci->fetchAll();
            ?>
            
            <div class="team-section">
                <h3><?php echo $tim['naziv']; ?> <small>Trener: <?php echo $tim['trener_ime'] . ' ' . $tim['trener_prezime']; ?></small></h3>
                
                <?php if (count($igraci_tima) > 0): ?>
                <div class="players-grid">
                    <?php foreach ($igraci_tima as $igrac): ?>
                    <div class="player-card" onclick="window.location='igrac_detail.php?id=<?php echo $igrac['id']; ?>'">
                        <div class="player-number"><?php echo $igrac['broj_dresa']; ?></div>
                        <div class="player-name"><?php echo $igrac['ime'] . ' ' . $igrac['prezime']; ?></div>
                        <div class="player-position"><?php echo $igrac['pozicija']; ?></div>
                        <div class="player-stats">
                            <span><i class="fas fa-futbol"></i> <?php echo $igrac['golovi']; ?></span>
                            <span><i class="fas fa-square yellow"></i> <?php echo $igrac['zuti']; ?></span>
                            <span><i class="fas fa-square red"></i> <?php echo $igrac['crveni']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p>Nema igrača u ovom timu.</p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>

    <style>
        .simple-stats {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .simple-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .simple-table th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        .simple-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .simple-table tr:hover {
            background: #f8f9fa;
            cursor: pointer;
        }
        
        .team-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .team-section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .team-section small {
            color: #7f8c8d;
            font-weight: normal;
        }
        
        .players-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .player-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .player-card:hover {
            transform: translateY(-3px);
            background: #e8f4fc;
        }
        
        .player-number {
            background: #3498db;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .player-name {
            font-weight: bold;
            color: #2c3e50;
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .player-position {
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        
        .player-stats {
            display: flex;
            gap: 15px;
        }
        
        .player-stats span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .yellow {
            color: #f1c40f;
        }
        
        .red {
            color: #e74c3c;
        }
    </style>
</body>
</html>