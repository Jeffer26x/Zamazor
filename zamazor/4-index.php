<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: 2-index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zamazor - Tienda Principal</title>
    <style>
        :root {
            --color-primary: #00aaff; 
            --color-secondary: #008080;
            --color-background: #63d4e7;
            --color-dark-bg: #032b40;
        }

        body {
            font-family: sans-serif;
            background-color: var(--color-background);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .app-container {
            width: 100%;
            max-width: 1200px; 
            padding: 20px;
            box-sizing: border-box;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            margin-bottom: 30px;
        }

        .search-bar {
            flex-grow: 1;
            background-color: var(--color-primary);
            color: var(--color-dark-bg);
            padding: 15px 25px;
            border-radius: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-weight: 600;
            font-size: 1.1em;
            margin-right: 20px;
        }
        
        .search-bar:before {
            content: "BÚSQUEDA DE PRODUCTOS"; 
        }

        .cart-button {
            background-color: var(--color-primary);
            color: var(--color-dark-bg);
            padding: 15px 20px;
            border-radius: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-weight: 600;
            font-size: 1.1em;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            width: 100%;
            align-items: start;
        }

        .category-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .category-card img {
            width: 100%;
            height: auto;
            max-height: 350px; 
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease-in-out;
            cursor: pointer;
        }
        
        .category-card img:hover {
            transform: scale(1.03);
        }

        .category-name-button {
            background-color: var(--color-secondary); 
            color: white;
            padding: 15px 10px;
            margin-top: -30px;
            position: relative;
            z-index: 10;
            border-radius: 30px; 
            width: 90%;
            max-width: 200px;
            font-weight: bold;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }
        
    </style>
</head>
<body>

    <div class="app-container">
        
        <div class="top-bar">
            <div class="search-bar"></div>
            <a href="#" class="cart-button">CARRITO</a>
        </div>
        
        <div class="category-grid">
            
            <div class="category-card">
                <img src="https://i.pinimg.com/1200x/ad/6f/53/ad6f5316f5bb78e9dd9fb15a893961aa.jpg" alt="Teléfono móvil dentro de una caja">
                <div class="category-name-button">Tecnología</div>
            </div>

            <div class="category-card">
                <img src="https://i.pinimg.com/736x/35/6c/35/356c35b3abac0b9f96d75241c36ffc7e.jpg" alt="Varias camisetas apiladas">
                <div class="category-name-button">Ropa</div>
            </div>

            <div class="category-card">
                <img src="https://i.pinimg.com/736x/cb/2a/d0/cb2ad0bbc24149758f88797d22b54ab7.jpg" alt="Refrigerador moderno negro">
                <div class="category-name-button">Electrodomésticos</div>
            </div>
            
        </div>
        
    </div>
</body>
</html>

