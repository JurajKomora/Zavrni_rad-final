<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: igraci.php");
    exit();
}

$igrac_id = $_GET['id'];

// Dohvati osnovne podatke
$stmt = $conn->prepare("SELECT i.*, t.naziv as tim, t.trener_ime, t.trener_prezime
    FROM Igrac i
    JOIN Tim t ON i.tim_id = t.id
    WHERE i.id = ?");
$stmt->execute([$igrac_id]);
$igrac = $stmt->fetch();

if (!$igrac) {
    header("Location: igraci.php");
    exit();
}

// Dohvati statistiku
$stats = $conn->prepare("
    SELECT 
        (SELECT COUNT(*) FROM Gol WHERE igrac_id = ?) as golovi,
        (SELECT COUNT(*) FROM Karton WHERE igrac_id = ? AND vrsta = 'Žuti') as zuti,
        (SELECT COUNT(*) FROM Karton WHERE igrac_id = ? AND vrsta = 'Crveni') as crveni,
        (SELECT COUNT(DISTINCT utakmica_id) FROM Gol WHERE igrac_id = ?) + 
        (SELECT COUNT(DISTINCT utakmica_id) FROM Karton WHERE igrac_id = ?) as utakmice
")->execute([$igrac_id, $igrac_id, $igrac_id, $igrac_id, $igrac_id]);
$statistika = $stmt->fetch();

// Dohvati golove
$golovi = $conn->prepare("
    SELECT g.minuta, u.datum, u.faza,
           t1.naziv as tim1, t2.naziv as tim2,
           u.golovi_tim1, u.golovi_tim2
    FROM Gol g
    JOIN Utakmica u ON g.utakmica_id = u.id
    JOIN Tim t1 ON u.tim1_id = t1.id
    JOIN Tim t2 ON u.tim2_id = t2.id
    WHERE g.igrac_id = ?
    ORDER BY u.datum DESC
")->execute([$igrac_id]);
$golovi_list = $stmt->fetchAll();

// Dohvati kartone
$kartoni = $conn->prepare("
    SELECT k.minuta, k.vrsta, u.datum, u.faza,
           t1.naziv as tim1, t2.naziv as tim2
    FROM Karton k
    JOIN Utakmica u ON k.utakmica_id = u.id
    JOIN Tim t1 ON u.tim1_id = t1.id
    JOIN Tim t2 ON u.tim2_id = t2.id
    WHERE k.igrac_id = ?
    ORDER BY u.datum DESC
")->execute([$igrac_id]);
$kartoni_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $igrac['ime'] . ' ' . $igrac['prezime']; ?> - Profil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-user"></i> Profil igrača</h1>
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
            <div class="player-header">
                <div class="big-number">#<?php echo $igrac['broj_dresa']; ?></div>
                <div class="player-info">
                    <h2><?php echo $igrac['ime'] . ' ' . $igrac['prezime']; ?></h2>
                    <p><i class="fas fa-users"></i> <?php echo $igrac['tim']; ?></p>
                    <p><i class="fas fa-futbol"></i> Pozicija: <?php echo $igrac['pozicija']; ?></p>
                    <p><i class="fas fa-user-tie"></i> Trener: <?php echo $igrac['trener_ime'] . ' ' . $igrac['trener_prezime']; ?></p>
                </div>
            </div>
            
            <div class="quick-stats">
    <div class="stat">
        <div class="stat-number"><?php echo isset($statistika['golovi']) ? $statistika['golovi'] : 0; ?></div>
        <div class="stat-label">Golovi</div>
    </div>
    <div class="stat">
        <div class="stat-number yellow"><?php echo isset($statistika['zuti']) ? $statistika['zuti'] : 0; ?></div>
        <div class="stat-label">Žuti</div>
    </div>
    <div class="stat">
        <div class="stat-number red"><?php echo isset($statistika['crveni']) ? $statistika['crveni'] : 0; ?></div>
        <div class="stat-label">Crveni</div>
    </div>
    <div class="stat">
        <div class="stat-number"><?php echo isset($statistika['utakmice']) ? $statistika['utakmice'] : 0; ?></div>
        <div class="stat-label">Utakmice</div>
    </div>
</div>
            
            <div class="section">
                <h3><i class="fas fa-futbol"></i> Golovi</h3>
                <?php if (count($golovi_list) > 0): ?>
                <table class="data-table">
                    <tr>
                        <th>Datum</th>
                        <th>Utakmica</th>
                        <th>Faza</th>
                        <th>Minuta</th>
                        <th>Rezultat</th>
                    </tr>
                    <?php foreach ($golovi_list as $gol): ?>
                    <tr>
                        <td><?php echo date('d.m.', strtotime($gol['datum'])); ?></td>
                        <td><?php echo $gol['tim1'] . ' - ' . $gol['tim2']; ?></td>
                        <td><?php echo $gol['faza']; ?></td>
                        <td><span class="minute"><?php echo $gol['minuta']; "'"; ?></span></td>
                        <td><?php echo $gol['golovi_tim1']; ?>:<?php echo $gol['golovi_tim2']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <?php else: ?>
                <p>Nema golova.</p>
                <?php endif; ?>
            </div>
            
            <div class="section">
                <h3><i class="fas fa-card"></i> Kartoni</h3>
                <?php if (count($kartoni_list) > 0): ?>
                <table class="data-table">
                    <tr>
                        <th>Datum</th>
                        <th>Utakmica</th>
                        <th>Vrsta</th>
                        <th>Minuta</th>
                    </tr>
                    <?php foreach ($kartoni_list as $karton): ?>
                    <tr>
                        <td><?php echo date('d.m.', strtotime($karton['datum'])); ?></td>
                        <td><?php echo $karton['tim1'] . ' - ' . $karton['tim2']; ?></td>
                        <td>
                            <?php if ($karton['vrsta'] == 'Žuti'): ?>
                            <span class="yellow-card">Žuti</span>
                            <?php else: ?>
                            <span class="red-card">Crveni</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $karton['minuta']; "'"; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <?php else: ?>
                <p>Nema kartona.</p>
                <?php endif; ?>
            </div>
            
            <a href="igraci.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Natrag na igrače
            </a>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>

    <style>
        .player-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 30px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .big-number {
            font-size: 72px;
            font-weight: bold;
            color: #f1c40f;
            min-width: 120px;
        }
        
        .player-info h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .player-info p {
            margin: 5px 0;
            opacity: 0.9;
        }
        
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 48px;
            font-weight: bold;
            color: #27ae60;
        }
        
        .stat-number.yellow {
            color: #f1c40f;
        }
        
        .stat-number.red {
            color: #e74c3c;
        }
        
        .stat-label {
            color: #7f8c8d;
            margin-top: 10px;
        }
        
        .section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            color: #2c3e50;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .data-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .minute {
            background: #27ae60;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        
        .yellow-card {
            background: #f1c40f;
            color: #333;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        
        .red-card {
            background: #e74c3c;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #95a5a6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        .btn-back:hover {
            background: #7f8c8d;
        }
        
        @media (max-width: 768px) {
            .player-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .big-number {
                font-size: 48px;
            }
            
            .quick-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .data-table {
                font-size: 14px;
            }
        }
    </style>
</body>
</html>