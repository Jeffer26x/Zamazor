<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zamazor - Inicio</title>
    <style>
        body {
            background-color: #008080;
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

        .home-container {
            background-color: rgba(255, 255, 255, 0.6); 
            padding: 50px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3); 
            width: 90%;
            max-width: 350px; 
            text-align: center;
            backdrop-filter: blur(10px); 
            border: 1px solid rgba(255, 255, 255, 0.4); 
            display: flex;
            flex-direction: column;
            gap: 20px; 
        }

        .logo {
            font-size: 3em;
            font-weight: 800;
            color: #333; 
            margin-bottom: 40px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .btn-large {
            display: block;
            width: 100%;
            padding: 15px 0;
            border: none;
            border-radius: 25px; 
            cursor: pointer;
            font-weight: 700;
            font-size: 1.1em;
            text-transform: uppercase;
            text-decoration: none; 
            transition: background-color 0.3s, transform 0.1s;
        }

        .btn-login-home {
            background-color: #00aaff; 
            color: white;
            box-shadow: 0 4px 10px rgba(0, 170, 255, 0.4);
        }

        .btn-login-home:hover {
            background-color: #0088cc;
            transform: translateY(-2px);
        }

        .btn-register-home {
            background-color: #55cfff;
            color: white;
            box-shadow: 0 4px 10px rgba(85, 207, 255, 0.4);
        }
        
        .btn-register-home:hover {
            background-color: #33bbff;
            transform: translateY(-2px);
        }

    </style>
</head>
<body>

    <div class="home-container">
        <div class="logo">ZAMAZOR</div>

        <a href="2-index.php" class="btn-large btn-login-home">INICIA SESIÓN</a>

        <a href="3-index.php" class="btn-large btn-register-home">REGISTRATE</a>
    </div>

</body>
</html>