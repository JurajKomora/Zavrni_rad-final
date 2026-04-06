<?php
session_start();
require_once 'config/database.php';
require_once 'admin_check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Spremi osnovne podatke o utakmici
    $tim1_id = $_POST['tim1_id'];
    $tim2_id = $_POST['tim2_id'];
    $faza = $_POST['faza'];
    $datum = $_POST['datum'];
    $vrijeme = $_POST['vrijeme'];
    $pobjednik_id = $_POST['pobjednik_id']; // DODANO
    
    $datum_vrijeme = $datum . ' ' . $vrijeme . ':00';
    
    // 2. Spremi utakmicu (DODAN pobjednik_id)
    $stmt = $conn->prepare("
        INSERT INTO Utakmica (tim1_id, tim2_id, faza, datum, golovi_tim1, golovi_tim2, pobjednik_id, zavrsena) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 1)
    ");
    
    $golovi_tim1 = $_POST['golovi_tim1'];
    $golovi_tim2 = $_POST['golovi_tim2'];
    
    $stmt->execute([$tim1_id, $tim2_id, $faza, $datum_vrijeme, $golovi_tim1, $golovi_tim2, $pobjednik_id]);
    $utakmica_id = $conn->lastInsertId();
    
    // 3. Ažuriraj statistiku timova (pobjede/porazi) - SADA KORISTIMO pobjednik_id
    if ($pobjednik_id == $tim1_id) {
        // Tim 1 pobjeda, Tim 2 poraz
        $stmt = $conn->prepare("UPDATE Tim SET broj_pobjeda = broj_pobjeda + 1 WHERE id = ?");
        $stmt->execute([$tim1_id]);
        
        $stmt = $conn->prepare("UPDATE Tim SET broj_poraza = broj_poraza + 1 WHERE id = ?");
        $stmt->execute([$tim2_id]);
    } elseif ($pobjednik_id == $tim2_id) {
        // Tim 2 pobjeda, Tim 1 poraz
        $stmt = $conn->prepare("UPDATE Tim SET broj_pobjeda = broj_pobjeda + 1 WHERE id = ?");
        $stmt->execute([$tim2_id]);
        
        $stmt = $conn->prepare("UPDATE Tim SET broj_poraza = broj_poraza + 1 WHERE id = ?");
        $stmt->execute([$tim1_id]);
    }
    
    // 4. Spremi golove
    if (isset($_POST['golovi']) && is_array($_POST['golovi'])) {
        foreach ($_POST['golovi'] as $gol) {
            if (!empty($gol['igrac_id']) && !empty($gol['minuta'])) {
                $stmt = $conn->prepare("INSERT INTO Gol (igrac_id, utakmica_id, minuta) VALUES (?, ?, ?)");
                $stmt->execute([$gol['igrac_id'], $utakmica_id, $gol['minuta']]);
            }
        }
    }
    
    // 5. Spremi kartone
    if (isset($_POST['kartoni']) && is_array($_POST['kartoni'])) {
        foreach ($_POST['kartoni'] as $karton) {
            if (!empty($karton['igrac_id']) && !empty($karton['minuta']) && !empty($karton['vrsta'])) {
                $stmt = $conn->prepare("INSERT INTO Karton (igrac_id, utakmica_id, vrsta, minuta) VALUES (?, ?, ?, ?)");
                $stmt->execute([$karton['igrac_id'], $utakmica_id, $karton['vrsta'], $karton['minuta']]);
            }
        }
    }
    
    header("Location: pregled_utakmice.php?id=" . $utakmica_id . "&success=1");
    exit();
}

