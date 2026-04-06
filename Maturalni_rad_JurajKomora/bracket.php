<?php
session_start();
require_once 'config/database.php';

// Funkcija za dobivanje utakmica po fazi
function getMatchesByPhase($conn, $faza) {
    $stmt = $conn->prepare("
        SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv 
        FROM Utakmica u 
        LEFT JOIN Tim t1 ON u.tim1_id = t1.id 
        LEFT JOIN Tim t2 ON u.tim2_id = t2.id 
        WHERE u.faza = ? 
        ORDER BY u.datum ASC
    ");
    $stmt->execute([$faza]);
    return $stmt->fetchAll();
}

// Funkcija za određivanje pobjednika - SADA KORISTI pobjednik_id
function determineWinner($match) {
    if (!$match['zavrsena']) return null;
    
    // Prvo provjeri direktno spremljenog pobjednika (za penale i produžetke)
    if (!empty($match['pobjednik_id'])) {
        if ($match['pobjednik_id'] == $match['tim1_id']) return 'tim1';
        if ($match['pobjednik_id'] == $match['tim2_id']) return 'tim2';
    }
    
    // Inače gledaj golove
    if ($match['golovi_tim1'] > $match['golovi_tim2']) return 'tim1';
    if ($match['golovi_tim2'] > $match['golovi_tim1']) return 'tim2';
    
    return 'draw';
}

// Funkcija za prikaz rezultata (uključujući penale)
function displayScore($match, $tim) {
    if (!$match['zavrsena']) return '';
    
    $score = ($tim == 'tim1') ? $match['golovi_tim1'] : $match['golovi_tim2'];
    $penali_tim1 = isset($_SESSION['penali_' . $match['id']]['tim1']) ? $_SESSION['penali_' . $match['id']]['tim1'] : null;
    $penali_tim2 = isset($_SESSION['penali_' . $match['id']]['tim2']) ? $_SESSION['penali_' . $match['id']]['tim2'] : null;
    
    // Ako je rezultat izjednačen i imamo penale
    if ($match['golovi_tim1'] == $match['golovi_tim2'] && $penali_tim1 !== null && $penali_tim2 !== null) {
        if ($tim == 'tim1') {
            return $score . ' (' . $penali_tim1 . ')';
        } else {
            return $score . ' (' . $penali_tim2 . ')';
        }
    }
    
    return $score;
}

// Dohvati ukupan broj timova
$stmt = $conn->query("SELECT COUNT(*) as total FROM Tim");
$tim_count = $stmt->fetch();
$ukupno_timova = $tim_count['total'];

// Odredi početnu fazu na temelju broja timova
$pocetna_faza = 'Finale';
if ($ukupno_timova >= 4) $pocetna_faza = 'Polufinale';
if ($ukupno_timova >= 8) $pocetna_faza = 'Četvrtfinale';
if ($ukupno_timova >= 16) $pocetna_faza = 'Osmina';
if ($ukupno_timova >= 32) $pocetna_faza = 'Šesnaestina';

// Dohvati pobjednika finala
$finale_matches = getMatchesByPhase($conn, 'Finale');
$champion = null;
foreach ($finale_matches as $match) {
    if ($match['zavrsena']) {
        $winner = determineWinner($match);
        if ($winner == 'tim1') $champion = $match['tim1_naziv'];
        elseif ($winner == 'tim2') $champion = $match['tim2_naziv'];
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knockout Bracket - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #1a2a3a 0%, #0f1a24 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        header {
            background: linear-gradient(135deg, #2c3e50, #1a2a3a);
            color: white;
            padding: 25px 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        header h1 {
            font-size: 28px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        nav {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 25px;
            background: rgba(255,255,255,0.1);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        
        nav a:hover {
            background: rgba(255,255,255,0.25);
            transform: translateY(-2px);
        }
        
        nav a.active {
            background: #e74c3c;
        }
        
        /* Info panel */
        .tournament-info {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 25px 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .tournament-info h2 {
            font-size: 24px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .tournament-stats {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        
        .tournament-stat {
            background: rgba(255,255,255,0.15);
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            backdrop-filter: blur(5px);
        }
        
        /* Bracket container */
        .bracket-container {
            overflow-x: auto;
            padding: 20px 0 40px;
            background: rgba(0,0,0,0.2);
            border-radius: 20px;
            margin-bottom: 30px;
        }
        
        .tournament-bracket {
            display: flex;
            min-width: 1100px;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        
        /* Round */
        .round {
            flex: 1;
            min-width: 180px;
            background: rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 15px 10px;
            backdrop-filter: blur(10px);
        }
        
        .round-header {
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            background: linear-gradient(135deg, #e67e22, #d35400);
            border-radius: 12px;
            color: white;
            font-weight: bold;
        }
        
        .round-header h3 {
            font-size: 16px;
            margin-bottom: 4px;
        }
        
        .round-header small {
            font-size: 11px;
            opacity: 0.9;
        }
        
        /* Matchup */
        .matchup {
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
            margin: 12px 8px;
            padding: 12px;
            position: relative;
            transition: all 0.3s;
            cursor: pointer;
            border-left: 4px solid;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .matchup:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        
        .matchup.winner {
            border-left-color: #27ae60;
            background: linear-gradient(135deg, #fff, #e8f5e9);
        }
        
        .matchup.loser {
            border-left-color: #e74c3c;
            opacity: 0.8;
        }
        
        .matchup.upcoming {
            border-left-color: #f39c12;
            background: #fff8e7;
        }
        
        .matchup.draw {
            border-left-color: #95a5a6;
        }
        
        .team {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 10px;
            border-radius: 8px;
            margin: 4px 0;
            transition: all 0.2s;
        }
        
        .team.winning-team {
            background: linear-gradient(135deg, #27ae60, #219653);
            color: white;
        }
        
        .team.winning-team .team-score {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        
        .team-name {
            font-weight: 600;
            font-size: 13px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 120px;
        }
        
        .team-score {
            background: #34495e;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
            min-width: 45px;
            text-align: center;
        }
        
        .penalty-indicator {
            font-size: 9px;
            opacity: 0.8;
            margin-left: 3px;
        }
        
        .matchup-info {
            font-size: 10px;
            color: #7f8c8d;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #eee;
            text-align: center;
        }
        
        .empty-matchup {
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            margin: 12px 8px;
            padding: 25px;
            text-align: center;
            color: rgba(255,255,255,0.6);
            font-style: italic;
            font-size: 12px;
            backdrop-filter: blur(5px);
        }
        
        /* Champion card */
        .champion-card {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            margin: 20px auto;
            max-width: 500px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        .champion-trophy {
            font-size: 60px;
            color: #ffd700;
            margin-bottom: 15px;
            text-shadow: 0 0 10px rgba(255,215,0,0.5);
        }
        
        .champion-card h3 {
            font-size: 28px;
            margin-bottom: 10px;
            color: white;
        }
        
        .champion-card p {
            font-size: 20px;
            font-weight: bold;
            color: white;
        }
        
        /* Bracket controls */
        .bracket-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .bracket-btn {
            padding: 12px 28px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .bracket-btn:hover {
            background: #34495e;
            transform: translateY(-2px);
        }
        
        .bracket-btn.active {
            background: #e74c3c;
        }
        
        /* Legend */
        .bracket-info {
            background: rgba(255,255,255,0.95);
            padding: 20px 25px;
            border-radius: 16px;
            margin-top: 20px;
        }
        
        .bracket-info h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .legend-items {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }
        
        /* Live events */
        .live-events {
            background: rgba(255,255,255,0.95);
            border-radius: 16px;
            padding: 25px;
            margin-top: 30px;
        }
        
        .live-events h3 {
            color: #e74c3c;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .live-match {
            background: #fef9e7;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #e74c3c;
            margin-bottom: 15px;
        }
        
        .live-match .teams {
            font-size: 18px;
            font-weight: bold;
        }
        
        .live-badge {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-left: 10px;
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .tournament-bracket {
                min-width: 900px;
            }
            
            .team-name {
                font-size: 11px;
                max-width: 90px;
            }
        }
        
        @media (max-width: 768px) {
            .bracket-container {
                overflow-x: auto;
            }
            
            .bracket-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .bracket-btn {
                width: 100%;
                justify-content: center;
            }
            
            .legend-items {
                flex-direction: column;
                gap: 10px;
            }
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: rgba(255,255,255,0.6);
            border-top: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-sitemap"></i> Knockout Bracket</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
                <a href="igraci.php"><i class="fas fa-user-friends"></i> Igrači</a>
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php" class="active"><i class="fas fa-sitemap"></i> Bracket</a>
                <?php if (isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin'): ?>
                <a href="dodaj_tim.php" style="background: #27ae60;"><i class="fas fa-plus"></i> Dodaj Tim</a>
                <a href="unos_utakmice.php" style="background: #e67e22;"><i class="fas fa-futbol"></i> Unesi utakmicu</a>
                <?php endif; ?>
                <?php if (isset($_SESSION['korisnik_id'])): ?>
                <span style="margin-left: auto; padding: 8px 15px; background: #34495e; border-radius: 25px;">
                    <i class="fas fa-user"></i> <?php echo $_SESSION['ime']; ?>
                    <?php if ($_SESSION['uloga'] == 'admin'): ?><span style="color: #f1c40f;"> (Admin)</span><?php endif; ?>
                </span>
                <a href="logout.php" style="background: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Odjava</a>
                <?php else: ?>
                <a href="login.php" style="margin-left: auto; background: #27ae60;"><i class="fas fa-sign-in-alt"></i> Prijava</a>
                <a href="registracija.php" style="background: #3498db;"><i class="fas fa-user-plus"></i> Registracija</a>
                <?php endif; ?>
            </nav>
        </header>

        <main>
            <div class="tournament-info">
                <h2><i class="fas fa-info-circle"></i> <?php echo date('Y'); ?> - Malonogometni turnir Tehnička škola Daruvar</h2>
                <div class="tournament-stats">
                    <div class="tournament-stat"><i class="fas fa-flag-checkered"></i> Početna faza: <?php echo $pocetna_faza; ?></div>
                    <div class="tournament-stat"><i class="fas fa-users"></i> Ukupno timova: <?php echo $ukupno_timova; ?></div>
                    <div class="tournament-stat"><i class="fas fa-futbol"></i> Utakmica: <?php echo $conn->query("SELECT COUNT(*) FROM Utakmica")->fetchColumn(); ?></div>
                    <div class="tournament-stat"><i class="fas fa-trophy"></i> Završeno: <?php echo $conn->query("SELECT COUNT(*) FROM Utakmica WHERE zavrsena = 1")->fetchColumn(); ?></div>
                </div>
            </div>

            <div class="bracket-controls">
                <button class="bracket-btn active" onclick="showBracket('full')"><i class="fas fa-eye"></i> Puni prikaz</button>
                <button class="bracket-btn" onclick="showBracket('live')"><i class="fas fa-play-circle"></i> Live događaji</button>
                <button class="bracket-btn" onclick="showBracket('results')"><i class="fas fa-trophy"></i> Rezultati</button>
            </div>

            <div id="fullBracket" class="bracket-container">
                <div class="tournament-bracket">
                    <?php
                    $faze = ['Šesnaestina', 'Osmina', 'Četvrtfinale', 'Polufinale', 'Finale'];
                    $faze_nazivi = [
                        'Šesnaestina' => 'ŠESNAESTINA FINALA',
                        'Osmina' => 'OSMINA FINALA',
                        'Četvrtfinale' => 'ČETVRTFINALE',
                        'Polufinale' => 'POLUFINALE',
                        'Finale' => 'FINALE'
                    ];
                    
                    foreach ($faze as $faza):
                        $matches = getMatchesByPhase($conn, $faza);
                    ?>
                    <div class="round">
                        <div class="round-header">
                            <h3><?php echo $faze_nazivi[$faza]; ?></h3>
                            <small><?php echo count($matches); ?> utakmica</small>
                        </div>
                        <?php if (count($matches) > 0): ?>
                            <?php foreach ($matches as $match): 
                                $winner = determineWinner($match);
                                $match_class = $match['zavrsena'] ? ($winner ? 'winner' : 'draw') : 'upcoming';
                                $penali_tim1 = isset($_SESSION['penali_' . $match['id']]['tim1']) ? $_SESSION['penali_' . $match['id']]['tim1'] : null;
                                $penali_tim2 = isset($_SESSION['penali_' . $match['id']]['tim2']) ? $_SESSION['penali_' . $match['id']]['tim2'] : null;
                                $ima_penala = ($match['golovi_tim1'] == $match['golovi_tim2'] && $penali_tim1 !== null && $penali_tim2 !== null);
                            ?>
                            <div class="matchup <?php echo $match_class; ?>" onclick="window.location='utakmica_detail.php?id=<?php echo $match['id']; ?>'">
                                <div class="team <?php echo $winner == 'tim1' ? 'winning-team' : ''; ?>">
                                    <span class="team-name"><?php echo $match['tim1_naziv'] ?? '?'; ?></span>
                                    <span class="team-score">
                                        <?php echo displayScore($match, 'tim1'); ?>
                                        <?php if ($ima_penala && $winner == 'tim1'): ?>
                                        <span class="penalty-indicator"><i class="fas fa-futbol"></i></span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="team <?php echo $winner == 'tim2' ? 'winning-team' : ''; ?>">
                                    <span class="team-name"><?php echo $match['tim2_naziv'] ?? '?'; ?></span>
                                    <span class="team-score">
                                        <?php echo displayScore($match, 'tim2'); ?>
                                        <?php if ($ima_penala && $winner == 'tim2'): ?>
                                        <span class="penalty-indicator"><i class="fas fa-futbol"></i></span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="matchup-info">
                                    <?php if ($match['datum']): ?>
                                    <i class="far fa-calendar-alt"></i> <?php echo date('d.m.', strtotime($match['datum'])); ?>
                                    <?php endif; ?>
                                    <?php if ($ima_penala): ?>
                                    <span style="display: block; margin-top: 4px;">
                                        <i class="fas fa-futbol"></i> Penali: <?php echo $penali_tim1; ?>:<?php echo $penali_tim2; ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-matchup">
                                <i class="fas fa-hourglass-half"></i><br>
                                Čeka se ždrijeb
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($champion): ?>
                <div class="champion-card">
                    <div class="champion-trophy"><i class="fas fa-trophy"></i></div>
                    <h3>POBJEDNIK TURNIRA <?php echo date('Y'); ?></h3>
                    <p><?php echo $champion; ?></p>
                </div>
                <?php endif; ?>
            </div>

            <div id="liveEvents" class="live-events" style="display: none;">
                <h3><i class="fas fa-play-circle"></i> Live događaji</h3>
                <?php
                $today = date('Y-m-d');
                $stmt = $conn->prepare("
                    SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv 
                    FROM Utakmica u 
                    JOIN Tim t1 ON u.tim1_id = t1.id 
                    JOIN Tim t2 ON u.tim2_id = t2.id 
                    WHERE DATE(u.datum) = ? AND u.zavrsena = 0
                    ORDER BY u.datum ASC
                ");
                $stmt->execute([$today]);
                $liveMatches = $stmt->fetchAll();
                
                if (count($liveMatches) > 0):
                    foreach ($liveMatches as $match):
                ?>
                <div class="live-match" onclick="window.location='utakmica_detail.php?id=<?php echo $match['id']; ?>'" style="cursor: pointer;">
                    <div class="teams">
                        <?php echo $match['tim1_naziv']; ?> <span class="live-badge">LIVE</span> vs <?php echo $match['tim2_naziv']; ?>
                    </div>
                    <div class="match-info">
                        <i class="far fa-clock"></i> Danas u <?php echo date('H:i', strtotime($match['datum'])); ?>
                        <span class="phase"><?php echo $match['faza']; ?></span>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <p style="text-align: center; padding: 40px;"><i class="fas fa-info-circle"></i> Trenutno nema live utakmica</p>
                <?php endif; ?>
            </div>

            <div class="bracket-info">
                <h3><i class="fas fa-info-circle"></i> Legenda</h3>
                <div class="legend-items">
                    <div class="legend-item"><div class="legend-color" style="background: #27ae60;"></div><span>Pobjednik utakmice</span></div>
                    <div class="legend-item"><div class="legend-color" style="background: #e74c3c;"></div><span>Gubitnik utakmice</span></div>
                    <div class="legend-item"><div class="legend-color" style="background: #f39c12;"></div><span>Nadolazeća utakmica</span></div>
                    <div class="legend-item"><div class="legend-color" style="background: #95a5a6;"></div><span>Neriješeno (potrebni penali)</span></div>
                    <div class="legend-item"><div class="legend-color" style="background: #e74c3c; border-radius: 50%; width: 12px; height: 12px;"></div><span>Klikom na utakmicu vidi detalje</span></div>
                    <div class="legend-item"><i class="fas fa-futbol" style="color: #27ae60;"></i><span>Odlučeno na penale</span></div>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Tehnička škola Daruvar - Malonogometni turnir | Izradio: Juraj Komora</p>
        </footer>
    </div>

    <script>
        function showBracket(type) {
            document.querySelectorAll('.bracket-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            const fullBracket = document.getElementById('fullBracket');
            const liveEvents = document.getElementById('liveEvents');
            
            if (type === 'full') {
                fullBracket.style.display = 'block';
                liveEvents.style.display = 'none';
            } else if (type === 'live') {
                fullBracket.style.display = 'none';
                liveEvents.style.display = 'block';
            } else if (type === 'results') {
                fullBracket.style.display = 'block';
                liveEvents.style.display = 'none';
                document.querySelectorAll('.matchup').forEach(match => {
                    if (!match.classList.contains('winner') && !match.classList.contains('loser') && !match.classList.contains('draw')) {
                        match.style.display = 'none';
                    } else {
                        match.style.display = 'block';
                    }
                });
            }
        }
        
        setInterval(() => {
            const activeTab = document.querySelector('.bracket-btn.active').textContent;
            if (activeTab.includes('Live')) {
                location.reload();
            }
        }, 30000);
    </script>
</body>
</html>