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
    SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv,
           t1.trener_ime as trener1_ime, t1.trener_prezime as trener1_prezime,
           t2.trener_ime as trener2_ime, t2.trener_prezime as trener2_prezime
    FROM Utakmica u 
    JOIN Tim t1 ON u.tim1_id = t1.id 
    JOIN Tim t2 ON u.tim2_id = t2.id 
    WHERE u.id = ?
");
$stmt->execute([$utakmica_id]);
$utakmica = $stmt->fetch();

// Dohvati golove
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

// Dohvati kartone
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
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pregled utakmice - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .match-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .teams-display {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin: 30px 0;
        }
        
        .team-card {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 10px;
            min-width: 200px;
            text-align: center;
        }
        
        .team-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .team-coach {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .score-display {
            font-size: 72px;
            font-weight: bold;
            color: #f1c40f;
        }
        
        .match-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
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
            border-left: 4px solid #3498db;
        }
        
        .stat-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .player-name {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .minute-badge {
            background: #3498db;
            color: white;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
        
        .team-badge {
            background: #95a5a6;
            color: white;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
        
        .karton-badge {
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .karton-badge.zuti {
            background: #f1c40f;
            color: #333;
        }
        
        .karton-badge.crveni {
            background: #e74c3c;
            color: white;
        }
        
        .actions {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #ecf0f1;
        }
        
        .btn-edit {
            background: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 16px;
        }
        
        .btn-edit:hover {
            background: #2980b9;
        }
        
        @media (max-width: 768px) {
            .teams-display {
                flex-direction: column;
                gap: 20px;
            }
            
            .score-display {
                font-size: 48px;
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
            <h1><i class="fas fa-eye"></i> Pregled utakmice</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
                
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php"><i class="fas fa-chart-bar"></i> bracket</a>
                
                <a href="igraci.php"><i class="fas fa-user-friends"></i> Lista igrača</a>
        </header>

        <main>
            <?php if (isset($_GET['success'])): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> Utakmica je uspješno spremljena!
            </div>
            <?php endif; ?>
            
            <div class="match-header">
                <h2><?php echo $utakmica['faza']; ?> finala</h2>
                
                <div class="teams-display">
                    <div class="team-card">
                        <div class="team-name"><?php echo $utakmica['tim1_naziv']; ?></div>
                        <div class="team-coach">
                            Trener: <?php echo $utakmica['trener1_ime'] . ' ' . $utakmica['trener1_prezime']; ?>
                        </div>
                    </div>
                    
                    <div class="score-display">
                        <?php echo $utakmica['golovi_tim1']; ?> : <?php echo $utakmica['golovi_tim2']; ?>
                    </div>
                    
                    <div class="team-card">
                        <div class="team-name"><?php echo $utakmica['tim2_naziv']; ?></div>
                        <div class="team-coach">
                            Trener: <?php echo $utakmica['trener2_ime'] . ' ' . $utakmica['trener2_prezime']; ?>
                        </div>
                    </div>
                </div>
                
                <div class="match-info">
                    <div class="info-item">
                        <i class="far fa-calendar"></i>
                        <span><?php echo date('d.m.Y.', strtotime($utakmica['datum'])); ?></span>
                    </div>
                    <div class="info-item">
                        <i class="far fa-clock"></i>
                        <span><?php echo date('H:i', strtotime($utakmica['datum'])); ?></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-trophy"></i>
                        <span><?php echo $utakmica['faza']; ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Sekcija za golove -->
            <div class="stats-section">
                <h3><i class="fas fa-futbol"></i> Golovi</h3>
                
                <?php if (count($golovi) > 0): ?>
                <div class="stats-grid">
                    <?php foreach ($golovi as $gol): ?>
                    <div class="stat-item">
                        <div class="stat-item-header">
                            <div class="player-name">
                                <?php echo $gol['ime'] . ' ' . $gol['prezime']; ?>
                                <span class="team-badge"><?php echo $gol['tim_naziv']; ?></span>
                            </div>
                            <div