// Dohvati sve timove za dropdown
$stmt = $conn->query("SELECT id, naziv FROM Tim ORDER BY naziv");
$timovi = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unos utakmice - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .unos-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .form-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 5px solid #3498db;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .section-header i {
            font-size: 24px;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: bold;
        }
        
        .team-selectors {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 30px;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .team-selector {
            text-align: center;
        }
        
        .team-selector label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .team-selector select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .vs-circle {
            width: 60px;
            height: 60px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }
        
        .score-input {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin: 40px 0;
            padding: 30px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            border-radius: 15px;
            color: white;
        }
        
        .score-box {
            text-align: center;
            padding: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            min-width: 150px;
        }
        
        .score-box h3 {
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .score-box input {
            width: 80px;
            height: 60px;
            font-size: 36px;
            text-align: center;
            border: 3px solid #3498db;
            border-radius: 8px;
            font-weight: bold;
        }
        
        .score-separator {
            font-size: 48px;
            font-weight: bold;
            color: #f1c40f;
        }
        
        .winner-select {
            background: #fef9e7;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #f39c12;
        }
        
        .winner-select label {
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }
        
        .winner-select select {
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 2px solid #ddd;
            width: 100%;
            max-width: 300px;
        }
        
        .winner-select small {
            display: block;
            margin-top: 8px;
            color: #7f8c8d;
            font-size: 12px;
        }
        
        .stats-panel {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-group {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }
        
        .stat-group h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .stat-row {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }
        
        .add-stat-btn {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            margin-top: 10px;
        }
        
        .add-stat-btn:hover {
            background: #219653;
        }
        
        .remove-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .remove-btn:hover {
            background: #c0392b;
        }
        
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #ecf0f1;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #27ae60, #219653);
            color: white;
            padding: 15px 40px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.2s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }
        
        .cancel-btn {
            background: #95a5a6;
            color: white;
            padding: 15px 40px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .cancel-btn:hover {
            background: #7f8c8d;
        }
        
        .time-inputs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .team-selectors {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .vs-circle {
                margin: 0 auto;
            }
            
            .score-input {
                flex-direction: column;
                gap: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .submit-btn, .cancel-btn {
                width: 100%;
                justify-content: center;
            }
            
            .stat-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <script>
        let goloviCount = 0;
        let kartoniCount = 0;
        let igraciTim1 = [];
        let igraciTim2 = [];
        
        function loadIgraci(timId, timNumber) {
            if (!timId) return;
            
            fetch('get_igraci.php?tim_id=' + timId)
                .then(response => response.json())
                .then(data => {
                    if (timNumber === 1) {
                        igraciTim1 = data;
                    } else {
                        igraciTim2 = data;
                    }
                    
                    // Ažuriraj select elemente koji već postoje
                    updateAllSelects();
                });
        }
        
        function updateAllSelects() {
            // Ažuriraj sve select elemente za golove
            document.querySelectorAll('[id^="gol-igrac-"]').forEach(select => {
                const tim = select.dataset.tim;
                const currentValue = select.value;
                select.innerHTML = '<option value="">Odaberi igrača</option>';
                
                const igraci = tim === '1' ? igraciTim1 : igraciTim2;
                igraci.forEach(igrac => {
                    const option = document.createElement('option');
                    option.value = igrac.id;
                    option.textContent = `${igrac.ime} ${igrac.prezime} (${igrac.broj_dresa})`;
                    if (igrac.id == currentValue) option.selected = true;
                    select.appendChild(option);
                });
            });
            
            // Ažuriraj sve select elemente za kartone
            document.querySelectorAll('[id^="karton-igrac-"]').forEach(select => {
                const tim = select.dataset.tim;
                const currentValue = select.value;
                select.innerHTML = '<option value="">Odaberi igrača</option>';
                
                const igraci = tim === '1' ? igraciTim1 : igraciTim2;
                igraci.forEach(igrac => {
                    const option = document.createElement('option');
                    option.value = igrac.id;
                    option.textContent = `${igrac.ime} ${igrac.prezime} (${igrac.broj_dresa})`;
                    if (igrac.id == currentValue) option.selected = true;
                    select.appendChild(option);
                });
            });
        }
        
        function dodajGol(tim) {
            const container = document.getElementById('golovi-container');
            
            const div = document.createElement('div');
            div.className = 'stat-row';
            div.innerHTML = `
                <select id="gol-igrac-${goloviCount}" name="golovi[${goloviCount}][igrac_id]" data-tim="${tim}" required>
                    <option value="">Odaberi igrača</option>
                </select>
                <input type="number" name="golovi[${goloviCount}][minuta]" placeholder="Minuta" min="1" max="60" required>
                <button type="button" class="remove-btn" onclick="this.parentElement.remove()">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            container.appendChild(div);
            updateAllSelects();
            goloviCount++;
        }
        
        function dodajKarton(tim) {
            const container = document.getElementById('kartoni-container');
            
            const div = document.createElement('div');
            div.className = 'stat-row';
            div.innerHTML = `
                <select id="karton-igrac-${kartoniCount}" name="kartoni[${kartoniCount}][igrac_id]" data-tim="${tim}" required>
                    <option value="">Odaberi igrača</option>
                </select>
                <select name="kartoni[${kartoniCount}][vrsta]" required>
                    <option value="Žuti">Žuti</option>
                    <option value="Crveni">Crveni</option>
                </select>
                <input type="number" name="kartoni[${kartoniCount}][minuta]" placeholder="Minuta" min="1" max="60" required>
                <button type="button" class="remove-btn" onclick="this.parentElement.remove()">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            container.appendChild(div);
            updateAllSelects();
            kartoniCount++;
        }
        
        // Inicijalizacija pri učitavanju
        document.addEventListener('DOMContentLoaded', function() {
            // Dodaj event listenere za promjenu timova
            document.getElementById('tim1_id').addEventListener('change', function() {
                document.getElementById('tim1_naziv').textContent = this.options[this.selectedIndex].text;
                loadIgraci(this.value, 1);
            });
            
            document.getElementById('tim2_id').addEventListener('change', function() {
                document.getElementById('tim2_naziv').textContent = this.options[this.selectedIndex].text;
                loadIgraci(this.value, 2);
            });
            
            // Dodaj po jedan red za golove i kartone na početku
            setTimeout(() => {
                dodajGol(1);
                dodajGol(2);
                dodajKarton(1);
            }, 100);
        });
        
        // Funkcija za ažuriranje prikaza pobjednika
        function updateWinnerOptions() {
            const tim1Select = document.getElementById('tim1_id');
            const tim2Select = document.getElementById('tim2_id');
            const winnerSelect = document.getElementById('pobjednik_id');
            
            if (tim1Select.value && tim2Select.value) {
                winnerSelect.innerHTML = `
                    <option value="">-- Odaberi pobjednika --</option>
                    <option value="${tim1Select.value}">${tim1Select.options[tim1Select.selectedIndex].text}</option>
                    <option value="${tim2Select.value}">${tim2Select.options[tim2Select.selectedIndex].text}</option>
                `;
            }
        }
        
        // Dodaj event listener za promjenu timova
        document.getElementById('tim1_id').addEventListener('change', updateWinnerOptions);
        document.getElementById('tim2_id').addEventListener('change', updateWinnerOptions);
    </script>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-futbol"></i> Unos nove utakmice</h1>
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
            <div class="unos-container">
                <form method="POST" action="">
                    <!-- Sekcija 1: Osnovni podaci -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-info-circle"></i>
                            <div class="section-title">Osnovni podaci o utakmici</div>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-trophy"></i> Faza turnira:</label>
                            <select name="faza" required>
                                <option value="">-- Odaberi fazu --</option>
                                <option value="Šesnaestina">Šesnaestina finala</option>
                                <option value="Osmina">Osmina finala</option>
                                <option value="Četvrtfinale">Četvrtfinale</option>
                                <option value="Polufinale">Polufinale</option>
                                <option value="Finale">Finale</option>
                            </select>
                        </div>
                        
                        <div class="time-inputs">
                            <div class="form-group">
                                <label><i class="far fa-calendar"></i> Datum utakmice:</label>
                                <input type="date" name="datum" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label><i class="far fa-clock"></i> Vrijeme početka:</label>
                                <input type="time" name="vrijeme" required value="10:00">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sekcija 2: Odabir timova -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-users"></i>
                            <div class="section-title">Odabir timova</div>
                        </div>
                        
                        <div class="team-selectors">
                            <div class="team-selector">
                                <label for="tim1_id">Domaćin:</label>
                                <select id="tim1_id" name="tim1_id" required>
                                    <option value="">-- Odaberi tim --</option>
                                    <?php foreach($timovi as $tim): ?>
                                    <option value="<?php echo $tim['id']; ?>"><?php echo $tim['naziv']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="vs-circle">VS</div>
                            
                            <div class="team-selector">
                                <label for="tim2_id">Gost:</label>
                                <select id="tim2_id" name="tim2_id" required>
                                    <option value="">-- Odaberi tim --</option>
                                    <?php foreach($timovi as $tim): ?>
                                    <option value="<?php echo $tim['id']; ?>"><?php echo $tim['naziv']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sekcija 3: Rezultat -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-futbol"></i>
                            <div class="section-title">Konačni rezultat</div>
                        </div>
                        
                        <div class="score-input">
                            <div class="score-box">
                                <h3 id="tim1_naziv">Tim 1</h3>
                                <input type="number" name="golovi_tim1" value="0" min="0" max="50" required>
                            </div>
                            
                            <div class="score-separator">:</div>
                            
                            <div class="score-box">
                                <h3 id="tim2_naziv">Tim 2</h3>
                                <input type="number" name="golovi_tim2" value="0" min="0" max="50" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sekcija 4: Pobjednik (DODANO) -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-trophy"></i>
                            <div class="section-title">Pobjednik utakmice</div>
                        </div>
                        
                        <div class="winner-select">
                            <label><strong>Odaberite pobjednika:</strong></label>
                            <select name="pobjednik_id" id="pobjednik_id" required>
                                <option value="">-- Prvo odaberite timove --</option>
                            </select>
                            <small><i class="fas fa-info-circle"></i> Ako je bilo produžetaka ili penala, ovdje označite tko je prošao dalje</small>
                        </div>
                    </div>
                    
                    <!-- Sekcija 5: Detalji utakmice -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-clipboard-list"></i>
                            <div class="section-title">Detalji utakmice</div>
                        </div>
                        
                        <div class="stats-panel">
                            <!-- Golovi -->
                            <div class="stat-group">
                                <h4><i class="fas fa-futbol"></i> Golovi</h4>
                                <div id="golovi-container"></div>
                                <div style="display: flex; gap: 10px; margin-top: 15px;">
                                    <button type="button" class="add-stat-btn" onclick="dodajGol(1)">
                                        <i class="fas fa-plus"></i> Gol za domaćina
                                    </button>
                                    <button type="button" class="add-stat-btn" onclick="dodajGol(2)">
                                        <i class="fas fa-plus"></i> Gol za gosta
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Kartoni -->
                            <div class="stat-group">
                                <h4><i class="fas fa-card"></i> Kartoni</h4>
                                <div id="kartoni-container"></div>
                                <div style="display: flex; gap: 10px; margin-top: 15px;">
                                    <button type="button" class="add-stat-btn" onclick="dodajKarton(1)">
                                        <i class="fas fa-plus"></i> Karton za domaćina
                                    </button>
                                    <button type="button" class="add-stat-btn" onclick="dodajKarton(2)">
                                        <i class="fas fa-plus"></i> Karton za gosta
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group" style="margin-top: 30px;">
                            <label><i class="fas fa-sticky-note"></i> Komentar uz utakmicu (opcionalno):</label>
                            <textarea name="komentar" rows="3" placeholder="Kratki opis utakmice, zanimljivosti..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Sekcija 6: Akcije -->
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Spremi utakmicu
                        </button>
                        <a href="utakmice.php" class="cancel-btn">
                            <i class="fas fa-times"></i> Odustani
                        </a>
                    </div>
                </form>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
</body>
</html>