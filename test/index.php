<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de test</title>
    <link rel="stylesheet" href="<?php echo $mainStylePath; ?>">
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
                <a href="#intro"> <img src="../imgs/home.png"> Introduction </a>
                <a href="#section1"> <img src="../imgs/wip.png"> Section 1 </a>
                <a href="#section2"> <img src="../imgs/wip.png"> Section 2 </a>
                <a href="#section3"> <img src="../imgs/wip.png"> Section 3 </a>
            </div>
            <main>
                <section id="intro">
                    <h2>Page de test — longueur de page</h2>
                    <p>
                        Ceci est une page de test destinée à vérifier le comportement du site sur des contenus longs.
                        Elle contient plusieurs paragraphes de texte afin d'évaluer le défilement, la mise en page
                        et la lisibilité sur différentes tailles d'écran. Le but est de s'assurer que la navbar,
                        la sidebar et le footer se comportent correctement lorsque le contenu dépasse la hauteur
                        de la fenêtre du navigateur.
                    </p>
                </section>

                <section id="section1">
                    <h3>Section 1 — Présentation générale</h3>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt
                        ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                        voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat
                        non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                    </p>
                    <p>
                        Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.
                        Vestibulum tortor quam, feugiat vitae, ultricies eget, tempor sit amet, ante. Donec eu libero
                        sit amet quam egestas semper. Aenean ultricies mi vitae est. Mauris placerat eleifend leo.
                        Quisque sit amet est et sapien ullamcorper pharetra. Vestibulum erat wisi, condimentum sed,
                        commodo vitae, ornare sit amet, wisi. Aenean fermentum, elit eget tincidunt condimentum.
                    </p>
                    <p>
                        Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis molestie
                        dictum ultricies, urna arcu rhoncus nisi, at tincidunt ligula lorem vel est. Fusce hendrerit
                        condimentum velit. Integer semper nibh quis arcu. Integer pharetra. Praesent commodo cursus
                        magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum.
                    </p>
                </section>

                <section id="section2">
                    <h3>Section 2 — Développement</h3>
                    <p>
                        Phasellus ultrices nulla quis nibh. Quisque a lectus. Donec consectetuer ligula vulputate sem
                        tristique cursus. Nam nulla quam, gravida non, commodo a, sodales sit amet, nisi. Nullam in
                        massa. Suspendisse vitae nisl sit amet augue bibendum aliquam. Vestibulum ante ipsum primis in
                        faucibus orci luctus et ultrices posuere cubilia curae; Proin vel ante a orci tempus eleifend
                        ut et magna. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                    </p>
                    <p>
                        Vivamus luctus urna sed urna ultricies ac tempor dui sagittis. In condimentum facilisis porta.
                        Sed nec diam eu diam mattis viverra. Nulla fringilla, orci ac euismod semper, magna diam
                        porttitor mauris, quis sollicitudin sapien justo in libero. Vestibulum mollis mauris enim.
                        Morbi euismod magna ac lorem rutrum elementum. Donec viverra mi quis quam pulvinar at malesuada
                        arcu rhoncus. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus.
                    </p>
                    <p>
                        Aenean lectus elit, fermentum non, convallis id, sagittis at, neque. Nullam mauris orci,
                        aliquet et, iaculis et, viverra vitae, ligula. Nulla ut felis in purus aliquam imperdiet.
                        Maecenas aliquet mollis lectus. Vivamus consectetuer risus et tortor. Lorem ipsum dolor sit
                        amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus
                        diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet.
                    </p>
                    <p>
                        Duis sagittis ipsum. Praesent mauris. Fusce nec tellus sed augue semper porta. Mauris massa.
                        Vestibulum lacinia arcu eget nulla. Class aptent taciti sociosqu ad litora torquent per conubia
                        nostra, per inceptos hymenaeos. Curabitur sodales ligula in libero. Sed dignissim lacinia nunc.
                        Curabitur tortor. Pellentesque nibh. Aenean quam. In scelerisque sem at dolor. Maecenas mattis.
                    </p>
                </section>

                <section id="section3">
                    <h3>Section 3 — Conclusion</h3>
                    <p>
                        Sed convallis magna eu sem. Cras pede libero, dapibus nec, pretium sit amet, tempor quis,
                        urna. Yummy facilisis facilisis. Praesent ipsum. Phasellus dui erat, porttitor mollis,
                        consequat ut, cursus malesuada, pede. Pellentesque ut neque. Pellentesque habitant morbi
                        tristique senectus et netus et malesuada fames ac turpis egestas. In dui magna, posuere eget,
                        vestibulum et, tempor auctor, justo. In ac felis quis tortor malesuada pretium.
                    </p>
                    <p>
                        Etiam sit amet orci eget eros faucibus tincidunt. Duis leo. Sed fringilla mauris sit amet
                        nibh. Donec sodales sagittis magna. Sed consequat, leo eget bibendum sodales, augue velit
                        cursus nunc, quis gravida magna mi a libero. Fusce vulputate eleifend sapien. Vestibulum
                        purus quam, scelerisque ut, mollis sed, nonummy id, metus. Nullam accumsan lorem in dui.
                        Cras ultricies mi eu turpis hendrerit fringilla. Vestibulum ante ipsum primis in faucibus.
                    </p>
                    <p>
                        Nam pretium turpis et arcu. Duis arcu tortor, suscipit eget, imperdiet nec, imperdiet iaculis,
                        ipsum. Sed aliquam ultrices mauris. Integer ante arcu, accumsan a, consectetuer eget, posuere
                        ut, mauris. Praesent adipiscing. Phasellus ullamcorper ipsum rutrum nunc. Nunc nonummy metus.
                        Vestibulum volutpat pretium libero. Cras id dui. Aenean ut eros et nisl sagittis vestibulum.
                        Nullam nulla eros, ultricies sit amet, nonummy id, imperdiet feugiat, pede.
                    </p>
                </section>

                <section id="section4">
                    <h3>Section 4 — Contenu supplémentaire</h3>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt
                        ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                        voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat
                        non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                    </p>
                    <p>
                        Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.
                        Vestibulum tortor quam, feugiat vitae, ultricies eget, tempor sit amet, ante. Donec eu libero
                        sit amet quam egestas semper. Aenean ultricies mi vitae est. Mauris placerat eleifend leo.
                        Quisque sit amet est et sapien ullamcorper pharetra. Vestibulum erat wisi, condimentum sed,
                        commodo vitae, ornare sit amet, wisi. Aenean fermentum, elit eget tincidunt condimentum.
                    </p>
                    <p>
                        Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis molestie
                        dictum ultricies, urna arcu rhoncus nisi, at tincidunt ligula lorem vel est. Fusce hendrerit
                        condimentum velit. Integer semper nibh quis arcu. Integer pharetra. Praesent commodo cursus
                        magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum.
                    </p>
            </main>
        </div>
    </div>
    <?php include '../base/footer.php'; ?>
</body>
</html>
