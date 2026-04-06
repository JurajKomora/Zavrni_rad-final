<?php
session_start();
require_once 'config/database.php';
require_once 'admin_check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Dodaj tim
    $naziv = $_POST['naziv'];
    $trener_ime = $_POST['trener_ime'];
    $trener_prezime = $_POST['trener_prezime'];
    
    $stmt = $conn->prepare("INSERT INTO Tim (naziv, trener_ime, trener_prezime) VALUES (?, ?, ?)");
    $stmt->execute([$naziv, $trener_ime, $trener_prezime]);
    $tim_id = $conn->lastInsertId();
    
    // Dodaj igrače
    $igraci_ime = $_POST['igraci_ime'];
    $igraci_prezime = $_POST['igraci_prezime'];
    $brojevi_dresa = $_POST['broj_dresa'];
    $pozicije = $_POST['pozicija'];
    
    for ($i = 0; $i < count($igraci_ime); $i++) {
        if (!empty($igraci_ime[$i]) && !empty($igraci_prezime[$i])) {
            $stmt = $conn->prepare("INSERT INTO Igrac (ime, prezime, tim_id, broj_dresa, pozicija) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$igraci_ime[$i], $igraci_prezime[$i], $tim_id, $brojevi_dresa[$i], $pozicije[$i]]);
        }
    }
    
    header("Location: timovi.php?success=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj Tim - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        function dodajIgraca() {
            const container = document.getElementById('igraci-container');
            const div = document.createElement('div');
            div.className = 'player-row';
            div.innerHTML = `
                <input type="text" name="igraci_ime[]" placeholder="Ime igrača" required>
                <input type="text" name="igraci_prezime[]" placeholder="Prezime igrača" required>
                <input type="number" name="broj_dresa[]" placeholder="Broj dresa" min="1" max="99" required>
                <select name="pozicija[]">
                    <option value="">Odaberi poziciju</option>
                    <option value="Vratar">Vratar</option>
                    <option value="Branič">Branič</option>
                    <option value="Vezni">Vezni</option>
                    <option value="Napadač">Napadač</option>
                </select>
                <button type="button" onclick="this.parentElement.remove()" class="btn-delete"><i class="fas fa-trash"></i></button>
            `;
            container.appendChild(div);
        }
    </script>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-plus-circle"></i> Dodaj novi tim</h1>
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
            <div class="form-container">
                <form method="POST" action="">
                    <h2><i class="fas fa-info-circle"></i> Podaci o timu</h2>
                    
                    <div class="form-group">
                        <label><i class="fas fa-flag"></i> Naziv tima:</label>
                        <input type="text" name="naziv" required placeholder="Npr. Tehničari">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Ime trenera:</label>
                        <input type="text" name="trener_ime" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Prezime trenera:</label>
                        <input type="text" name="trener_prezime" required>
                    </div>
                    
                    <h2><i class="fas fa-users"></i> Igrači tima</h2>
                    <div id="igraci-container">
                        <!-- Prvi igrač će biti dodan automatski -->
                        <div class="player-row">
                            <input type="text" name="igraci_ime[]" placeholder="Ime igrača" required>
                            <input type="text" name="igraci_prezime[]" placeholder="Prezime igrača" required>
                            <input type="number" name="broj_dresa[]" placeholder="Broj dresa" min="1" max="99" required>
                            <select name="pozicija[]">
                                <option value="">Odaberi poziciju</option>
                                <option value="Vratar">Vratar</option>
                                <option value="Branič">Branič</option>
                                <option value="Vezni">Vezni</option>
                                <option value="Napadač">Napadač</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="button" onclick="dodajIgraca()" class="btn"><i class="fas fa-user-plus"></i> Dodaj još igrača</button>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Spremi tim i igrače</button>
                        <a href="timovi.php" class="btn-cancel"><i class="fas fa-times"></i> Odustani</a>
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