<?php
$page_title = "Cours HTML : Balises, Structure & Sémantique | WebLab";
$meta_description = "Apprenez le HTML avec WebLab : balises, structure de page, semantique HTML5, listes, tableaux, liens et formulaires. Cours complet avec exemples pratiques.";
$meta_robots = "index, follow";
$canonical_url = "https://www.weblab-formation.sn/html.php";
?>
<?php include("header.php"); ?>
<?php include("menu.php"); ?>

<style>
    .doc-html-page * { box-sizing: border-box; }
    .doc-html-page {
        font-family: "Segoe UI", Arial, sans-serif;
        color: #222;
    }

    .doc-html-titre {
        max-width: 1200px;
        margin: 20px auto 0;
        padding: 0 20px;
        color: #2c3e50;
        font-size: 1.8rem;
        border-bottom: 3px solid #3498db;
        padding-bottom: 10px;
    }

    .doc-html-page .container {
        display: flex;
        max-width: 1200px;
        margin: 0 auto;
        align-items: stretch;
        gap: 20px;
        padding: 20px;
    }

    /* ---- Contenu (à droite) ---- */
    .doc-html-page .content {
        flex: 1;
        background: #fff;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        min-height: 500px;
    }

    .doc-html-page .theme { display: none; }
    .doc-html-page .theme.active { display: block; }

    .doc-html-page .theme h2 {
        color: #2c3e50;
        border-bottom: 3px solid #3498db;
        padding-bottom: 8px;
    }

    .doc-html-page .theme h3 {
        color: #34495e;
        margin-top: 30px;
    }

    .doc-html-page .example-block {
        margin: 15px 0 30px 0;
        border: 1px solid #ddd;
        border-radius: 6px;
        overflow: hidden;
    }

    .doc-html-page .example-label {
        background: #2c3e50;
        color: #fff;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: bold;
    }

    .doc-html-page .example-code {
        background: #1e1e1e;
        color: #d4d4d4;
        padding: 15px;
        margin: 0;
        font-family: Consolas, "Courier New", monospace;
        font-size: 13.5px;
        overflow-x: auto;
        white-space: pre;
    }

    .doc-html-page .example-result-label {
        background: #eef7ee;
        color: #2c662d;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: bold;
        border-top: 1px solid #ddd;
    }

    .doc-html-page .example-result {
        width: 100%;
        min-height: 90px;
        border: none;
        display: block;
        background: #fff;
    }

    /* ---- Tableau recap des attributs / balises ---- */
    .doc-html-page .recap-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0 30px 0;
        font-size: 14px;
    }
    .doc-html-page .recap-table th, .doc-html-page .recap-table td {
        border: 1px solid #ddd;
        padding: 8px 12px;
        text-align: left;
    }
    .doc-html-page .recap-table th {
        background: #34495e;
        color: #fff;
    }
    .doc-html-page .recap-table tr:nth-child(even) { background: #f7f9fb; }
    .doc-html-page .recap-table code {
        background: #eef3f8;
        color: #c0392b;
        padding: 2px 5px;
        border-radius: 4px;
    }

    .doc-html-page .note {
        background: #fff8e1;
        border-left: 4px solid #f0a500;
        padding: 10px 15px;
        margin: 15px 0;
        font-size: 14px;
        border-radius: 4px;
    }

    .doc-html-page .note strong { color: #8a6d00; }

    .doc-html-page .theme h4 {
        color: #34495e;
        margin-top: 22px;
        font-size: 1.05em;
    }

    /* ---- Bac a sable (editeur en direct) ---- */
    .doc-html-page .sandbox {
        border: 1px solid #ddd;
        border-radius: 6px;
        overflow: hidden;
        margin: 15px 0 10px 0;
    }

    .doc-html-page .sandbox-label {
        background: #27ae60;
        color: #fff;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: bold;
    }

    .doc-html-page .sandbox-editor {
        width: 100%;
        min-height: 130px;
        border: none;
        border-bottom: 1px solid #ddd;
        background: #1e1e1e;
        color: #d4d4d4;
        font-family: Consolas, "Courier New", monospace;
        font-size: 13.5px;
        padding: 15px;
        resize: vertical;
        display: block;
    }

    .doc-html-page .sandbox-result {
        width: 100%;
        min-height: 90px;
        border: none;
        display: block;
        background: #fff;
    }

    /* ---- Quiz rapide ---- */
    .doc-html-page .quiz-box {
        background: #f4f9ff;
        border: 1px solid #cfe3f7;
        border-radius: 8px;
        padding: 18px 22px;
        margin: 30px 0 10px 0;
    }

    .doc-html-page .quiz-box h4 {
        margin-top: 0;
        color: #2c3e50;
    }

    .doc-html-page .quiz-box .quiz-options label {
        display: block;
        margin: 6px 0;
        cursor: pointer;
    }

    .doc-html-page .quiz-check {
        margin-top: 10px;
        background: #3498db;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
    }

    .doc-html-page .quiz-check:hover { background: #2980b9; }

    .doc-html-page .quiz-feedback {
        margin-top: 10px;
        font-size: 14px;
        font-weight: bold;
        display: none;
    }

    .doc-html-page .quiz-feedback.correct { color: #2c662d; display: block; }
    .doc-html-page .quiz-feedback.wrong { color: #c0392b; display: block; }

    /* ---- Sommaire (à gauche) ---- */
    .doc-html-page .sommaire-wrap {
        display: block;
        width: 230px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        order: -1;
    }

    .doc-html-page .sommaire {
        position: sticky;
        top: 20px;
    }

    .doc-html-page .sommaire h3 {
        margin: 0;
        padding: 15px;
        background: #3498db;
        color: #fff;
        border-radius: 8px 8px 0 0;
        font-size: 15px;
    }

    .doc-html-page .sommaire ul {
        list-style: none;
        margin: 0;
        padding: 10px;
    }

    .doc-html-page .sommaire ul li a {
        display: block;
        padding: 10px 12px;
        margin-bottom: 5px;
        text-decoration: none;
        color: #333;
        border-radius: 5px;
        font-size: 14px;
        transition: 0.2s;
    }

    .doc-html-page .sommaire ul li a:hover {
        background: #ecf5fc;
    }

    .doc-html-page .sommaire ul li a.active {
        background: #3498db;
        color: #fff;
        font-weight: bold;
    }
</style>

<!--
    ==========================================================================
    Ce fichier est un FRAGMENT autonome (pas de DOCTYPE/html/head/body).
    Il est prévu pour être inséré entre le header et le footer d'un autre groupe,
    via include('contenu.php') dans une page principale (voir index.php),
    ou copié directement dans leur page finale.
    ==========================================================================
-->
<div class="doc-html-page">
<h1 class="doc-html-titre">Cours HTML : balises, structure et sémantique</h1>
<div class="container">

    <!-- ================= CONTENU PRINCIPAL ================= -->
    <div class="content">

        <!-- INTRODUCTION -->
        <section id="introduction" class="theme active">
            <h2>Introduction au HTML</h2>
            <p>
                Le <strong>HTML</strong> (HyperText Markup Language) est le langage de balisage
                standard utilisé pour structurer le contenu des pages web. Ce n'est pas un langage
                de programmation : il ne contient ni variables, ni conditions, ni boucles. Son rôle
                est uniquement de décrire la structure et le sens du contenu (titres, paragraphes,
                listes, images, formulaires, etc.), le navigateur se chargeant ensuite de l'afficher.
            </p>
            <p>
                Un document HTML est composé de <strong>balises</strong> (tags), la plupart du temps
                ouvertes et fermées : <code>&lt;p&gt;...&lt;/p&gt;</code>. Certaines balises sont
                dites "orphelines" car elles n'ont pas de fermeture, comme <code>&lt;img&gt;</code>
                ou <code>&lt;br&gt;</code>. Une balise peut aussi porter des <strong>attributs</strong>,
                qui donnent des informations supplémentaires : par exemple dans
                <code>&lt;img src="photo.jpg" alt="ma photo"&gt;</code>, <code>src</code> et
                <code>alt</code> sont des attributs.
            </p>
            <p>
                Dans cette documentation, nous allons voir en détail 5 thèmes essentiels du HTML :
                cette introduction (avec le squelette de base d'une page et les balises
                sémantiques), le texte et sa mise en forme, les listes et tableaux, les liens et
                images, ainsi que les formulaires. Pour chaque thème, un exemple de code est
                fourni, suivi directement du résultat obtenu dans le navigateur, afin de bien
                visualiser le lien entre le code et son rendu.
            </p>

            <h3>Le squelette de base d'un document HTML</h3>
            <p>
                Toute page HTML respecte un squelette obligatoire. La déclaration
                <code>&lt;!DOCTYPE html&gt;</code> indique au navigateur qu'il s'agit de HTML5.
                La balise <code>&lt;html&gt;</code> englobe tout le document, qui se divise en deux
                grandes parties :
            </p>
            <ul>
                <li><strong>&lt;head&gt;</strong> : les métadonnées (titre de l'onglet, encodage, liens CSS, etc.), invisibles pour le visiteur.</li>
                <li><strong>&lt;body&gt;</strong> : le contenu visible de la page.</li>
            </ul>

            <h4>Exemple : squelette minimal</h4>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;!DOCTYPE html&gt;
&lt;html lang="fr"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;title&gt;Ma première page&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;h1&gt;Bienvenue&lt;/h1&gt;
    &lt;p&gt;Ceci est mon premier document HTML.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;h1&gt;Bienvenue&lt;/h1&gt;&lt;p&gt;Ceci est mon premier document HTML.&lt;/p&gt;"></iframe>
            </div>

            <h4>La hiérarchie des titres : de &lt;h1&gt; à &lt;h6&gt;</h4>
            <p>
                HTML propose <strong>6 niveaux de titres</strong>, de <code>&lt;h1&gt;</code> à
                <code>&lt;h6&gt;</code>. Plus le chiffre est petit, plus le titre est important et
                plus il s'affiche gros par défaut : <code>&lt;h1&gt;</code> est le titre principal
                de la page (le plus grand, il ne doit y en avoir qu'un seul par page), suivi de
                <code>&lt;h2&gt;</code> pour les grandes sections, <code>&lt;h3&gt;</code> pour les
                sous-sections, et ainsi de suite jusqu'à <code>&lt;h6&gt;</code>, le plus petit.
                C'est comme un plan de dissertation : h1 = titre du document, h2 = grande partie,
                h3 = sous-partie, etc. Il ne faut jamais sauter un niveau juste pour l'effet visuel
                (par exemple passer de h1 à h4) : cela sert aussi au référencement (SEO) et à
                l'accessibilité pour les lecteurs d'écran.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;h1&gt;Titre niveau 1 - le plus grand&lt;/h1&gt;
&lt;h2&gt;Titre niveau 2&lt;/h2&gt;
&lt;h3&gt;Titre niveau 3&lt;/h3&gt;
&lt;h4&gt;Titre niveau 4&lt;/h4&gt;
&lt;h5&gt;Titre niveau 5&lt;/h5&gt;
&lt;h6&gt;Titre niveau 6 - le plus petit&lt;/h6&gt;
&lt;p&gt;Un simple paragraphe de texte.&lt;/p&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;h1&gt;Titre niveau 1 - le plus grand&lt;/h1&gt;&lt;h2&gt;Titre niveau 2&lt;/h2&gt;&lt;h3&gt;Titre niveau 3&lt;/h3&gt;&lt;h4&gt;Titre niveau 4&lt;/h4&gt;&lt;h5&gt;Titre niveau 5&lt;/h5&gt;&lt;h6&gt;Titre niveau 6 - le plus petit&lt;/h6&gt;&lt;p&gt;Un simple paragraphe de texte.&lt;/p&gt;"></iframe>
            </div>

            <table class="recap-table">
                <tr><th>Balise</th><th>Utilisation typique</th></tr>
                <tr><td><code>&lt;h1&gt;</code></td><td>Titre principal de la page (un seul par page)</td></tr>
                <tr><td><code>&lt;h2&gt;</code></td><td>Titre d'une grande section (ex : "Nos services")</td></tr>
                <tr><td><code>&lt;h3&gt;</code></td><td>Sous-titre à l'intérieur d'une section</td></tr>
                <tr><td><code>&lt;h4&gt; à &lt;h6&gt;</code></td><td>Sous-niveaux plus fins, rarement utilisés</td></tr>
            </table>

            <div class="note">
                <strong>Astuce :</strong> la taille visuelle d'un titre peut toujours être changée
                avec du CSS, mais le <em>niveau</em> (h1, h2, h3...) doit refléter l'importance
                réelle du contenu, pas juste la taille qu'on veut lui donner.
            </div>

            <h3>Les balises sémantiques HTML5</h3>
            <p>
                Avant HTML5, on découpait une page uniquement avec des <code>&lt;div&gt;</code>,
                sans aucune information sur le rôle de chaque bloc. Depuis HTML5, des balises
                <strong>sémantiques</strong> permettent de nommer clairement chaque zone de la page :
                le navigateur, les moteurs de recherche et les lecteurs d'écran comprennent alors
                mieux la structure, même si le rendu visuel par défaut reste proche d'un simple
                <code>&lt;div&gt;</code>.
            </p>

            <h4>Exemple : mise en page avec des balises sémantiques</h4>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;header&gt;Logo + titre du site&lt;/header&gt;
&lt;nav&gt;Accueil | HTML | CSS | Contact&lt;/nav&gt;
&lt;main&gt;
    &lt;article&gt;
        &lt;h2&gt;Titre de l'article&lt;/h2&gt;
        &lt;p&gt;Contenu de l'article...&lt;/p&gt;
    &lt;/article&gt;
    &lt;aside&gt;Liens ou publicités liés au sujet&lt;/aside&gt;
&lt;/main&gt;
&lt;footer&gt;&amp;copy; 2026 - Tous droits réservés&lt;/footer&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;div style='font-family:sans-serif'&gt;&lt;div style='background:#eee;padding:8px;border:1px dashed #999'&gt;header : Logo + titre du site&lt;/div&gt;&lt;div style='background:#e8f4fb;padding:8px;border:1px dashed #999'&gt;nav : Accueil | HTML | CSS | Contact&lt;/div&gt;&lt;div style='display:flex;gap:8px;margin-top:4px'&gt;&lt;div style='flex:3;background:#fff8ec;padding:8px;border:1px dashed #999'&gt;article : Titre de l'article + contenu...&lt;/div&gt;&lt;div style='flex:1;background:#f3eefc;padding:8px;border:1px dashed #999'&gt;aside : liens liés au sujet&lt;/div&gt;&lt;/div&gt;&lt;div style='background:#eee;padding:8px;border:1px dashed #999;margin-top:4px'&gt;footer : &amp;copy; 2026&lt;/div&gt;&lt;/div&gt;"></iframe>
            </div>

            <table class="recap-table">
                <tr><th>Balise</th><th>Rôle</th></tr>
                <tr><td><code>&lt;header&gt;</code></td><td>En-tête de la page ou d'une section (logo, titre, intro)</td></tr>
                <tr><td><code>&lt;nav&gt;</code></td><td>Bloc de liens de navigation principaux</td></tr>
                <tr><td><code>&lt;main&gt;</code></td><td>Contenu principal et unique de la page</td></tr>
                <tr><td><code>&lt;section&gt;</code></td><td>Regroupe un ensemble de contenus liés par un thème</td></tr>
                <tr><td><code>&lt;article&gt;</code></td><td>Contenu autonome (article de blog, actualité, commentaire...)</td></tr>
                <tr><td><code>&lt;aside&gt;</code></td><td>Contenu secondaire lié (encart, pub, liens connexes)</td></tr>
                <tr><td><code>&lt;footer&gt;</code></td><td>Pied de page ou d'une section (copyright, contacts)</td></tr>
            </table>

            <h3>À vous d'essayer !</h3>
            <p>
                Modifiez le code ci-dessous directement dans la zone grise : le résultat se met à
                jour automatiquement en dessous, comme un vrai bac à sable HTML.
            </p>
            <div class="sandbox">
                <div class="sandbox-label">Éditeur en direct — modifiez le code ci-dessous</div>
                <textarea class="sandbox-editor" spellcheck="false" oninput="document.getElementById('bacasable-resultat').srcdoc = this.value">&lt;h2&gt;Bonjour !&lt;/h2&gt;
&lt;p&gt;Modifie ce texte et regarde le &lt;strong&gt;résultat&lt;/strong&gt; changer juste en dessous.&lt;/p&gt;</textarea>
                <div class="example-result-label">Résultat affiché</div>
                <iframe id="bacasable-resultat" class="sandbox-result" srcdoc="&lt;h2&gt;Bonjour !&lt;/h2&gt;&lt;p&gt;Modifie ce texte et regarde le &lt;strong&gt;résultat&lt;/strong&gt; changer juste en dessous.&lt;/p&gt;"></iframe>
            </div>

            <div class="quiz-box" data-correct="b">
                <h4>🧠 Quiz rapide</h4>
                <p>Quelle balise sémantique HTML5 doit contenir le contenu principal et unique d'une page ?</p>
                <div class="quiz-options">
                    <label><input type="radio" name="quiz-intro" value="a"> <code>&lt;section&gt;</code></label>
                    <label><input type="radio" name="quiz-intro" value="b"> <code>&lt;main&gt;</code></label>
                    <label><input type="radio" name="quiz-intro" value="c"> <code>&lt;div&gt;</code></label>
                </div>
                <button type="button" class="quiz-check">Vérifier ma réponse</button>
                <div class="quiz-feedback"></div>
            </div>
        </section>

        <!-- TEXTE ET MISE EN FORME -->
        <section id="texte" class="theme">
            <h2>1. Le texte et sa mise en forme</h2>
            <p>
                HTML propose plusieurs balises pour mettre en forme du texte : le gras avec
                <code>&lt;strong&gt;</code> ou <code>&lt;b&gt;</code>, l'italique avec
                <code>&lt;em&gt;</code> ou <code>&lt;i&gt;</code>, le passage à la ligne avec
                <code>&lt;br&gt;</code>, ou encore les citations avec <code>&lt;blockquote&gt;</code>.
                La différence entre <code>&lt;strong&gt;</code> et <code>&lt;b&gt;</code> est
                sémantique : le premier indique une importance réelle du texte (utile pour
                l'accessibilité et le référencement), tandis que le second n'est qu'un effet
                visuel.
            </p>

            <h3>Exemple : gras, italique et souligné</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;p&gt;
    Ceci est &lt;strong&gt;important&lt;/strong&gt;,
    ceci est en &lt;em&gt;italique&lt;/em&gt;,
    et ceci est &lt;u&gt;souligné&lt;/u&gt;.
&lt;/p&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p&gt;Ceci est &lt;strong&gt;important&lt;/strong&gt;, ceci est en &lt;em&gt;italique&lt;/em&gt;, et ceci est &lt;u&gt;souligné&lt;/u&gt;.&lt;/p&gt;"></iframe>
            </div>

            <h3>Exemple : citation et retour à la ligne</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;p&gt;Première ligne.&lt;br&gt;Deuxième ligne.&lt;/p&gt;
&lt;blockquote&gt;
    Le HTML structure, le CSS habille, le JavaScript anime.
&lt;/blockquote&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p&gt;Première ligne.&lt;br&gt;Deuxième ligne.&lt;/p&gt;&lt;blockquote&gt;Le HTML structure, le CSS habille, le JavaScript anime.&lt;/blockquote&gt;"></iframe>
            </div>

            <h3>Exemple : surlignage, texte barré et texte inséré</h3>
            <p>
                <code>&lt;mark&gt;</code> surligne un texte (comme un stylo fluo),
                <code>&lt;del&gt;</code> indique un texte supprimé (souvent affiché barré) et
                <code>&lt;ins&gt;</code> indique un texte ajouté (souvent souligné). Très utile
                par exemple pour montrer un prix qui a changé.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;p&gt;Résultat de la recherche : &lt;mark&gt;HTML&lt;/mark&gt; est facile à apprendre.&lt;/p&gt;
&lt;p&gt;Prix : &lt;del&gt;15000 FCFA&lt;/del&gt; &lt;ins&gt;9900 FCFA&lt;/ins&gt;&lt;/p&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p&gt;Résultat de la recherche : &lt;mark&gt;HTML&lt;/mark&gt; est facile à apprendre.&lt;/p&gt;&lt;p&gt;Prix : &lt;del&gt;15000 FCFA&lt;/del&gt; &lt;ins&gt;9900 FCFA&lt;/ins&gt;&lt;/p&gt;"></iframe>
            </div>

            <h3>Exemple : indices, exposants et texte plus petit</h3>
            <p>
                <code>&lt;sub&gt;</code> place du texte en indice (ex : formules chimiques),
                <code>&lt;sup&gt;</code> en exposant (ex : puissances mathématiques), et
                <code>&lt;small&gt;</code> réduit la taille du texte (ex : mentions légales).
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;p&gt;Formule de l'eau : H&lt;sub&gt;2&lt;/sub&gt;O&lt;/p&gt;
&lt;p&gt;2&lt;sup&gt;3&lt;/sup&gt; = 8&lt;/p&gt;
&lt;p&gt;&lt;small&gt;Tous droits réservés - 2026&lt;/small&gt;&lt;/p&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p&gt;Formule de l'eau : H&lt;sub&gt;2&lt;/sub&gt;O&lt;/p&gt;&lt;p&gt;2&lt;sup&gt;3&lt;/sup&gt; = 8&lt;/p&gt;&lt;p&gt;&lt;small&gt;Tous droits réservés - 2026&lt;/small&gt;&lt;/p&gt;"></iframe>
            </div>

            <table class="recap-table">
                <tr><th>Balise</th><th>Effet</th></tr>
                <tr><td><code>&lt;strong&gt;</code></td><td>Texte important (gras + sémantique)</td></tr>
                <tr><td><code>&lt;em&gt;</code></td><td>Texte accentué (italique + sémantique)</td></tr>
                <tr><td><code>&lt;mark&gt;</code></td><td>Texte surligné</td></tr>
                <tr><td><code>&lt;del&gt; / &lt;ins&gt;</code></td><td>Texte supprimé / ajouté</td></tr>
                <tr><td><code>&lt;sub&gt; / &lt;sup&gt;</code></td><td>Indice / exposant</td></tr>
                <tr><td><code>&lt;hr&gt;</code></td><td>Ligne horizontale de séparation</td></tr>
            </table>

            <h3>Exemple : abréviation, citation en ligne et code source</h3>
            <p>
                <code>&lt;abbr&gt;</code> associe une explication à une abréviation via l'attribut
                <code>title</code> (elle apparaît en survolant le texte). <code>&lt;q&gt;</code>
                encadre une courte citation en ligne (le navigateur ajoute les guillemets tout
                seul), tandis que <code>&lt;pre&gt;</code> conserve les espaces et sauts de ligne
                tels quels, souvent combiné à <code>&lt;code&gt;</code> pour afficher un bloc de
                code source.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;p&gt;Le &lt;abbr title="HyperText Markup Language"&gt;HTML&lt;/abbr&gt; structure le web.&lt;/p&gt;
&lt;p&gt;Comme le dit le prof : &lt;q&gt;Le HTML n'est pas un langage de programmation.&lt;/q&gt;&lt;/p&gt;
&lt;pre&gt;&lt;code&gt;fonction addition(a, b) {
    return a + b;
}&lt;/code&gt;&lt;/pre&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p&gt;Le &lt;abbr title='HyperText Markup Language'&gt;HTML&lt;/abbr&gt; structure le web.&lt;/p&gt;&lt;p&gt;Comme le dit le prof : &lt;q&gt;Le HTML n'est pas un langage de programmation.&lt;/q&gt;&lt;/p&gt;&lt;pre style='background:#f4f4f4;padding:8px;border-radius:4px'&gt;&lt;code&gt;fonction addition(a, b) {&#10;    return a + b;&#10;}&lt;/code&gt;&lt;/pre&gt;"></iframe>
            </div>

            <div class="quiz-box" data-correct="a">
                <h4>🧠 Quiz rapide</h4>
                <p>Quelle balise permet d'afficher un texte en le surlignant, comme avec un stylo fluo ?</p>
                <div class="quiz-options">
                    <label><input type="radio" name="quiz-texte" value="a"> <code>&lt;mark&gt;</code></label>
                    <label><input type="radio" name="quiz-texte" value="b"> <code>&lt;em&gt;</code></label>
                    <label><input type="radio" name="quiz-texte" value="c"> <code>&lt;small&gt;</code></label>
                </div>
                <button type="button" class="quiz-check">Vérifier ma réponse</button>
                <div class="quiz-feedback"></div>
            </div>
        </section>

        <!-- LISTES ET TABLEAUX -->
        <section id="listes-tableaux" class="theme">
            <h2>2. Les listes et les tableaux</h2>
            <p>
                Il existe deux types de listes en HTML : la liste non ordonnée
                <code>&lt;ul&gt;</code> (à puces) et la liste ordonnée <code>&lt;ol&gt;</code>
                (numérotée). Chaque élément est placé dans une balise <code>&lt;li&gt;</code>.
                Les tableaux, eux, sont construits avec <code>&lt;table&gt;</code>, les lignes
                avec <code>&lt;tr&gt;</code>, les en-têtes avec <code>&lt;th&gt;</code> et les
                cellules avec <code>&lt;td&gt;</code>.
            </p>

            <h3>Exemple : liste à puces et liste numérotée</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;ul&gt;
    &lt;li&gt;HTML&lt;/li&gt;
    &lt;li&gt;CSS&lt;/li&gt;
    &lt;li&gt;JavaScript&lt;/li&gt;
&lt;/ul&gt;

&lt;ol&gt;
    &lt;li&gt;Ouvrir le fichier&lt;/li&gt;
    &lt;li&gt;Écrire le code&lt;/li&gt;
    &lt;li&gt;Enregistrer&lt;/li&gt;
&lt;/ol&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;ul&gt;&lt;li&gt;HTML&lt;/li&gt;&lt;li&gt;CSS&lt;/li&gt;&lt;li&gt;JavaScript&lt;/li&gt;&lt;/ul&gt;&lt;ol&gt;&lt;li&gt;Ouvrir le fichier&lt;/li&gt;&lt;li&gt;Écrire le code&lt;/li&gt;&lt;li&gt;Enregistrer&lt;/li&gt;&lt;/ol&gt;"></iframe>
            </div>

            <h3>Exemple : liste imbriquée (sous-liste)</h3>
            <p>
                On peut placer une liste à l'intérieur d'un <code>&lt;li&gt;</code> pour créer des
                sous-catégories, comme un sommaire avec des sous-parties.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;ul&gt;
    &lt;li&gt;Langages Front-end
        &lt;ul&gt;
            &lt;li&gt;HTML&lt;/li&gt;
            &lt;li&gt;CSS&lt;/li&gt;
            &lt;li&gt;JavaScript&lt;/li&gt;
        &lt;/ul&gt;
    &lt;/li&gt;
    &lt;li&gt;Langages Back-end
        &lt;ul&gt;
            &lt;li&gt;PHP&lt;/li&gt;
            &lt;li&gt;Python&lt;/li&gt;
        &lt;/ul&gt;
    &lt;/li&gt;
&lt;/ul&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;ul&gt;&lt;li&gt;Langages Front-end&lt;ul&gt;&lt;li&gt;HTML&lt;/li&gt;&lt;li&gt;CSS&lt;/li&gt;&lt;li&gt;JavaScript&lt;/li&gt;&lt;/ul&gt;&lt;/li&gt;&lt;li&gt;Langages Back-end&lt;ul&gt;&lt;li&gt;PHP&lt;/li&gt;&lt;li&gt;Python&lt;/li&gt;&lt;/ul&gt;&lt;/li&gt;&lt;/ul&gt;"></iframe>
            </div>

            <h3>Exemple : liste de définitions</h3>
            <p>
                Moins connue, la liste de définitions associe un terme <code>&lt;dt&gt;</code> à sa
                description <code>&lt;dd&gt;</code>, le tout dans une balise <code>&lt;dl&gt;</code>.
                Pratique pour un glossaire ou une FAQ.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;dl&gt;
    &lt;dt&gt;HTML&lt;/dt&gt;
    &lt;dd&gt;Langage de structuration des pages web&lt;/dd&gt;

    &lt;dt&gt;CSS&lt;/dt&gt;
    &lt;dd&gt;Langage de mise en forme visuelle&lt;/dd&gt;
&lt;/dl&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;dl&gt;&lt;dt&gt;&lt;b&gt;HTML&lt;/b&gt;&lt;/dt&gt;&lt;dd&gt;Langage de structuration des pages web&lt;/dd&gt;&lt;dt&gt;&lt;b&gt;CSS&lt;/b&gt;&lt;/dt&gt;&lt;dd&gt;Langage de mise en forme visuelle&lt;/dd&gt;&lt;/dl&gt;"></iframe>
            </div>

            <h3>Exemple : tableau simple</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;table border="1"&gt;
    &lt;tr&gt;
        &lt;th&gt;Nom&lt;/th&gt;
        &lt;th&gt;Filière&lt;/th&gt;
    &lt;/tr&gt;
    &lt;tr&gt;
        &lt;td&gt;Papis&lt;/td&gt;
        &lt;td&gt;IGL3&lt;/td&gt;
    &lt;/tr&gt;
&lt;/table&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;table border=&quot;1&quot; style=&quot;border-collapse:collapse&quot;&gt;&lt;tr&gt;&lt;th&gt;Nom&lt;/th&gt;&lt;th&gt;Filière&lt;/th&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;Papis&lt;/td&gt;&lt;td&gt;IGL3&lt;/td&gt;&lt;/tr&gt;&lt;/table&gt;"></iframe>
            </div>

            <h3>Exemple : tableau complet avec thead/tbody et fusion de cellules</h3>
            <p>
                Dans un vrai projet, on structure le tableau avec <code>&lt;thead&gt;</code> (l'en-tête)
                et <code>&lt;tbody&gt;</code> (le corps). L'attribut <code>colspan</code> permet de
                fusionner plusieurs colonnes.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;table border="1"&gt;
    &lt;thead&gt;
        &lt;tr&gt;
            &lt;th colspan="2"&gt;Étudiant&lt;/th&gt;
            &lt;th&gt;Note&lt;/th&gt;
        &lt;/tr&gt;
    &lt;/thead&gt;
    &lt;tbody&gt;
        &lt;tr&gt;
            &lt;td&gt;Awa&lt;/td&gt;
            &lt;td&gt;Diop&lt;/td&gt;
            &lt;td&gt;16/20&lt;/td&gt;
        &lt;/tr&gt;
        &lt;tr&gt;
            &lt;td&gt;Moussa&lt;/td&gt;
            &lt;td&gt;Ndiaye&lt;/td&gt;
            &lt;td&gt;14/20&lt;/td&gt;
        &lt;/tr&gt;
    &lt;/tbody&gt;
&lt;/table&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;table border=&quot;1&quot; style=&quot;border-collapse:collapse&quot;&gt;&lt;thead&gt;&lt;tr&gt;&lt;th colspan='2'&gt;Étudiant&lt;/th&gt;&lt;th&gt;Note&lt;/th&gt;&lt;/tr&gt;&lt;/thead&gt;&lt;tbody&gt;&lt;tr&gt;&lt;td&gt;Awa&lt;/td&gt;&lt;td&gt;Diop&lt;/td&gt;&lt;td&gt;16/20&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;Moussa&lt;/td&gt;&lt;td&gt;Ndiaye&lt;/td&gt;&lt;td&gt;14/20&lt;/td&gt;&lt;/tr&gt;&lt;/tbody&gt;&lt;/table&gt;"></iframe>
            </div>

            <div class="note">
                <strong>Accessibilité :</strong> pensez à ajouter une <code>&lt;caption&gt;</code>
                juste après <code>&lt;table&gt;</code> pour donner un titre au tableau, et l'attribut
                <code>scope="col"</code> ou <code>scope="row"</code> sur les <code>&lt;th&gt;</code>
                pour préciser si l'en-tête décrit une colonne ou une ligne. Les lecteurs d'écran
                s'appuient sur ces informations pour annoncer correctement le contenu des cellules.
            </div>

            <div class="quiz-box" data-correct="c">
                <h4>🧠 Quiz rapide</h4>
                <p>Quelle balise permet de fusionner deux colonnes dans un tableau ?</p>
                <div class="quiz-options">
                    <label><input type="radio" name="quiz-listes" value="a"> <code>rowspan</code></label>
                    <label><input type="radio" name="quiz-listes" value="b"> <code>merge</code></label>
                    <label><input type="radio" name="quiz-listes" value="c"> <code>colspan</code></label>
                </div>
                <button type="button" class="quiz-check">Vérifier ma réponse</button>
                <div class="quiz-feedback"></div>
            </div>
        </section>

        <!-- LIENS ET IMAGES -->
        <section id="liens-images" class="theme">
            <h2>3. Les liens et les images</h2>
            <p>
                La balise <code>&lt;a&gt;</code> (ancre) permet de créer un lien hypertexte grâce
                à l'attribut <code>href</code>. L'attribut <code>target="_blank"</code> permet
                d'ouvrir le lien dans un nouvel onglet. La balise <code>&lt;img&gt;</code> insère
                une image via l'attribut <code>src</code>, et l'attribut <code>alt</code> fournit
                un texte alternatif, essentiel pour l'accessibilité et le référencement.
            </p>

            <h3>Exemple : lien hypertexte externe</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;a href="https://www.w3.org/html/" target="_blank"&gt;
    Visiter le site officiel du HTML (W3C)
&lt;/a&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;a href='https://www.w3.org/html/' target='_blank'&gt;Visiter le site officiel du HTML (W3C)&lt;/a&gt;"></iframe>
            </div>

            <h3>Exemple : lien vers une adresse e-mail et lien interne</h3>
            <p>
                Avec <code>mailto:</code>, un clic sur le lien ouvre directement le logiciel de
                messagerie. Un lien qui commence par <code>#</code> pointe vers un élément de la
                <strong>même page</strong> (utile pour un sommaire, comme le menu de cette page !).
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;a href="mailto:contact@monsite.com"&gt;Nous écrire&lt;/a&gt;
&lt;a href="#introduction"&gt;Revenir en haut de page&lt;/a&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;a href='mailto:contact@monsite.com'&gt;Nous écrire&lt;/a&gt;&lt;br&gt;&lt;a href='#'&gt;Revenir en haut de page&lt;/a&gt;"></iframe>
            </div>

            <h3>Exemple : image avec texte alternatif</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;img src="logo.png" alt="Logo de l'école" width="120"&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p style='color:#777'&gt;[Image non chargée — le navigateur affiche alors le texte alternatif : &lt;em&gt;Logo de l'école&lt;/em&gt;]&lt;/p&gt;"></iframe>
            </div>

            <h3>Exemple : image cliquable (image + lien) et légende</h3>
            <p>
                On peut transformer une image en lien en la plaçant simplement à l'intérieur d'une
                balise <code>&lt;a&gt;</code>. La balise <code>&lt;figure&gt;</code>, associée à
                <code>&lt;figcaption&gt;</code>, permet quant à elle d'ajouter une légende à une
                image de façon sémantique.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;a href="https://www.w3.org/html/" target="_blank"&gt;
    &lt;img src="logo-html.png" alt="Logo HTML" width="100"&gt;
&lt;/a&gt;

&lt;figure&gt;
    &lt;img src="ecran.png" alt="Capture d'écran du site" width="200"&gt;
    &lt;figcaption&gt;Figure 1 - Aperçu de la page d'accueil&lt;/figcaption&gt;
&lt;/figure&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p style='color:#777'&gt;[Image cliquable non chargée - elle amènerait vers le site officiel du HTML]&lt;/p&gt;&lt;figure style='margin:0'&gt;&lt;div style='color:#777'&gt;[Image non chargée]&lt;/div&gt;&lt;figcaption style='font-size:13px;color:#555'&gt;Figure 1 - Aperçu de la page d'accueil&lt;/figcaption&gt;&lt;/figure&gt;"></iframe>
            </div>

            <table class="recap-table">
                <tr><th>Attribut</th><th>Rôle</th></tr>
                <tr><td><code>href</code></td><td>Adresse de destination du lien</td></tr>
                <tr><td><code>target="_blank"</code></td><td>Ouvre le lien dans un nouvel onglet</td></tr>
                <tr><td><code>src</code></td><td>Chemin vers le fichier image</td></tr>
                <tr><td><code>alt</code></td><td>Texte alternatif si l'image ne charge pas</td></tr>
                <tr><td><code>width / height</code></td><td>Dimensions de l'image</td></tr>
            </table>

            <h3>Chemins relatifs et chemins absolus</h3>
            <p>
                Un chemin <strong>absolu</strong> donne l'adresse complète d'une ressource (ex :
                <code>https://monsite.com/images/logo.png</code>), utile pour un fichier hébergé
                ailleurs. Un chemin <strong>relatif</strong> se repère depuis la page actuelle (ex :
                <code>images/logo.png</code> pour un sous-dossier, ou <code>../logo.png</code> pour
                remonter d'un dossier) : c'est ce qu'on utilise le plus souvent à l'intérieur d'un
                même site, car le site fonctionne alors même si on change de nom de domaine.
            </p>

            <h3>Formats d'image et images responsives</h3>
            <p>
                Le choix du format d'image influence le poids et la qualité de la page. Pour les
                écrans de tailles différentes (mobile, tablette, ordinateur), la balise
                <code>&lt;picture&gt;</code> permet de proposer plusieurs images et de laisser le
                navigateur choisir la plus adaptée selon la largeur de l'écran.
            </p>
            <table class="recap-table">
                <tr><th>Format</th><th>Quand l'utiliser</th></tr>
                <tr><td><code>.jpg</code></td><td>Photos avec beaucoup de couleurs, compression avec perte</td></tr>
                <tr><td><code>.png</code></td><td>Logos, images avec transparence, sans perte de qualité</td></tr>
                <tr><td><code>.svg</code></td><td>Icônes et illustrations vectorielles, redimensionnables sans perte</td></tr>
                <tr><td><code>.webp</code></td><td>Format moderne, très léger, qualité proche du jpg/png</td></tr>
            </table>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;picture&gt;
    &lt;source media="(max-width: 600px)" srcset="logo-mobile.png"&gt;
    &lt;img src="logo-desktop.png" alt="Logo du site"&gt;
&lt;/picture&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p style='color:#777'&gt;[Le navigateur choisit automatiquement logo-mobile.png sur petit écran, sinon logo-desktop.png]&lt;/p&gt;"></iframe>
            </div>

            <div class="quiz-box" data-correct="b">
                <h4>🧠 Quiz rapide</h4>
                <p>Quel attribut de <code>&lt;img&gt;</code> est indispensable pour l'accessibilité ?</p>
                <div class="quiz-options">
                    <label><input type="radio" name="quiz-liens" value="a"> <code>width</code></label>
                    <label><input type="radio" name="quiz-liens" value="b"> <code>alt</code></label>
                    <label><input type="radio" name="quiz-liens" value="c"> <code>target</code></label>
                </div>
                <button type="button" class="quiz-check">Vérifier ma réponse</button>
                <div class="quiz-feedback"></div>
            </div>
        </section>

        <!-- FORMULAIRES -->
        <section id="formulaires" class="theme">
            <h2>4. Les formulaires HTML</h2>
            <p>
                Un formulaire est défini par la balise <code>&lt;form&gt;</code>, avec les
                attributs <code>action</code> (page qui traitera les données, souvent un fichier
                PHP) et <code>method</code> (<code>GET</code> pour des données visibles dans
                l'URL, ou <code>POST</code> pour des données envoyées de façon invisible, comme un
                mot de passe). Chaque champ de saisie utilise <code>&lt;input&gt;</code> avec un
                attribut <code>type</code> différent selon la donnée attendue. Il est recommandé
                d'associer chaque champ à une balise <code>&lt;label&gt;</code> pour
                l'accessibilité : cliquer sur le label active alors automatiquement le champ.
            </p>

            <h3>Exemple : formulaire de connexion</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;form action="traitement.php" method="POST"&gt;
    &lt;label for="email"&gt;Email :&lt;/label&gt;
    &lt;input type="email" id="email" name="email" placeholder="ex: nom@mail.com" required&gt;&lt;br&gt;&lt;br&gt;

    &lt;label for="mdp"&gt;Mot de passe :&lt;/label&gt;
    &lt;input type="password" id="mdp" name="mdp" required&gt;&lt;br&gt;&lt;br&gt;

    &lt;button type="submit"&gt;Se connecter&lt;/button&gt;
&lt;/form&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;form&gt;&lt;label for='email'&gt;Email :&lt;/label&gt; &lt;input type='email' id='email' placeholder='ex: nom@mail.com'&gt;&lt;br&gt;&lt;br&gt;&lt;label for='mdp'&gt;Mot de passe :&lt;/label&gt; &lt;input type='password' id='mdp'&gt;&lt;br&gt;&lt;br&gt;&lt;button&gt;Se connecter&lt;/button&gt;&lt;/form&gt;"></iframe>
            </div>

            <h3>Exemple : cases à cocher et boutons radio</h3>
            <p>
                Les boutons <code>radio</code> partageant le même <code>name</code> forment un
                groupe où <strong>un seul choix</strong> est possible. Les <code>checkbox</code>
                sont indépendantes : on peut en cocher <strong>plusieurs à la fois</strong>.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;p&gt;Genre :&lt;/p&gt;
&lt;input type="radio" name="genre" id="h"&gt;
&lt;label for="h"&gt;Homme&lt;/label&gt;
&lt;input type="radio" name="genre" id="f"&gt;
&lt;label for="f"&gt;Femme&lt;/label&gt;

&lt;p&gt;Langages que vous connaissez :&lt;/p&gt;
&lt;input type="checkbox" id="c1" name="langages[]" value="html"&gt;
&lt;label for="c1"&gt;HTML&lt;/label&gt;
&lt;input type="checkbox" id="c2" name="langages[]" value="css"&gt;
&lt;label for="c2"&gt;CSS&lt;/label&gt;
&lt;input type="checkbox" id="c3" name="langages[]" value="php"&gt;
&lt;label for="c3"&gt;PHP&lt;/label&gt;

&lt;p&gt;
    &lt;input type="checkbox" id="cgu"&gt;
    &lt;label for="cgu"&gt;J'accepte les conditions&lt;/label&gt;
&lt;/p&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;p&gt;Genre :&lt;/p&gt;&lt;input type='radio' name='genre' id='h'&gt;&lt;label for='h'&gt;Homme&lt;/label&gt; &lt;input type='radio' name='genre' id='f'&gt;&lt;label for='f'&gt;Femme&lt;/label&gt;&lt;p&gt;Langages que vous connaissez :&lt;/p&gt;&lt;input type='checkbox' id='c1'&gt;&lt;label for='c1'&gt;HTML&lt;/label&gt; &lt;input type='checkbox' id='c2'&gt;&lt;label for='c2'&gt;CSS&lt;/label&gt; &lt;input type='checkbox' id='c3'&gt;&lt;label for='c3'&gt;PHP&lt;/label&gt;&lt;p&gt;&lt;input type='checkbox' id='cgu'&gt;&lt;label for='cgu'&gt;J'accepte les conditions&lt;/label&gt;&lt;/p&gt;"></iframe>
            </div>

            <h3>Exemple : liste déroulante (select)</h3>
            <p>
                La balise <code>&lt;select&gt;</code> affiche une liste déroulante, chaque
                <code>&lt;option&gt;</code> étant un choix possible. L'attribut <code>selected</code>
                pré-sélectionne une option.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;label for="filiere"&gt;Filière :&lt;/label&gt;
&lt;select id="filiere" name="filiere"&gt;
    &lt;option value=""&gt;-- Choisissez --&lt;/option&gt;
    &lt;option value="igl"&gt;Informatique de Gestion (IGL)&lt;/option&gt;
    &lt;option value="rt" selected&gt;Réseaux et Télécoms (RT)&lt;/option&gt;
    &lt;option value="gc"&gt;Génie Civil&lt;/option&gt;
&lt;/select&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;label for='filiere'&gt;Filière :&lt;/label&gt; &lt;select id='filiere'&gt;&lt;option&gt;-- Choisissez --&lt;/option&gt;&lt;option&gt;Informatique de Gestion (IGL)&lt;/option&gt;&lt;option selected&gt;Réseaux et Télécoms (RT)&lt;/option&gt;&lt;option&gt;Génie Civil&lt;/option&gt;&lt;/select&gt;"></iframe>
            </div>

            <h3>Exemple : zone de texte, date, nombre et curseur</h3>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;label for="msg"&gt;Message :&lt;/label&gt;&lt;br&gt;
&lt;textarea id="msg" name="msg" rows="3" placeholder="Écrivez votre message ici..."&gt;&lt;/textarea&gt;&lt;br&gt;&lt;br&gt;

&lt;label for="naissance"&gt;Date de naissance :&lt;/label&gt;
&lt;input type="date" id="naissance" name="naissance"&gt;&lt;br&gt;&lt;br&gt;

&lt;label for="age"&gt;Âge :&lt;/label&gt;
&lt;input type="number" id="age" name="age" min="0" max="99"&gt;&lt;br&gt;&lt;br&gt;

&lt;label for="niveau"&gt;Niveau de satisfaction :&lt;/label&gt;
&lt;input type="range" id="niveau" name="niveau" min="0" max="10"&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;label for='msg'&gt;Message :&lt;/label&gt;&lt;br&gt;&lt;textarea id='msg' rows='3' placeholder='Écrivez votre message ici...' style='width:90%'&gt;&lt;/textarea&gt;&lt;br&gt;&lt;br&gt;&lt;label for='naissance'&gt;Date de naissance :&lt;/label&gt; &lt;input type='date' id='naissance'&gt;&lt;br&gt;&lt;br&gt;&lt;label for='age'&gt;Âge :&lt;/label&gt; &lt;input type='number' id='age' min='0' max='99' style='width:70px'&gt;&lt;br&gt;&lt;br&gt;&lt;label for='niveau'&gt;Niveau de satisfaction :&lt;/label&gt; &lt;input type='range' id='niveau' min='0' max='10'&gt;"></iframe>
            </div>

            <h3>Exemple : formulaire complet d'inscription (fieldset + tous les champs)</h3>
            <p>
                Voici un formulaire plus complet regroupant plusieurs champs à l'intérieur d'un
                <code>&lt;fieldset&gt;</code>, qui permet de dessiner un cadre autour d'un groupe
                de champs, avec une <code>&lt;legend&gt;</code> comme titre du cadre.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;form action="inscription.php" method="POST"&gt;
    &lt;fieldset&gt;
        &lt;legend&gt;Formulaire d'inscription&lt;/legend&gt;

        &lt;label for="nom"&gt;Nom complet :&lt;/label&gt;
        &lt;input type="text" id="nom" name="nom" required&gt;&lt;br&gt;&lt;br&gt;

        &lt;label for="tel"&gt;Téléphone :&lt;/label&gt;
        &lt;input type="tel" id="tel" name="tel" placeholder="77 000 00 00"&gt;&lt;br&gt;&lt;br&gt;

        &lt;label for="filiere2"&gt;Filière :&lt;/label&gt;
        &lt;select id="filiere2" name="filiere"&gt;
            &lt;option&gt;IGL&lt;/option&gt;
            &lt;option&gt;RT&lt;/option&gt;
        &lt;/select&gt;&lt;br&gt;&lt;br&gt;

        &lt;label for="photo"&gt;Photo de profil :&lt;/label&gt;
        &lt;input type="file" id="photo" name="photo"&gt;&lt;br&gt;&lt;br&gt;

        &lt;input type="checkbox" id="cgu2" required&gt;
        &lt;label for="cgu2"&gt;J'accepte les conditions&lt;/label&gt;&lt;br&gt;&lt;br&gt;

        &lt;button type="submit"&gt;S'inscrire&lt;/button&gt;
        &lt;button type="reset"&gt;Réinitialiser&lt;/button&gt;
    &lt;/fieldset&gt;
&lt;/form&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" style="min-height:260px" srcdoc="&lt;form&gt;&lt;fieldset&gt;&lt;legend&gt;Formulaire d'inscription&lt;/legend&gt;&lt;label for='nom'&gt;Nom complet :&lt;/label&gt; &lt;input type='text' id='nom'&gt;&lt;br&gt;&lt;br&gt;&lt;label for='tel'&gt;Téléphone :&lt;/label&gt; &lt;input type='tel' id='tel' placeholder='77 000 00 00'&gt;&lt;br&gt;&lt;br&gt;&lt;label for='filiere2'&gt;Filière :&lt;/label&gt; &lt;select id='filiere2'&gt;&lt;option&gt;IGL&lt;/option&gt;&lt;option&gt;RT&lt;/option&gt;&lt;/select&gt;&lt;br&gt;&lt;br&gt;&lt;label for='photo'&gt;Photo de profil :&lt;/label&gt; &lt;input type='file' id='photo'&gt;&lt;br&gt;&lt;br&gt;&lt;input type='checkbox' id='cgu2'&gt;&lt;label for='cgu2'&gt;J'accepte les conditions&lt;/label&gt;&lt;br&gt;&lt;br&gt;&lt;button&gt;S'inscrire&lt;/button&gt; &lt;button&gt;Réinitialiser&lt;/button&gt;&lt;/fieldset&gt;&lt;/form&gt;"></iframe>
            </div>

            <table class="recap-table">
                <tr><th>type d'input</th><th>Utilisation</th></tr>
                <tr><td><code>text</code></td><td>Texte libre sur une ligne (nom, pseudo...)</td></tr>
                <tr><td><code>email</code></td><td>Adresse email, avec vérification automatique du format</td></tr>
                <tr><td><code>password</code></td><td>Mot de passe, caractères masqués</td></tr>
                <tr><td><code>number</code></td><td>Valeur numérique, avec min/max</td></tr>
                <tr><td><code>date</code></td><td>Sélecteur de date natif</td></tr>
                <tr><td><code>tel</code></td><td>Numéro de téléphone</td></tr>
                <tr><td><code>range</code></td><td>Curseur pour choisir une valeur dans un intervalle</td></tr>
                <tr><td><code>file</code></td><td>Envoi d'un fichier (photo, document...)</td></tr>
                <tr><td><code>checkbox</code></td><td>Case à cocher, choix multiples possibles</td></tr>
                <tr><td><code>radio</code></td><td>Bouton radio, un seul choix par groupe</td></tr>
                <tr><td><code>submit</code></td><td>Bouton qui envoie le formulaire</td></tr>
            </table>

            <div class="note">
                <strong>À retenir :</strong> l'attribut <code>required</code> empêche l'envoi du
                formulaire si le champ est vide, et <code>placeholder</code> affiche un texte
                d'exemple qui disparaît dès que l'utilisateur commence à taper.
            </div>

            <h3>Exemple : suggestions de saisie et validation par motif</h3>
            <p>
                <code>&lt;datalist&gt;</code> propose des suggestions de saisie tout en laissant
                l'utilisateur taper autre chose (contrairement à <code>&lt;select&gt;</code>).
                L'attribut <code>pattern</code> impose au texte de respecter une expression
                régulière avant de pouvoir valider le formulaire, sans écrire une seule ligne de
                JavaScript.
            </p>
            <div class="example-block">
                <div class="example-label">Code HTML</div>
                <pre class="example-code">&lt;label for="ville"&gt;Ville :&lt;/label&gt;
&lt;input type="text" id="ville" list="villes"&gt;
&lt;datalist id="villes"&gt;
    &lt;option value="Dakar"&gt;
    &lt;option value="Thiès"&gt;
    &lt;option value="Saint-Louis"&gt;
&lt;/datalist&gt;&lt;br&gt;&lt;br&gt;

&lt;label for="matricule"&gt;Matricule (4 chiffres) :&lt;/label&gt;
&lt;input type="text" id="matricule" pattern="[0-9]{4}" title="4 chiffres exactement" required&gt;</pre>
                <div class="example-result-label">Résultat affiché</div>
                <iframe class="example-result" srcdoc="&lt;label for='ville'&gt;Ville :&lt;/label&gt; &lt;input type='text' id='ville' list='villes'&gt;&lt;datalist id='villes'&gt;&lt;option value='Dakar'&gt;&lt;option value='Thiès'&gt;&lt;option value='Saint-Louis'&gt;&lt;/datalist&gt;&lt;br&gt;&lt;br&gt;&lt;label for='matricule'&gt;Matricule (4 chiffres) :&lt;/label&gt; &lt;input type='text' id='matricule' pattern='[0-9]{4}' title='4 chiffres exactement'&gt;"></iframe>
            </div>

            <div class="note">
                <strong>Validation native :</strong> avec <code>required</code>, <code>pattern</code>,
                <code>min</code>/<code>max</code> ou <code>type="email"</code>, le navigateur
                vérifie lui-même le contenu du champ et affiche un message d'erreur automatique si
                le formulaire est envoyé sans respecter la règle — aucun JavaScript n'est
                nécessaire pour ces vérifications de base.
            </div>

            <div class="quiz-box" data-correct="a">
                <h4>🧠 Quiz rapide</h4>
                <p>Quel attribut de <code>&lt;input&gt;</code> impose un format précis via une expression régulière ?</p>
                <div class="quiz-options">
                    <label><input type="radio" name="quiz-form" value="a"> <code>pattern</code></label>
                    <label><input type="radio" name="quiz-form" value="b"> <code>placeholder</code></label>
                    <label><input type="radio" name="quiz-form" value="c"> <code>autocomplete</code></label>
                </div>
                <button type="button" class="quiz-check">Vérifier ma réponse</button>
                <div class="quiz-feedback"></div>
            </div>
        </section>

    </div>

    <!-- ================= SOMMAIRE (à gauche) ================= -->
    <div class="sommaire-wrap">
        <nav class="sommaire">
            <h3>Sommaire</h3>
            <ul>
                <li><a href="#" class="menu-link active" data-target="introduction">Introduction</a></li>
                <li><a href="#" class="menu-link" data-target="texte">1. Texte &amp; mise en forme</a></li>
                <li><a href="#" class="menu-link" data-target="listes-tableaux">2. Listes &amp; tableaux</a></li>
                <li><a href="#" class="menu-link" data-target="liens-images">3. Liens &amp; images</a></li>
                <li><a href="#" class="menu-link" data-target="formulaires">4. Formulaires</a></li>
            </ul>
        </nav>
    </div>

</div>
</div>

<script>
(function () {
    const scope = document.currentScript.previousElementSibling;
    const links = scope.querySelectorAll('.menu-link');
    const themes = scope.querySelectorAll('.theme');

    links.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const target = this.getAttribute('data-target');

            themes.forEach(t => t.classList.remove('active'));
            scope.querySelector('#' + target).classList.add('active');

            links.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });

    const quizzes = scope.querySelectorAll('.quiz-box');
    quizzes.forEach(quiz => {
        const correct = quiz.getAttribute('data-correct');
        const button = quiz.querySelector('.quiz-check');
        const feedback = quiz.querySelector('.quiz-feedback');

        button.addEventListener('click', function () {
            const checked = quiz.querySelector('input[type="radio"]:checked');
            feedback.classList.remove('correct', 'wrong');

            if (!checked) {
                feedback.textContent = 'Sélectionnez une réponse avant de vérifier.';
                feedback.classList.add('wrong');
                return;
            }

            if (checked.value === correct) {
                feedback.textContent = '✔ Bonne réponse !';
                feedback.classList.add('correct');
            } else {
                feedback.textContent = '✘ Pas tout à fait, essayez encore.';
                feedback.classList.add('wrong');
            }
        });
    });
})();
</script>

<?php
// TP3 - Donnees structurees JSON-LD (schema.org)
// Type "TechArticle" retenu car cette page est un article/tutoriel technique,
// pas une fiche produit : pas de prix ni de note a afficher (donnee inexistante = pas de balisage).
$json_ld = [
    "@context" => "https://schema.org",
    "@type" => "TechArticle",
    "headline" => "Cours HTML : balises, structure et sémantique",
    "description" => $meta_description,
    "image" => "https://www.weblab-formation.sn/weblab-banniere.svg",
    "url" => $canonical_url,
    "inLanguage" => "fr",
    "author" => [
        "@type" => "Organization",
        "name" => "WebLab"
    ],
    "publisher" => [
        "@type" => "Organization",
        "name" => "WebLab",
        "logo" => [
            "@type" => "ImageObject",
            "url" => "https://www.weblab-formation.sn/weblab-banniere.svg"
        ]
    ],
    "mainEntityOfPage" => [
        "@type" => "WebPage",
        "@id" => $canonical_url
    ]
];
?>
<script type="application/ld+json">
<?php echo json_encode($json_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>

<?php include("footer.php"); ?>
