<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photos</title>
    <link rel="stylesheet" href="<?php echo $mainStylePath; ?>">
    <link rel="stylesheet" href="gallery.css">
    <link rel="icon" href="<?php echo BASE_URL . $faviconPath; ?>" type="image/x-icon">
    <script src="<?php echo BASE_URL . $baseScriptPath; ?>"></script>
</head>
<body class="hidden">
    <div id="left-bar"></div>
    <?php include '../base/header.php'; ?>
    <div id="prime-container">
        <?php include '../base/navbar.php'; ?>
        <div class="container">
            <div id="sidebar" class="sidebar">
                <a href="#photos"><img src="../imgs/home.png"> Photos</a>
                <!-- Les filtres (Toutes / Moto / Montagne / …) sont injectés ici par gallery.js -->
            </div>
            <main>
                <section id="photos">
                    <h2>Photos</h2>
                    <div id="gallery-grid"></div>
                </section>
            </main>
        </div>
    </div>

    <!-- Overlay d'agrandissement — géré par gallery.js -->
    <div id="gallery-overlay">
        <button id="overlay-close" aria-label="Fermer">×</button>
        <div id="overlay-content">
            <img id="overlay-img" src="" alt="">
            <div id="overlay-info">
                <span id="overlay-categories"></span>
                <span id="overlay-dimensions"></span>
            </div>
        </div>
    </div>

    <?php include '../base/footer.php'; ?>

    <!-- Chargé en fin de body pour accéder au DOM directement sans événement -->
    <script src="gallery.js"></script>
</body>
</html>
