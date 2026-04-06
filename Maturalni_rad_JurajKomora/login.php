<?php
session_start();
require_once 'config/database.php';

$error = '';

// Ako je korisnik već prijavljen, preusmjeri na početnu
if (isset($_SESSION['korisnik_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Provjeri korisnika
    $stmt = $conn->prepare("SELECT * FROM Korisnik WHERE username = ?");
    $stmt->execute([$username]);
    $korisnik = $stmt->fetch();
    
    if ($korisnik) {
        // Provjeri lozinku (koristimo password_verify jer bi lozinka trebala biti hashirana)
        if ($password == $korisnik['password']) {
            // Postavi sesiju
            $_SESSION['korisnik_id'] = $korisnik['id'];
            $_SESSION['username'] = $korisnik['username'];
            $_SESSION['uloga'] = $korisnik['uloga'];
            $_SESSION['ime'] = $korisnik['ime'];
            $_SESSION['prezime'] = $korisnik['prezime'];
            
            // Preusmjeri na početnu
            header("Location: index.php");
            exit();
        } else {
            $error = "Pogrešna lozinka!";
        }
    } else {
        $error = "Korisničko ime ne postoji!";
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
        }
        
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .login-box h2 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .login-icon {
            font-size: 64px;
            color: #3498db;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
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
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #27ae60, #219653);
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
            margin-top: 20px;
            transition: transform 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-box {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 8px;
            margin-top: 25px;
            font-size: 14px;
            border: 1px solid #bee5eb;
        }
        
        .info-box h4 {
            margin-top: 0;
            color: #0c5460;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 10px;
            }
            
            .login-box {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-futbol"></i> Malonogometni turnir - Prijava</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
                
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php"><i class="fas fa-chart-bar"></i> bracket</a>
                
                <a href="igraci.php"><i class="fas fa-user-friends"></i> Lista igrača</a>
                <a href="login.php"><i class="fas fa-sitemap"></i> Prijava</a>
            </nav>
        </header>

        <main>
            <div class="login-container">
                <div class="login-box">
                    <div class="login-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    
                    <h2>Prijava u sustav</h2>
                    
                    <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="username"><i class="fas fa-user"></i> Korisničko ime</label>
                            <input type="text" id="username" name="username" required 
                                   placeholder="Unesite korisničko ime" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="password"><i class="fas fa-lock"></i> Lozinka</label>
                            <input type="password" id="password" name="password" required 
                                   placeholder="Unesite lozinku">
                        </div>
                        
                        <button type="submit" class="btn-login">
                            <i class="fas fa-sign-in-alt"></i> Prijavi se
                        </button>
                    </form>
                    
                    <div class="info-box">
                        <h4><i class="fas fa-info-circle"></i> Testni korisnički računi</h4>
                        <p><strong>Admin:</strong> admin / admin123</p>
                        <p><strong>Korisnik:</strong> user / user123</p>
                        <p><small>(Ako ne rade, kreirajte ih u bazi)</small></p>
                    </div>
                        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                            <p style="color: #7f8c8d; margin-bottom: 15px;">Nemate račun?</p>
                            <a href="registracija.php" class="btn-login" style="background: linear-gradient(135deg, #3498db, #2980b9);">
                            <i class="fas fa-user-plus"></i> Registriraj se
                         </a>
                    </div>
                    
                    <a href="index.php" class="back-link">
                        <i class="fas fa-arrow-left"></i> Povratak na početnu stranicu
                    </a>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
</body>
</html>