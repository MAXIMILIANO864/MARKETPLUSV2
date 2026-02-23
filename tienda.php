<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: ../html/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MarketPlus - Tienda</title>
    <link rel="stylesheet" href="../html/style.css">
</head>
<body>

    <!-- HEADER (Arriba) -->
    <header>
        <div class="left">
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>!</h2>
        </div>
        <div class="right">
            <input type="text" placeholder="Buscar producto..." class="buscar">
            <a class="inicio" href="../html/login.html">Volver al inicio</a>
        </div>
    </header>

    <!-- MAIN (Contenido principal: título y productos al centro) -->
    <main>
        <h1 id="titulo">MarketPlus: Productos tecnológicos de limpieza</h1>

        <!-- PRODUCTOS -->
        <section class="productos">
            <div class="card">
    <img src="../imagenes/descarga.jpg" alt="Aspiradora Robot">
    <h3>Aspiradora Robot</h3>
    <p>$120.000</p>
    <button>Agregar al carrito</button>
    </div>


            <div class="card">
                <img src="https://i.imgur.com/fQ4hX80.jpeg" alt="Vaporeta">
                <h3>Vaporeta</h3>
                <p>$80.000</p>
                <button>Agregar al carrito</button>
            </div>

            <div class="card">
                <img src="https://i.imgur.com/3l8ZzKP.jpeg" alt="Purificador de Aire">
                <h3>Purificador de Aire</h3>
                <p>$150.000</p>
                <button>Agregar al carrito</button>
            </div>

            <div class="card">
                <img src="https://i.imgur.com/dFbvdhL.jpeg" alt="Cepillo Eléctrico">
                <h3>Cepillo Eléctrico</h3>
                <p>$35.000</p>
                <button>Agregar al carrito</button>
            </div>
        </section>
    </main>

    <!-- FOOTER (Abajo) -->
    <footer>
        <h3>MarketPlus</h3>
        <p>Seguinos en nuestras redes | Instagram - Facebook - TikTok</p>
        <p>Ubicación: Buenos Aires, Argentina</p>
        <p>Contacto: +54 11 5555-5555</p>
    </footer>

</body>
</html>