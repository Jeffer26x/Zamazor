<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zamazor - Iniciar Sesión</title>
    <style>

        body {
            background-color: white;
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-image: url(https://i.pinimg.com/736x/1e/ec/92/1eec920931a4ba5e983413c1e4729756.jpg);
            background-size: cover;          
            background-repeat: no-repeat;    
            background-position: center; 
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.85); 
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); 
            width: 90%;
            max-width: 350px; 
            text-align: center;
            backdrop-filter: blur(5px); 
            border: 3px solid rgba(0, 128, 128, 0.5); 
        }

        
        .logo {
            font-size: 2.5em;
            font-weight: bold;
            color: #333; 
            margin-bottom: 30px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .input-label {
            display: block;
            text-align: left;
            margin-top: 15px;
            font-size: 0.8em;
            color: #555;
            font-weight: bold;
            letter-spacing: 1px;
        }

        
        .input-field {
            width: 100%;
            padding: 10px 0;
            margin-top: 5px;
            margin-bottom: 20px;
            border: none;
            border-bottom: 2px solid #ccc; 
            background: none;
            font-size: 1em;
            box-sizing: border-box;
            outline: none;
            transition: border-bottom-color 0.3s;
        }

        .input-field:focus {
            border-bottom-color: #008080; 
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s, opacity 0.3s;
            width: 48%; 
            text-transform: uppercase;
            text-decoration: none; 
            display: inline-block; 
            text-align: center;
            box-sizing: border-box;
        }

        .btn-login {
            background-color: #00aaff; 
            color: white;
            border: 2px solid #00aaff;
        }

        .btn-login:hover {
            background-color: #0088cc;
        }

        .btn-register {
            background-color: transparent; 
            color: #00aaff;
            border: 2px solid #00aaff; 
        }

        .btn-register:hover {
            background-color: rgba(0, 170, 255, 0.1);
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="logo">ZAMAZOR</div>

               <?php
        require_once 'conexion.php';
        $error = '';
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            
            if (empty($username) || empty($password)) {
                $error = "Todos los campos son obligatorios.";
            } else {
                try {
                    $sql = "SELECT id, username, password FROM usuarios WHERE username = :username";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['username' => $username]);
                    
                    if ($stmt->rowCount() == 1) {
                        $user = $stmt->fetch();
                        
                        if (password_verify($password, $user['password'])) {
                            session_start();
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['username'] = $user['username'];
                            header("Location: 4-index.php");
                            exit();
                        } else {
                            $error = "Credenciales incorrectas.";
                        }
                    } else {
                        $error = "Credenciales incorrectas.";
                    }
                } catch(PDOException $e) {
                    $error = "Error en el inicio de sesión.";
                }
            }
        }
        ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="username" class="input-label">NOMBRE DE USUARIO</label>
            <input type="text" id="username" name="username" class="input-field" required>

            <label for="password" class="input-label">CONTRASEÑA</label>
            <input type="password" id="password" name="password" class="input-field" required>

            <div class="button-group">
                <button type="submit" class="btn btn-login">ENTRAR</button>
                <a href="3-index.php" class="btn btn-register">REGÍSTRATE</a>
            </div>
        </form>
    </div>    
</body>
</html>