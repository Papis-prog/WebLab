<?php
$page_title = "Accueil - Cours HTML, CSS, PHP, Bootstrap, jQuery | WebLab";
$meta_description = "Découvrez les 5 technologies au programme de WebLab : HTML, CSS, PHP, Bootstrap et jQuery, avec des cours détaillés et des exemples pratiques.";
$meta_robots = "index, follow";
$canonical_url = "https://www.weblab-formation.sn/accueil.php";
?>
<?php include("header.php"); ?>
<?php include("menu.php"); ?>
<main>
    <h1>Accueil</h1>
    <p class="intro">
        Bienvenue sur notre site. Découvrez ci-dessous les principales technologies
        que nous utilisons pour concevoir des sites web modernes, rapides et adaptés
        à tous les écrans.
    </p>

    <section class="cartes">

        <article class="carte carte-html">
            <div class="carte-icone"><i class="fa-brands fa-html5"></i></div>
            <h3>HTML</h3>
            <p>
                Le HTML (HyperText Markup Language) est le langage fondamental de toute page web.
                Il sert à structurer le contenu à l'aide de balises : titres, paragraphes,
                images, liens, listes, tableaux ou formulaires.
            </p>
            <p>
                Grâce aux balises sémantiques (<code>header</code>, <code>nav</code>,
                <code>article</code>, <code>footer</code>...), il donne un sens clair au contenu,
                ce qui améliore l'accessibilité et le référencement. C'est le squelette
                indispensable sur lequel repose l'ensemble d'un site.
            </p>
            <a href="html.php" class="lien-suite">Découvrir le cours HTML &rarr;</a>
        </article>

        <article class="carte carte-css">
            <div class="carte-icone"><i class="fa-brands fa-css3-alt"></i></div>
            <h3>CSS</h3>
            <p>
                Le CSS (Cascading Style Sheets) est le langage qui gère l'apparence visuelle 
                de vos pages HTML. Il permet de définir les couleurs, les polices, les espacements, 
                les dispositions complexes et les animations.
            </p>
            <a href="css.php" class="lien-suite">Découvrir le cours CSS &rarr;</a>
        </article>

        <article class="carte carte-php">
            <div class="carte-icone"><i class="fa-brands fa-php"></i></div>
            <h3>PHP</h3>
            <p>
                Le PHP est un langage de script côté serveur, indispensable pour rendre un site 
                dynamique et interactif. Il permet de communiquer avec les bases de données, 
                de gérer les sessions utilisateurs et de traiter les formulaires sécurisés.
            </p>
            <a href="php.php" class="lien-suite">Découvrir le cours PHP &rarr;</a>
        </article>

        <article class="carte carte-bootstrap">
            <div class="carte-icone"><i class="fa-brands fa-bootstrap"></i></div>
            <h3>Bootstrap</h3>
            <p>
                Bootstrap est un framework CSS populaire qui offre une bibliothèque de composants prêts
                à l'emploi : boutons, menus, cartes, formulaires, fenêtres modales...
            </p>
            <p>
                Son système de grille responsive permet d'organiser le contenu en colonnes
                qui s'adaptent automatiquement à toutes les tailles d'écran. Résultat :
                un design soigné et professionnel obtenu en un minimum de temps.
            </p>
            <a href="bootstrap.php" class="lien-suite">Découvrir le cours Bootstrap &rarr;</a>
        </article>

        <article class="carte carte-jquery">
            <div class="carte-icone"><i class="fa-solid fa-bolt"></i></div>
            <h3>jQuery</h3>
            <p>
                jQuery est une bibliothèque JavaScript qui simplifie considérablement
                la manipulation du HTML et des styles. Elle permet de sélectionner
                des éléments, de gérer les événements (clics, survols...) et de créer
                des animations avec très peu de code.
            </p>
            <p>
                Elle facilite aussi les échanges de données en arrière-plan grâce à l'AJAX,
                pour mettre à jour une partie de la page sans la recharger entièrement.
                Son grand atout : un code court, lisible et compatible avec les anciens navigateurs.
            </p>
            <a href="jquery.php" class="lien-suite">Découvrir le cours jQuery &rarr;</a>
        </article>

    </section>
</main>

<?php include("footer.php"); ?>