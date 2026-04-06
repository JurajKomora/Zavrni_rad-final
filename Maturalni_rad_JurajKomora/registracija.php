<?php
session_start();
require_once 'config/database.php';

$success = '';
$errors = [];

// Ako je korisnik već prijavljen, preusmjeri na početnu
if (isset($_SESSION['korisnik_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ime = trim($_POST['ime']);
    $prezime = trim($_POST['prezime']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    // Validacija
    if (empty($ime)) $errors[] = "Ime je obavezno!";
    if (empty($prezime)) $errors[] = "Prezime je obavezno!";
    if (empty($username)) $errors[] = "Korisničko ime je obavezno!";
    if (strlen($username) < 3) $errors[] = "Korisničko ime mora imati najmanje 3 znaka!";
    if (empty($password)) $errors[] = "Lozinka je obavezna!";
    if (strlen($password) < 6) $errors[] = "Lozinka mora imati najmanje 6 znakova!";
    if ($password !== $password_confirm) $errors[] = "Lozinke se ne podudaraju!";
    
    // Provjeri da li korisničko ime već postoji
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM Korisnik WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Korisničko ime već postoji!";
        }
    }
    
    // Ako nema grešaka, kreiraj korisnika
    if (empty($errors)) {
        try {
            // Hashiraj lozinku
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("
                INSERT INTO Korisnik (username, password, ime, prezime, uloga) 
                VALUES (?, ?, ?, ?, 'user')
            ");
            $stmt->execute([$username, $hashed_password, $ime, $prezime]);
            
            // Automatska prijava nakon registracije
            $korisnik_id = $conn->lastInsertId();
            
            $stmt = $conn->prepare("SELECT * FROM Korisnik WHERE id = ?");
            $stmt->execute([$korisnik_id]);
            $korisnik = $stmt->fetch();
            
            // Postavi sesiju
            $_SESSION['korisnik_id'] = $korisnik['id'];
            $_SESSION['username'] = $korisnik['username'];
            $_SESSION['uloga'] = $korisnik['uloga'];
            $_SESSION['ime'] = $korisnik['ime'];
            $_SESSION['prezime'] = $korisnik['prezime'];
            
            header("Location: index.php?registracija=success");
            exit();
            
        } catch (Exception $e) {
            $errors[] = "Došlo je do greške pri registraciji: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .register-container {
            max-width: 500px;
            margin: 30px auto;
            padding: 20px;
        }
        
        .register-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .register-box h2 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .register-icon {
            font-size: 64px;
            color: #3498db;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        .form-group input:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .password-requirements {
            font-size: 13px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            transition: transform 0.2s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .error-message ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .error-message li {
            margin: 5px 0;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .login-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 480px) {
            .register-container {
                padding: 10px;
            }
            
            .register-box {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-futbol"></i> Malonogometni turnir - Registracija</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                
                <a href="login.php" style="margin-left: auto; background: #27ae60;">
                    <i class="fas fa-sign-in-alt"></i> Prijava
                </a>
            </nav>
        </header>

        <main>
            <div class="register-container">
                <div class="register-box">
                    <div class="register-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    
                    <h2>Registracija novog korisnika</h2>
                    
                    <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            <strong>Popravite sljedeće greške:</strong>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['success'])): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Registracija uspješna!</strong>
                            <p>Sada se možete prijaviti svojim podacima.</p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="ime"><i class="fas fa-user"></i> Ime</label>
                                <input type="text" id="ime" name="ime" required 
                                       placeholder="Unesite vaše ime"
                                       value="<?php echo isset($_POST['ime']) ? htmlspecialchars($_POST['ime']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="prezime"><i class="fas fa-user"></i> Prezime</label>
                                <input type="text" id="prezime" name="prezime" required 
                                       placeholder="Unesite vaše prezime"
                                       value="<?php echo isset($_POST['prezime']) ? htmlspecialchars($_POST['prezime']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="username"><i class="fas fa-user-circle"></i> Korisničko ime</label>
                            <input type="text" id="username" name="username" required 
                                   placeholder="Odaberite korisničko ime (min. 3 znaka)"
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="password"><i class="fas fa-lock"></i> Lozinka</label>
                                <input type="password" id="password" name="password" required 
                                       placeholder="Unesite lozinku (min. 6 znakova)">
                                <div class="password-requirements">
                                    <i class="fas fa-info-circle"></i> Lozinka mora imati najmanje 6 znakova
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="password_confirm"><i class="fas fa-lock"></i> Potvrdi lozinku</label>
                                <input type="password" id="password_confirm" name="password_confirm" required 
                                       placeholder="Ponovite lozinku">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-register">
                            <i class="fas fa-user-plus"></i> Registriraj se
                        </button>
                    </form>
                    
                    <div class="login-link">
                        <p>Već imate račun? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Prijavite se ovdje</a></p>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
    
    <script>
        // Validacija lozinke u realnom vremenu
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const requirements = document.querySelector('.password-requirements');
            
            if (password.length > 0 && password.length < 6) {
                requirements.style.color = '#e74c3c';
                requirements.innerHTML = '<i class="fas fa-exclamation-circle"></i> Lozinka je prekratka (min. 6 znakova)';
            } else if (password.length >= 6) {
                requirements.style.color = '#27ae60';
                requirements.innerHTML = '<i class="fas fa-check-circle"></i> Lozinka je dovoljno duga';
            }
        });
        
        // Provjera podudaranja lozinki u realnom vremenu
        document.getElementById('password_confirm').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirm = this.value;
            
            if (confirm.length > 0 && password !== confirm) {
                this.style.borderColor = '#e74c3c';
            } else if (password === confirm) {
                this.style.borderColor = '#27ae60';
            }
        });
    </script>
</body>
</html>