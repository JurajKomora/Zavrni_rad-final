<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: utakmice.php");
    exit();
}

$utakmica_id = $_GET['id'];

// Dohvati osnovne podatke o utakmici
$stmt = $conn->prepare("
    SELECT u.*, 
           t1.naziv as tim1_naziv, t2.naziv as tim2_naziv,
           t1.trener_ime as trener1_ime, t1.trener_prezime as trener1_prezime,
           t2.trener_ime as trener2_ime, t2.trener_prezime as trener2_prezime,
           t1.broj_pobjeda as pobjede1, t1.broj_poraza as porazi1,
           t2.broj_pobjeda as pobjede2, t2.broj_poraza as porazi2
    FROM Utakmica u 
    JOIN Tim t1 ON u.tim1_id = t1.id 
    JOIN Tim t2 ON u.tim2_id = t2.id 
    WHERE u.id = ?
");
$stmt->execute([$utakmica_id]);
$utakmica = $stmt->fetch();

if (!$utakmica) {
    header("Location: utakmice.php");
    exit();
}

// Dohvati golove za ovu utakmicu
$stmt = $conn->prepare("
    SELECT g.*, i.ime, i.prezime, i.broj_dresa, t.naziv as tim_naziv
    FROM Gol g
    JOIN Igrac i ON g.igrac_id = i.id
    JOIN Tim t ON i.tim_id = t.id
    WHERE g.utakmica_id = ?
    ORDER BY g.minuta
");
$stmt->execute([$utakmica_id]);
$golovi = $stmt->fetchAll();

// Dohvati kartone za ovu utakmicu
$stmt = $conn->prepare("
    SELECT k.*, i.ime, i.prezime, i.broj_dresa, t.naziv as tim_naziv
    FROM Karton k
    JOIN Igrac i ON k.igrac_id = i.id
    JOIN Tim t ON i.tim_id = t.id
    WHERE k.utakmica_id = ?
    ORDER BY k.minuta
");
$stmt->execute([$utakmica_id]);
$kartoni = $stmt->fetchAll();

// Odredi pobjednika za prikaz
$pobjednik_naziv = '';
$pobjednik_ime = '';
if ($utakmica['pobjednik_id']) {
    if ($utakmica['pobjednik_id'] == $utakmica['tim1_id']) {
        $pobjednik_naziv = $utakmica['tim1_naziv'];
        $pobjednik_ime = 'tim1';
    } elseif ($utakmica['pobjednik_id'] == $utakmica['tim2_id']) {
        $pobjednik_naziv = $utakmica['tim2_naziv'];
        $pobjednik_ime = 'tim2';
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $utakmica['tim1_naziv']; ?> vs <?php echo $utakmica['tim2_naziv']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .match-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .match-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .match-phase {
            background: rgba(255,255,255,0.2);
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .score-big {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin: 30px 0;
        }
        
        .team-box {
            text-align: center;
            min-width: 200px;
            padding: 20px;
            border-radius: 12px;
            transition: all 0.3s;
        }
        
        .team-box.winner {
            background: rgba(39, 174, 96, 0.2);
            border: 2px solid #27ae60;
        }
        
        .team-box h2 {
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .score {
            font-size: 72px;
            font-weight: bold;
            color: #f1c40f;
        }
        
        .vs-big {
            font-size: 36px;
            color: #ecf0f1;
            font-weight: 300;
        }
        
        .winner-badge {
            display: inline-block;
            background: #27ae60;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 10px;
        }
        
        .match-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            font-size: 16px;
        }
        
        .match-info i {
            margin-right: 8px;
        }
        
        .stats-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stats-section h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ecf0f1;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .stat-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-left: 4px solid;
        }
        
        .stat-item.gol {
            border-left-color: #27ae60;
        }
        
        .stat-item.zuti {
            border-left-color: #f1c40f;
        }
        
        .stat-item.crveni {
            border-left-color: #e74c3c;
        }
        
        .stat-minuta {
            background: #3498db;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            min-width: 60px;
            text-align: center;
        }
        
        .stat-igrac {
            flex-grow: 1;
        }
        
        .stat-igrac-naziv {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .stat-igrac-tim {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .stat-ikona {
            width: 30px;
            text-align: center;
            font-size: 18px;
        }
        
        .team-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .summary-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .summary-card h4 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .summary-broj {
            font-size: 48px;
            font-weight: bold;
            color: #3498db;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            background: #95a5a6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .back-btn:hover {
            background: #7f8c8d;
        }
        
        .edit-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            background: #e67e22;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .edit-btn:hover {
            background: #d35400;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .score-big {
                flex-direction: column;
                gap: 20px;
            }
            
            .team-box h2 {
                font-size: 22px;
            }
            
            .score {
                font-size: 48px;
            }
            
            .vs-big {
                font-size: 24px;
            }
            
            .match-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .team-summary {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-futbol"></i> Detalji utakmice</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
                <a href="igraci.php"><i class="fas fa-user-friends"></i> Igrači</a>
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php"><i class="fas fa-sitemap"></i> Bracket</a>
            </nav>
        </header>

        <main>
            <div class="match-header">
                <div class="match-phase"><?php echo $utakmica['faza']; ?></div>
                
                <div class="score-big">
                    <div class="team-box <?php echo ($pobjednik_ime == 'tim1') ? 'winner' : ''; ?>">
                        <h2><?php echo $utakmica['tim1_naziv']; ?></h2>
                        <div class="score"><?php echo $utakmica['golovi_tim1']; ?></div>
                        <?php if ($pobjednik_ime == 'tim1'): ?>
                        <div class="winner-badge"><i class="fas fa-trophy"></i> Pobjednik</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="vs-big">:</div>
                    
                    <div class="team-box <?php echo ($pobjednik_ime == 'tim2') ? 'winner' : ''; ?>">
                        <h2><?php echo $utakmica['tim2_naziv']; ?></h2>
                        <div class="score"><?php echo $utakmica['golovi_tim2']; ?></div>
                        <?php if ($pobjednik_ime == 'tim2'): ?>
                        <div class="winner-badge"><i class="fas fa-trophy"></i> Pobjednik</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="match-info">
                    <span><i class="far fa-calendar"></i> <?php echo date('d.m.Y.', strtotime($utakmica['datum'])); ?></span>
                    <span><i class="far fa-clock"></i> <?php echo date('H:i', strtotime($utakmica['datum'])); ?></span>
                    <span>
                        <?php if ($utakmica['zavrsena']): ?>
                            <i class="fas fa-check-circle" style="color: #27ae60;"></i> Završeno
                        <?php else: ?>
                            <i class="fas fa-hourglass-half" style="color: #f39c12;"></i> Nadolazeće
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            
            <?php if ($utakmica['zavrsena']): ?>
            
            <!-- GOLOVI -->
            <div class="stats-section">
                <h3><i class="fas fa-futbol"></i> Strijelci (<?php echo count($golovi); ?> golova)</h3>
                
                <?php if (count($golovi) > 0): ?>
                <div class="stats-grid">
                    <?php foreach ($golovi as $gol): ?>
                    <div class="stat-item gol">
                        <div class="stat-minuta"><?php echo $gol['minuta']; ?>'</div>
                        <div class="stat-igrac">
                            <div class="stat-igrac-naziv"><?php echo $gol['ime'] . ' ' . $gol['prezime']; ?></div>
                            <div class="stat-igrac-tim"><?php echo $gol['tim_naziv']; ?> (<?php echo $gol['broj_dresa']; ?>)</div>
                        </div>
                        <div class="stat-ikona">
                            <i class="fas fa-futbol" style="color: #27ae60;"></i>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-futbol fa-3x" style="opacity: 0.5;"></i>
                    <p>Nema zabilježenih golova</p>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- KARTONI -->
            <div class="stats-section">
                <h3><i class="fas fa-card"></i> Kartoni (<?php echo count($kartoni); ?>)</h3>
                
                <?php if (count($kartoni) > 0): ?>
                <div class="stats-grid">
                    <?php foreach ($kartoni as $karton): ?>
                    <div class="stat-item <?php echo strtolower($karton['vrsta']); ?>">
                        <div class="stat-minuta"><?php echo $karton['minuta']; ?>'</div>
                        <div class="stat-igrac">
                            <div class="stat-igrac-naziv"><?php echo $karton['ime'] . ' ' . $karton['prezime']; ?></div>
                            <div class="stat-igrac-tim"><?php echo $karton['tim_naziv']; ?> (<?php echo $karton['broj_dresa']; ?>)</div>
                        </div>
                        <div class="stat-ikona">
                            <?php if ($karton['vrsta'] == 'Žuti'): ?>
                                <i class="fas fa-square" style="color: #f1c40f;"></i>
                            <?php else: ?>
                                <i class="fas fa-square" style="color: #e74c3c;"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-card fa-3x" style="opacity: 0.5;"></i>
                    <p>Nema zabilježenih kartona</p>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- SAŽETAK -->
            <div class="stats-section">
                <h3><i class="fas fa-chart-pie"></i> Sažetak utakmice</h3>
                
                <div class="team-summary">
                    <div class="summary-card <?php echo ($pobjednik_ime == 'tim1') ? 'winner' : ''; ?>" style="<?php echo ($pobjednik_ime == 'tim1') ? 'border: 2px solid #27ae60;' : ''; ?>">
                        <h4><?php echo $utakmica['tim1_naziv']; ?></h4>
                        <div class="summary-broj"><?php echo $utakmica['golovi_tim1']; ?></div>
                        <p>Golova</p>
                        <p>Trener: <?php echo $utakmica['trener1_ime'] . ' ' . $utakmica['trener1_prezime']; ?></p>
                    </div>
                    
                    <div class="summary-card <?php echo ($pobjednik_ime == 'tim2') ? 'winner' : ''; ?>" style="<?php echo ($pobjednik_ime == 'tim2') ? 'border: 2px solid #27ae60;' : ''; ?>">
                        <h4><?php echo $utakmica['tim2_naziv']; ?></h4>
                        <div class="summary-broj"><?php echo $utakmica['golovi_tim2']; ?></div>
                        <p>Golova</p>
                        <p>Trener: <?php echo $utakmica['trener2_ime'] . ' ' . $utakmica['trener2_prezime']; ?></p>
                    </div>
                </div>
                
                <?php
                $ukupno_golova = count($golovi);
                $ukupno_kartona = count($kartoni);
                $zuti_kartoni = 0;
                $crveni_kartoni = 0;
                
                foreach ($kartoni as $k) {
                    if ($k['vrsta'] == 'Žuti') $zuti_kartoni++;
                    else $crveni_kartoni++;
                }
                ?>
                
                <div style="margin-top: 20px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                    <div class="summary-card" style="background: #e8f4fc;">
                        <h4>Ukupno golova</h4>
                        <div class="summary-broj"><?php echo $ukupno_golova; ?></div>
                    </div>
                    <div class="summary-card" style="background: #fef9e7;">
                        <h4>Žuti kartoni</h4>
                        <div class="summary-broj" style="color: #f1c40f;"><?php echo $zuti_kartoni; ?></div>
                    </div>
                    <div class="summary-card" style="background: #fdedec;">
                        <h4>Crveni kartoni</h4>
                        <div class="summary-broj" style="color: #e74c3c;"><?php echo $crveni_kartoni; ?></div>
                    </div>
                </div>
                
                <!-- PRIKAZ POBJEDNIKA -->
                <?php if ($pobjednik_naziv): ?>
                <div style="margin-top: 20px; text-align: center; padding: 15px; background: #27ae60; color: white; border-radius: 8px;">
                    <i class="fas fa-trophy"></i> <strong>Pobjednik utakmice: <?php echo $pobjednik_naziv; ?></strong>
                    <?php if ($utakmica['golovi_tim1'] == $utakmica['golovi_tim2']): ?>
                    <span style="display: block; font-size: 12px; margin-top: 5px;">
                        (Nakon produžetaka / jedanaesteraca)
                    </span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <?php else: ?>
            <!-- UTAKMICA JOŠ NIJE ODRŽANA -->
            <div class="stats-section" style="text-align: center; padding: 60px;">
                <i class="fas fa-clock fa-4x" style="color: #f39c12; margin-bottom: 20px;"></i>
                <h2>Utakmica još nije odigrana</h2>
                <p>Utakmica je zakazana za <?php echo date('d.m.Y. \u\ H:i', strtotime($utakmica['datum'])); ?></p>
                
                <?php if (isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin'): ?>
                <a href="unos_utakmice.php?id=<?php echo $utakmica_id; ?>" class="back-btn" style="background: #27ae60; margin-top: 20px;">
                    <i class="fas fa-futbol"></i> Unesi rezultat
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <!-- POVRATAK I UREĐIVANJE -->
            <div class="action-buttons">
                <a href="utakmice.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Povratak na popis utakmica
                </a>
                <a href="bracket.php" class="back-btn" style="background: #3498db;">
                    <i class="fas fa-sitemap"></i> Bracket prikaz
                </a>
                <?php if (isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin'): ?>
                <a href="uredi_utakmicu.php?id=<?php echo $utakmica_id; ?>" class="edit-btn">
                    <i class="fas fa-edit"></i> Uredi utakmicu
                </a>
                <?php endif; ?>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
</body>
</html>