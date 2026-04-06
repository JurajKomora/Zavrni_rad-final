<?php
session_start();
require_once 'config/database.php';
require_once 'admin_check.php';

if (!isset($_GET['id'])) {
    header("Location: utakmice.php");
    exit();
}

$utakmica_id = $_GET['id'];

// Dohvati podatke o utakmici
$stmt = $conn->prepare("
    SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv 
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

// Dohvati igrače za oba tima
$stmt = $conn->prepare("SELECT id, ime, prezime, broj_dresa FROM Igrac WHERE tim_id = ? ORDER BY broj_dresa");
$stmt->execute([$utakmica['tim1_id']]);
$igraci_tim1 = $stmt->fetchAll();

$stmt->execute([$utakmica['tim2_id']]);
$igraci_tim2 = $stmt->fetchAll();

// Obrada forme
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $golovi_tim1 = $_POST['golovi_tim1'];
    $golovi_tim2 = $_POST['golovi_tim2'];
    $pobjednik_id = $_POST['pobjednik_id'];
    $nacin_odluke = $_POST['nacin_odluke'];
    $penali_tim1 = $_POST['penali_tim1'] ?? 0;
    $penali_tim2 = $_POST['penali_tim2'] ?? 0;
    
    // Ažuriraj utakmicu
    $stmt = $conn->prepare("UPDATE Utakmica SET golovi_tim1 = ?, golovi_tim2 = ?, pobjednik_id = ?, zavrsena = 1 WHERE id = ?");
    $stmt->execute([$golovi_tim1, $golovi_tim2, $pobjednik_id, $utakmica_id]);
    
    // Ažuriraj statistiku timova - prvo resetiraj postojeću statistiku
    // (Ovo je pojednostavljeno - u praksi bi trebalo preračunati sve utakmice)
    
    // Obriši stare golove i kartone samo ako se šalju novi
    if (isset($_POST['obrisi_golove'])) {
        $stmt = $conn->prepare("DELETE FROM Gol WHERE utakmica_id = ?");
        $stmt->execute([$utakmica_id]);
    }
    
    if (isset($_POST['obrisi_kartone'])) {
        $stmt = $conn->prepare("DELETE FROM Karton WHERE utakmica_id = ?");
        $stmt->execute([$utakmica_id]);
    }
    
    // Spremi nove golove
    if (isset($_POST['golovi']) && is_array($_POST['golovi'])) {
        foreach ($_POST['golovi'] as $gol) {
            if (!empty($gol['igrac_id']) && !empty($gol['minuta'])) {
                $stmt = $conn->prepare("INSERT INTO Gol (igrac_id, utakmica_id, minuta) VALUES (?, ?, ?)");
                $stmt->execute([$gol['igrac_id'], $utakmica_id, $gol['minuta']]);
            }
        }
    }
    
    // Spremi nove kartone
    if (isset($_POST['kartoni']) && is_array($_POST['kartoni'])) {
        foreach ($_POST['kartoni'] as $karton) {
            if (!empty($karton['igrac_id']) && !empty($karton['minuta']) && !empty($karton['vrsta'])) {
                $stmt = $conn->prepare("INSERT INTO Karton (igrac_id, utakmica_id, vrsta, minuta) VALUES (?, ?, ?, ?)");
                $stmt->execute([$karton['igrac_id'], $utakmica_id, $karton['vrsta'], $karton['minuta']]);
            }
        }
    }
    
    // Spremi informacije o penalima (može se spremiti u sesiju ili posebnu tablicu)
    $_SESSION['penali_' . $utakmica_id] = ['tim1' => $penali_tim1, 'tim2' => $penali_tim2, 'nacin' => $nacin_odluke];
    
    header("Location: utakmica_detail.php?id=" . $utakmica_id . "&success=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uredi utakmicu - <?php echo $utakmica['tim1_naziv'] . ' vs ' . $utakmica['tim2_naziv']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .form-container { max-width: 1000px; margin: 0 auto; }
        .match-header { text-align: center; margin-bottom: 30px; }
        .match-header h2 { color: #2c3e50; }
        
        .section { background: white; padding: 25px; border-radius: 15px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .section h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        
        .score-input { display: flex; justify-content: center; align-items: center; gap: 40px; margin: 20px 0; }
        .team-score { text-align: center; padding: 20px; background: #f8f9fa; border-radius: 12px; min-width: 180px; }
        .team-score h4 { margin: 0 0 15px 0; font-size: 20px; color: #2c3e50; }
        .team-score input { width: 100px; height: 70px; font-size: 42px; text-align: center; border: 3px solid #3498db; border-radius: 10px; font-weight: bold; }
        
        .winner-select { background: #fef9e7; padding: 20px; border-radius: 12px; border-left: 5px solid #f39c12; margin: 15px 0; }
        .winner-select label { font-weight: bold; display: block; margin-bottom: 10px; }
        .winner-select select { padding: 12px; font-size: 16px; border-radius: 8px; border: 2px solid #ddd; width: 100%; max-width: 300px; }
        
        .penali-box { background: #e8f4fc; padding: 20px; border-radius: 12px; margin: 15px 0; display: none; }
        .penali-box label { font-weight: bold; display: block; margin-bottom: 10px; }
        .penali-inputs { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
        .penali-inputs input { width: 80px; padding: 10px; font-size: 24px; text-align: center; border: 2px solid #3498db; border-radius: 8px; }
        
        .stats-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .stats-table th { background: #34495e; color: white; padding: 12px; text-align: left; }
        .stats-table td { padding: 12px; border-bottom: 1px solid #eee; }
        .stats-table tr:hover { background: #f8f9fa; }
        
        .btn-edit-item { background: #3498db; color: white; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer; margin: 0 3px; }
        .btn-delete-item { background: #e74c3c; color: white; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer; }
        .btn-add { background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; margin: 5px; display: inline-flex; align-items: center; gap: 8px; }
        .btn-add:hover { background: #219653; }
        .btn-save { background: #27ae60; color: white; padding: 14px 35px; font-size: 18px; border: none; border-radius: 8px; cursor: pointer; }
        .btn-cancel { background: #95a5a6; color: white; padding: 14px 35px; text-decoration: none; border-radius: 8px; display: inline-block; }
        .form-actions { display: flex; gap: 20px; justify-content: center; margin-top: 30px; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; }
        .modal-content h3 { margin-top: 0; }
        .modal-content select, .modal-content input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        .modal-buttons { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        
        @media (max-width: 768px) {
            .score-input { flex-direction: column; gap: 15px; }
            .stats-table { font-size: 12px; }
            .stats-table th, .stats-table td { padding: 8px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header style="background: linear-gradient(135deg, #2c3e50, #34495e); color: white; padding: 20px; border-radius: 15px; margin-bottom: 30px;">
            <h1><i class="fas fa-edit"></i> Uredi utakmicu</h1>
            <nav style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 15px;">
                <a href="index.php" style="color: white; text-decoration: none;">Početna</a>
                <a href="timovi.php" style="color: white; text-decoration: none;">Timovi</a>
                <a href="utakmice.php" style="color: white; text-decoration: none;">Utakmice</a>
                <a href="bracket.php" style="color: white; text-decoration: none;">Bracket</a>
                <a href="igraci.php" style="color: white; text-decoration: none;">Igrači</a>
            </nav>
        </header>

        <main>
            <div class="form-container">
                <div class="match-header">
                    <h2><?php echo $utakmica['tim1_naziv']; ?> vs <?php echo $utakmica['tim2_naziv']; ?></h2>
                    <p><i class="fas fa-trophy"></i> <?php echo $utakmica['faza']; ?> | <i class="far fa-calendar"></i> <?php echo date('d.m.Y.', strtotime($utakmica['datum'])); ?></p>
                </div>

                <form method="POST" id="editForm">
                    <!-- REZULTAT -->
                    <div class="section">
                        <h3><i class="fas fa-futbol"></i> Konačni rezultat</h3>
                        <div class="score-input">
                            <div class="team-score">
                                <h4><?php echo $utakmica['tim1_naziv']; ?></h4>
                                <input type="number" name="golovi_tim1" id="golovi_tim1" value="<?php echo $utakmica['golovi_tim1']; ?>" min="0" max="50" required>
                            </div>
                            <div style="font-size: 48px; font-weight: bold;">:</div>
                            <div class="team-score">
                                <h4><?php echo $utakmica['tim2_naziv']; ?></h4>
                                <input type="number" name="golovi_tim2" id="golovi_tim2" value="<?php echo $utakmica['golovi_tim2']; ?>" min="0" max="50" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- POBJEDNIK -->
                    <div class="section">
                        <h3><i class="fas fa-trophy"></i> Pobjednik utakmice</h3>
                        <div class="winner-select">
                            <label><strong>Odaberite pobjednika:</strong></label>
                            <select name="pobjednik_id" id="pobjednik_id" required>
                                <option value="">-- Odaberi pobjednika --</option>
                                <option value="<?php echo $utakmica['tim1_id']; ?>" <?php echo ($utakmica['pobjednik_id'] == $utakmica['tim1_id']) ? 'selected' : ''; ?>>
                                    <?php echo $utakmica['tim1_naziv']; ?>
                                </option>
                                <option value="<?php echo $utakmica['tim2_id']; ?>" <?php echo ($utakmica['pobjednik_id'] == $utakmica['tim2_id']) ? 'selected' : ''; ?>>
                                    <?php echo $utakmica['tim2_naziv']; ?>
                                </option>
                            </select>
                        </div>
                        
                        <!-- NAČIN ODLUKE I PENALI -->
                        <div style="margin-top: 15px;">
                            <label><strong>Način odluke:</strong></label>
                            <select name="nacin_odluke" id="nacin_odluke" onchange="showPenali()">
                                <option value="regularno">Regularno vrijeme</option>
                                <option value="produzeci">Produžetci</option>
                                <option value="penali">Jedanaesterci (penali)</option>
                            </select>
                        </div>
                        
                        <div id="penali-box" class="penali-box">
                            <label><strong>Rezultat jedanaesteraca:</strong></label>
                            <div class="penali-inputs">
                                <input type="number" name="penali_tim1" id="penali_tim1" placeholder="<?php echo $utakmica['tim1_naziv']; ?>" min="0" max="20" value="0">
                                <span style="font-size: 24px; font-weight: bold;">:</span>
                                <input type="number" name="penali_tim2" id="penali_tim2" placeholder="<?php echo $utakmica['tim2_naziv']; ?>" min="0" max="20" value="0">
                            </div>
                            <small><i class="fas fa-info-circle"></i> Primjer: 4:3 znači da je tim1 pobijedio nakon penala</small>
                        </div>
                    </div>
                    
                    <!-- GOLOVI -->
                    <div class="section">
                        <h3><i class="fas fa-futbol"></i> Golovi</h3>
                        <table class="stats-table" id="golovi-table">
                            <thead>
                                <tr><th>Igrač</th><th>Tim</th><th>Minuta</th><th>Akcije</th></tr>
                            </thead>
                            <tbody id="golovi-tbody">
                                <?php foreach ($golovi as $index => $gol): ?>
                                <tr id="gol-row-<?php echo $index; ?>">
                                    <td><?php echo $gol['ime'] . ' ' . $gol['prezime']; ?></td>
                                    <td><?php echo $gol['tim_naziv']; ?></td>
                                    <td><?php echo $gol['minuta']; ?>'</td>
                                    <td>
                                        <button type="button" class="btn-edit-item" onclick="editGol(<?php echo $index; ?>, <?php echo $gol['igrac_id']; ?>, <?php echo $gol['minuta']; ?>, '<?php echo $gol['tim_naziv']; ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn-delete-item" onclick="deleteGolRow(<?php echo $index; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <button type="button" class="btn-add" onclick="openGolModal()">
                            <i class="fas fa-plus"></i> Dodaj novi gol
                        </button>
                    </div>
                    
                    <!-- KARTONI -->
                    <div class="section">
                        <h3><i class="fas fa-card"></i> Kartoni</h3>
                        <table class="stats-table" id="kartoni-table">
                            <thead>
                                <tr><th>Igrač</th><th>Tim</th><th>Vrsta</th><th>Minuta</th><th>Akcije</th></tr>
                            </thead>
                            <tbody id="kartoni-tbody">
                                <?php foreach ($kartoni as $index => $karton): ?>
                                <tr id="karton-row-<?php echo $index; ?>">
                                    <td><?php echo $karton['ime'] . ' ' . $karton['prezime']; ?></td>
                                    <td><?php echo $karton['tim_naziv']; ?></td>
                                    <td><span style="background: <?php echo ($karton['vrsta'] == 'Žuti') ? '#f1c40f' : '#e74c3c'; ?>; padding: 3px 8px; border-radius: 5px; color: white;"><?php echo $karton['vrsta']; ?></span></td>
                                    <td><?php echo $karton['minuta']; ?>'</td>
                                    <td>
                                        <button type="button" class="btn-edit-item" onclick="editKarton(<?php echo $index; ?>, <?php echo $karton['igrac_id']; ?>, '<?php echo $karton['vrsta']; ?>', <?php echo $karton['minuta']; ?>, '<?php echo $karton['tim_naziv']; ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn-delete-item" onclick="deleteKartonRow(<?php echo $index; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <button type="button" class="btn-add" onclick="openKartonModal()">
                            <i class="fas fa-plus"></i> Dodaj novi karton
                        </button>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Spremi sve promjene</button>
                        <a href="utakmica_detail.php?id=<?php echo $utakmica_id; ?>" class="btn-cancel">Odustani</a>
                    </div>
                    
                    <!-- Hidden polja za slanje podataka -->
                    <input type="hidden" name="obrisi_golove" id="obrisi_golove" value="0">
                    <input type="hidden" name="obrisi_kartone" id="obrisi_kartone" value="0">
                    <div id="hidden-golovi"></div>
                    <div id="hidden-kartoni"></div>
                </form>
            </div>
        </main>
    </div>

    <!-- MODAL ZA GOL -->
    <div id="golModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-futbol"></i> Dodaj / Uredi gol</h3>
            <select id="gol_tim" onchange="loadGolIgrace()">
                <option value="">Odaberi tim</option>
                <option value="<?php echo $utakmica['tim1_id']; ?>"><?php echo $utakmica['tim1_naziv']; ?></option>
                <option value="<?php echo $utakmica['tim2_id']; ?>"><?php echo $utakmica['tim2_naziv']; ?></option>
            </select>
            <select id="gol_igrac">
                <option value="">Odaberi igrača</option>
            </select>
            <input type="number" id="gol_minuta" placeholder="Minuta (1-60)" min="1" max="60">
            <div class="modal-buttons">
                <button onclick="saveGol()" class="btn-save">Spremi</button>
                <button onclick="closeModal('golModal')" class="btn-cancel">Odustani</button>
            </div>
        </div>
    </div>

    <!-- MODAL ZA KARTON -->
    <div id="kartonModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-card"></i> Dodaj / Uredi karton</h3>
            <select id="karton_tim" onchange="loadKartonIgrace()">
                <option value="">Odaberi tim</option>
                <option value="<?php echo $utakmica['tim1_id']; ?>"><?php echo $utakmica['tim1_naziv']; ?></option>
                <option value="<?php echo $utakmica['tim2_id']; ?>"><?php echo $utakmica['tim2_naziv']; ?></option>
            </select>
            <select id="karton_igrac">
                <option value="">Odaberi igrača</option>
            </select>
            <select id="karton_vrsta">
                <option value="Žuti">Žuti karton</option>
                <option value="Crveni">Crveni karton</option>
            </select>
            <input type="number" id="karton_minuta" placeholder="Minuta (1-60)" min="1" max="60">
            <div class="modal-buttons">
                <button onclick="saveKarton()" class="btn-save">Spremi</button>
                <button onclick="closeModal('kartonModal')" class="btn-cancel">Odustani</button>
            </div>
        </div>
    </div>

    <script>
        // Podaci iz PHP-a
        const tim1Id = <?php echo $utakmica['tim1_id']; ?>;
        const tim2Id = <?php echo $utakmica['tim2_id']; ?>;
        const tim1Naziv = '<?php echo addslashes($utakmica['tim1_naziv']); ?>';
        const tim2Naziv = '<?php echo addslashes($utakmica['tim2_naziv']); ?>';
        
        const igraciTim1 = <?php echo json_encode($igraci_tim1); ?>;
        const igraciTim2 = <?php echo json_encode($igraci_tim2); ?>;
        
        // Pohrana podataka za edit
        let editGolIndex = null;
        let editKartonIndex = null;
        let goloviData = [];
        let kartoniData = [];
        
        // Inicijalizacija podataka
        function initData() {
            <?php foreach ($golovi as $index => $gol): ?>
            goloviData.push({
                id: <?php echo $index; ?>,
                igrac_id: <?php echo $gol['igrac_id']; ?>,
                minuta: <?php echo $gol['minuta']; ?>,
                igrac_ime: '<?php echo addslashes($gol['ime'] . ' ' . $gol['prezime']); ?>',
                tim_naziv: '<?php echo addslashes($gol['tim_naziv']); ?>'
            });
            <?php endforeach; ?>
            
            <?php foreach ($kartoni as $index => $karton): ?>
            kartoniData.push({
                id: <?php echo $index; ?>,
                igrac_id: <?php echo $karton['igrac_id']; ?>,
                vrsta: '<?php echo $karton['vrsta']; ?>',
                minuta: <?php echo $karton['minuta']; ?>,
                igrac_ime: '<?php echo addslashes($karton['ime'] . ' ' . $karton['prezime']); ?>',
                tim_naziv: '<?php echo addslashes($karton['tim_naziv']); ?>'
            });
            <?php endforeach; ?>
        }
        
        function renderGolovi() {
            const tbody = document.getElementById('golovi-tbody');
            tbody.innerHTML = '';
            goloviData.forEach((gol, idx) => {
                const row = tbody.insertRow();
                row.id = 'gol-row-' + idx;
                row.insertCell(0).innerHTML = gol.igrac_ime;
                row.insertCell(1).innerHTML = gol.tim_naziv;
                row.insertCell(2).innerHTML = gol.minuta + "'";
                row.insertCell(3).innerHTML = `
                    <button type="button" class="btn-edit-item" onclick="editGolByIdx(${idx})"><i class="fas fa-edit"></i></button>
                    <button type="button" class="btn-delete-item" onclick="deleteGol(${idx})"><i class="fas fa-trash"></i></button>
                `;
            });
            updateHiddenGolovi();
        }
        
        function renderKartoni() {
            const tbody = document.getElementById('kartoni-tbody');
            tbody.innerHTML = '';
            kartoniData.forEach((karton, idx) => {
                const row = tbody.insertRow();
                row.id = 'karton-row-' + idx;
                row.insertCell(0).innerHTML = karton.igrac_ime;
                row.insertCell(1).innerHTML = karton.tim_naziv;
                row.insertCell(2).innerHTML = `<span style="background: ${karton.vrsta == 'Žuti' ? '#f1c40f' : '#e74c3c'}; padding: 3px 8px; border-radius: 5px; color: white;">${karton.vrsta}</span>`;
                row.insertCell(3).innerHTML = karton.minuta + "'";
                row.insertCell(4).innerHTML = `
                    <button type="button" class="btn-edit-item" onclick="editKartonByIdx(${idx})"><i class="fas fa-edit"></i></button>
                    <button type="button" class="btn-delete-item" onclick="deleteKarton(${idx})"><i class="fas fa-trash"></i></button>
                `;
            });
            updateHiddenKartoni();
        }
        
        function updateHiddenGolovi() {
            const container = document.getElementById('hidden-golovi');
            container.innerHTML = '';
            goloviData.forEach((gol, idx) => {
                container.innerHTML += `
                    <input type="hidden" name="golovi[${idx}][igrac_id]" value="${gol.igrac_id}">
                    <input type="hidden" name="golovi[${idx}][minuta]" value="${gol.minuta}">
                `;
            });
        }
        
        function updateHiddenKartoni() {
            const container = document.getElementById('hidden-kartoni');
            container.innerHTML = '';
            kartoniData.forEach((karton, idx) => {
                container.innerHTML += `
                    <input type="hidden" name="kartoni[${idx}][igrac_id]" value="${karton.igrac_id}">
                    <input type="hidden" name="kartoni[${idx}][vrsta]" value="${karton.vrsta}">
                    <input type="hidden" name="kartoni[${idx}][minuta]" value="${karton.minuta}">
                `;
            });
        }
        
        function getIgracePoTimu(timId) {
            return timId == tim1Id ? igraciTim1 : igraciTim2;
        }
        
        function loadGolIgrace() {
            const timId = document.getElementById('gol_tim').value;
            const select = document.getElementById('gol_igrac');
            select.innerHTML = '<option value="">Odaberi igrača</option>';
            if (timId) {
                const igraci = getIgracePoTimu(parseInt(timId));
                igraci.forEach(i => {
                    select.innerHTML += `<option value="${i.id}">${i.ime} ${i.prezime} (${i.broj_dresa})</option>`;
                });
            }
        }
        
        function loadKartonIgrace() {
            const timId = document.getElementById('karton_tim').value;
            const select = document.getElementById('karton_igrac');
            select.innerHTML = '<option value="">Odaberi igrača</option>';
            if (timId) {
                const igraci = getIgracePoTimu(parseInt(timId));
                igraci.forEach(i => {
                    select.innerHTML += `<option value="${i.id}">${i.ime} ${i.prezime} (${i.broj_dresa})</option>`;
                });
            }
        }
        
        function openGolModal() {
            editGolIndex = null;
            document.getElementById('gol_tim').value = '';
            document.getElementById('gol_igrac').innerHTML = '<option value="">Odaberi igrača</option>';
            document.getElementById('gol_minuta').value = '';
            document.getElementById('golModal').style.display = 'flex';
        }
        
        function editGolByIdx(idx) {
            const gol = goloviData[idx];
            editGolIndex = idx;
            const timId = gol.tim_naziv == tim1Naziv ? tim1Id : tim2Id;
            document.getElementById('gol_tim').value = timId;
            loadGolIgrace();
            setTimeout(() => {
                document.getElementById('gol_igrac').value = gol.igrac_id;
                document.getElementById('gol_minuta').value = gol.minuta;
            }, 100);
            document.getElementById('golModal').style.display = 'flex';
        }
        
        function saveGol() {
            const timId = document.getElementById('gol_tim').value;
            const igracId = document.getElementById('gol_igrac').value;
            const minuta = document.getElementById('gol_minuta').value;
            
            if (!timId || !igracId || !minuta) {
                alert('Molimo popunite sva polja!');
                return;
            }
            
            const timNaziv = timId == tim1Id ? tim1Naziv : tim2Naziv;
            const igraci = getIgracePoTimu(parseInt(timId));
            const igrac = igraci.find(i => i.id == igracId);
            const igracIme = igrac ? igrac.ime + ' ' + igrac.prezime : '';
            
            const newGol = {
                igrac_id: parseInt(igracId),
                minuta: parseInt(minuta),
                igrac_ime: igracIme,
                tim_naziv: timNaziv
            };
            
            if (editGolIndex !== null) {
                goloviData[editGolIndex] = newGol;
            } else {
                goloviData.push(newGol);
            }
            
            renderGolovi();
            closeModal('golModal');
        }
        
        function deleteGol(idx) {
            if (confirm('Jeste li sigurni da želite obrisati ovaj gol?')) {
                goloviData.splice(idx, 1);
                renderGolovi();
            }
        }
        
        function openKartonModal() {
            editKartonIndex = null;
            document.getElementById('karton_tim').value = '';
            document.getElementById('karton_igrac').innerHTML = '<option value="">Odaberi igrača</option>';
            document.getElementById('karton_vrsta').value = 'Žuti';
            document.getElementById('karton_minuta').value = '';
            document.getElementById('kartonModal').style.display = 'flex';
        }
        
        function editKartonByIdx(idx) {
            const karton = kartoniData[idx];
            editKartonIndex = idx;
            const timId = karton.tim_naziv == tim1Naziv ? tim1Id : tim2Id;
            document.getElementById('karton_tim').value = timId;
            loadKartonIgrace();
            setTimeout(() => {
                document.getElementById('karton_igrac').value = karton.igrac_id;
                document.getElementById('karton_vrsta').value = karton.vrsta;
                document.getElementById('karton_minuta').value = karton.minuta;
            }, 100);
            document.getElementById('kartonModal').style.display = 'flex';
        }
        
        function saveKarton() {
            const timId = document.getElementById('karton_tim').value;
            const igracId = document.getElementById('karton_igrac').value;
            const vrsta = document.getElementById('karton_vrsta').value;
            const minuta = document.getElementById('karton_minuta').value;
            
            if (!timId || !igracId || !minuta) {
                alert('Molimo popunite sva polja!');
                return;
            }
            
            const timNaziv = timId == tim1Id ? tim1Naziv : tim2Naziv;
            const igraci = getIgracePoTimu(parseInt(timId));
            const igrac = igraci.find(i => i.id == igracId);
            const igracIme = igrac ? igrac.ime + ' ' + igrac.prezime : '';
            
            const newKarton = {
                igrac_id: parseInt(igracId),
                vrsta: vrsta,
                minuta: parseInt(minuta),
                igrac_ime: igracIme,
                tim_naziv: timNaziv
            };
            
            if (editKartonIndex !== null) {
                kartoniData[editKartonIndex] = newKarton;
            } else {
                kartoniData.push(newKarton);
            }
            
            renderKartoni();
            closeModal('kartonModal');
        }
        
        function deleteKarton(idx) {
            if (confirm('Jeste li sigurni da želite obrisati ovaj karton?')) {
                kartoniData.splice(idx, 1);
                renderKartoni();
            }
        }
        
        function showPenali() {
            const nacin = document.getElementById('nacin_odluke').value;
            const penaliBox = document.getElementById('penali-box');
            penaliBox.style.display = nacin === 'penali' ? 'block' : 'none';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Zatvori modal klikom izvan njega
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
        
        // Inicijalizacija
        initData();
        renderGolovi();
        renderKartoni();
        showPenali();
        
        // Postavi da se ne brišu svi podaci pri spremanju
        document.getElementById('obrisi_golove').value = '1';
        document.getElementById('obrisi_kartoni').value = '1';
    </script>
</body>
</html>