<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zamazor - Registro</title>
    <style>
        
        body {
            font-family: sans-serif;
            display: flex;
            min-height: 100vh;
            margin: 0;
            overflow: hidden; 
        }

        
        .main-container {
            display: flex;
            width: 100%;
            height: 100vh;
        }

        .graphic-section {
            flex: 1; 
            background-color: #008080; 
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            background-image: url(https://i.pinimg.com/736x/1e/ec/92/1eec920931a4ba5e983413c1e4729756.jpg); 
            background-size: cover;          
            background-repeat: no-repeat;    
            background-position: center; 
        }

        .form-section {
            flex: 1; 
            background-color: #00aaff; 
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px;
            color: white;
            position: relative;
        }

        .register-form {
            width: 100%;
            max-width: 350px;
            padding-top: 50px;
        }

        .input-group {
            margin-bottom: 40px;
        }
        
        .input-label {
            display: block;
            text-align: left;
            font-size: 1.1em;
            font-weight: 500;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .input-field {
            width: 100%;
            padding: 5px 0;
            border: none;
            border-bottom: 3px solid white;
            background: none;
            color: white;
            font-size: 1.2em;
            box-sizing: border-box;
            outline: none;
            transition: border-bottom-color 0.3s;
        }

        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .input-field:focus {
            border-bottom-color: #ffff00;
        }

        .btn-register-submit {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 30px;
            border: none;
            border-radius: 25px;
            background-color: white;
            color: #00aaff;
            font-weight: bold;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
            text-align: center;
            text-decoration: none; 
            
        }

        .btn-register-submit:hover {
            background-color: #eee;
            transform: translateY(-2px);
        }

    </style>
</head>
<body>

    <div class="main-container">
        <div class="graphic-section">
        </div>
        <div class="form-section">

         <?php
        require_once 'conexion.php';
        $error = '';
        $success = '';
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            
            if (empty($username) || empty($email) || empty($password)) {
                $error = "Todos los campos son obligatorios.";
            } elseif (strlen($password) < 6) {
                $error = "La contraseña debe tener al menos 6 caracteres.";
            } else {
                try {
                    $sql = "SELECT id FROM usuarios WHERE username = :username OR email = :email";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['username' => $username, 'email' => $email]);
                    
                    if ($stmt->rowCount() > 0) {
                        $error = "El nombre de usuario o correo electrónico ya está en uso.";
                    } else {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        
                        $sql = "INSERT INTO usuarios (username, email, password) VALUES (:username, :email, :password)";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([
                            'username' => $username,
                            'email' => $email,
                            'password' => $hashed_password
                        ]);
                        
                        $success = "¡Registro exitoso! Ahora puedes iniciar sesión.";
                    }
                } catch(PDOException $e) {
                    $error = "Error en el registro.";
                }
            }
        }
        ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
            
            <form class="register-form" method="POST">
                
                <div class="input-group">
                  <label for="email">Correo Electrónico:</label>
                  <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                
                <div class="input-group">
                  <label for="password">Contraseña:</label>
                  <input type="password" id="password" name="password" required>
                </div>
                
                 <div class="input-group">
                  <label for="username">Nombre de Usuario:</label>
                  <input type="text" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                </div>

                <button type="submit" class="btn-register-submit">REGISTRARME</button>
            </form>
            
        </div>
    </div>
</body>
</html>