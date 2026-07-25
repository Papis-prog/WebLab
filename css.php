<?php
$page_title = "Cours CSS : Sélecteurs, Flexbox, Animations | WebLab";
$meta_description = "Apprenez le CSS avec WebLab : sélecteurs, mise en forme, Flexbox et animations CSS. Cours complet avec exemples de code commentés.";
$meta_robots = "index, follow";
$canonical_url = "https://www.weblab-formation.sn/css.php";
?>
<?php include("header.php"); ?>
<?php include("menu.php"); ?>
    <style>
        /* ====================================================
           RESET & BASE
        ==================================================== */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #F5F7FA;
            color: #1A1A2E;
            font-size: 15px;
            line-height: 1.7;
        }



        /* ====================================================
           MISE EN PAGE PRINCIPALE
        ==================================================== */
        .page-wrapper {
            display: flex;
            min-height: calc(100vh - 50px);
        }

        /* ====================================================
           SIDEBAR — SOUS-MENUS CSS
        ==================================================== */
        .sidebar {
            width: 250px;
            min-width: 250px;
            background: #1A3C6E;
            position: relative; /* default; script will position under the main nav */
            top: auto;
            height: auto;
            overflow: visible; /* no internal scrollbar */
            padding: 0;
        }

        .sidebar-titre {
            background: #04AA6D;
            color: #fff;
            text-align: center;
            padding: 18px 12px;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar nav ul {
            list-style: none;
            padding: 10px 0;
        }

        .sidebar nav ul li a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #C8D8EE;
            text-decoration: none;
            padding: 12px 22px;
            font-size: 14px;
            border-left: 4px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar nav ul li a:hover,
        .sidebar nav ul li a.active {
            background: rgba(4, 170, 109, 0.15);
            color: #04AA6D;
            border-left-color: #04AA6D;
        }

        .sidebar nav ul li a .num {
            background: rgba(4, 170, 109, 0.25);
            color: #04AA6D;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .sidebar-sep {
            height: 1px;
            background: rgba(255,255,255,0.08);
            margin: 6px 16px;
        }

        /* ====================================================
           CONTENU PRINCIPAL
        ==================================================== */
        .main-content {
            flex: 1;
            padding: 0 40px 60px 40px;
            max-width: 900px;
        }

        /* ====================================================
           EN-TÊTE DE LA PAGE
        ==================================================== */
        .page-header {
            background: linear-gradient(135deg, #1A3C6E 0%, #2980B9 100%);
            color: #fff;
            padding: 40px 40px 30px 40px;
            margin: 0 -40px 40px -40px;
        }

        .page-header h1 {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .page-header h1 span {
            color: #04AA6D;
        }

        .page-header p {
            margin-top: 10px;
            font-size: 15px;
            opacity: 0.85;
            max-width: 600px;
        }

        .breadcrumb {
            font-size: 12px;
            opacity: 0.65;
            margin-bottom: 10px;
        }

        /* ====================================================
           SECTIONS THÈMES
        ==================================================== */
        .theme-section {
            background: #fff;
            border-radius: 10px;
            padding: 36px;
            margin-bottom: 40px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            scroll-margin-top: 20px;
        }

        .theme-section h2 {
            font-size: 24px;
            color: #1A3C6E;
            font-weight: 700;
            padding-bottom: 12px;
            border-bottom: 3px solid #04AA6D;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .theme-section h2 .badge {
            background: #04AA6D;
            color: #fff;
            font-size: 13px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .theme-section h3 {
            font-size: 16px;
            color: #2980B9;
            margin: 24px 0 8px 0;
            font-weight: 600;
        }

        .theme-section p {
            margin-bottom: 12px;
            color: #333;
        }

        .theme-section ul, .theme-section ol {
            margin: 0 0 14px 24px;
            color: #333;
        }

        .theme-section li { margin-bottom: 5px; }

        /* ====================================================
           BLOCS DE CODE
        ==================================================== */
        .code-bloc {
            margin: 18px 0;
        }

        .code-label {
            background: #2D3748;
            color: #A0AEC0;
            font-size: 11px;
            padding: 6px 14px;
            border-radius: 8px 8px 0 0;
            font-family: 'Courier New', monospace;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .code-label::before {
            content: '';
            width: 10px; height: 10px;
            border-radius: 50%;
            background: #FC8181;
            box-shadow: 14px 0 0 #F6AD55, 28px 0 0 #68D391;
        }

        pre {
            background: #1E2433;
            color: #E2E8F0;
            padding: 18px 20px;
            border-radius: 0 0 8px 8px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            line-height: 1.8;
        }

        .kw  { color: #FC8181; }   /* mots-clés */
        .sel { color: #63B3ED; }   /* sélecteurs */
        .val { color: #68D391; }   /* valeurs */
        .prop{ color: #F6AD55; }   /* propriétés */
        .com { color: #718096; font-style: italic; } /* commentaires */
        .tag { color: #FC8181; }   /* balises HTML */
        .att { color: #F6AD55; }   /* attributs */
        .str { color: #68D391; }   /* strings */

        /* ====================================================
           BOÎTE RÉSULTAT
        ==================================================== */
        .result-box {
            border: 2px solid #04AA6D;
            border-radius: 0 0 8px 8px;
            margin-top: 0;
        }

        .result-label {
            background: #04AA6D;
            color: #fff;
            font-size: 12px;
            padding: 5px 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .result-content {
            padding: 20px;
            background: #fff;
            border-radius: 0 0 6px 6px;
        }

        .code-then-result .code-bloc { margin-bottom: 0; }
        .code-then-result .code-bloc pre { border-radius: 0; }

        /* ====================================================
           INFO BOX
        ==================================================== */
        .info-box {
            background: #EBF5FB;
            border-left: 4px solid #2980B9;
            padding: 14px 18px;
            border-radius: 0 6px 6px 0;
            margin: 14px 0;
            font-size: 14px;
            color: #1A3C6E;
        }

        .warn-box {
            background: #FEF9E7;
            border-left: 4px solid #F39C12;
            padding: 14px 18px;
            border-radius: 0 6px 6px 0;
            margin: 14px 0;
            font-size: 14px;
            color: #7D6608;
        }

        /* ====================================================
           TABLEAU DE RÉFÉRENCE
        ==================================================== */
        table.ref {
            width: 100%;
            border-collapse: collapse;
            margin: 14px 0;
            font-size: 14px;
        }

        table.ref thead tr { background: #1A3C6E; color: #fff; }
        table.ref th { padding: 10px 14px; text-align: left; }
        table.ref td { padding: 9px 14px; border-bottom: 1px solid #E2E8F0; }
        table.ref tbody tr:nth-child(even) { background: #F0F4F8; }
        table.ref code {
            background: #E8F5E9;
            color: #1E5631;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
        }


    </style>
<!-- ============================================================
     MISE EN PAGE : SIDEBAR + CONTENU
============================================================ -->
<div class="page-wrapper">

    <!-- ======================================================
         SIDEBAR — SOUS-MENUS DE L'ONGLET CSS
    ====================================================== -->
    <aside class="sidebar">
        <div class="sidebar-titre">📘 CSS — Cours</div>
        <nav>
            <ul>
                <li>
                    <a href="#theme1">
                        <span class="num">1</span>
                        Les Sélecteurs CSS
                    </a>
                </li>
                <div class="sidebar-sep"></div>
                <li>
                    <a href="#theme2">
                        <span class="num">2</span>
                        Le Modèle de Boîte
                    </a>
        <script>
        // Positionne la sidebar juste sous le menu principal (nav) et ajuste la marge du contenu
        function adjustCssSidebar() {
            const menu = document.querySelector('nav');
            const sidebar = document.querySelector('.sidebar');
            const main = document.querySelector('.main-content');
            if (!sidebar) return;

            const menuRect = menu ? menu.getBoundingClientRect() : null;
            let topOffset = 0;
            if (menuRect) topOffset = menuRect.bottom + window.pageYOffset;

            if (window.innerWidth > 768 && menu) {
                sidebar.style.position = 'absolute';
                sidebar.style.top = Math.round(topOffset) + 'px';
                main && (main.style.marginLeft = (sidebar.getBoundingClientRect().width + 40) + 'px');
            } else {
                sidebar.style.position = 'relative';
                sidebar.style.top = '';
                main && (main.style.marginLeft = '0');
            }
        }

        window.addEventListener('load', adjustCssSidebar);
        window.addEventListener('resize', adjustCssSidebar);
        </script>
                </li>
                <div class="sidebar-sep"></div>
                <li>
                    <a href="#theme3">
                        <span class="num">3</span>
                        Couleurs &amp; Fonds
                    </a>
                </li>
                <div class="sidebar-sep"></div>
                <li>
                    <a href="#theme4">
                        <span class="num">4</span>
                        Flexbox
                    </a>
                </li>
                <div class="sidebar-sep"></div>
                <li>
                    <a href="#theme5">
                        <span class="num">5</span>
                        Animations CSS
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- ======================================================
         CONTENU PRINCIPAL
    ====================================================== -->
    <main class="main-content">

        <!-- EN-TÊTE DE LA PAGE -->
        <div class="page-header">
            <div class="breadcrumb">Accueil › Cours › CSS</div>
            <h1>Les Feuilles de Style — <span>CSS</span></h1>
            <p>
                CSS (Cascading Style Sheets) est le langage utilisé pour mettre en forme
                les pages HTML : couleurs, disposition, polices, animations et bien plus encore.
                Découvrez les 5 thèmes essentiels ci-dessous.
            </p>
        </div>

        <!-- ==================================================
             THÈME 1 — LES SÉLECTEURS CSS
        ================================================== -->
        <section class="theme-section" id="theme1">
            <h2><span class="badge">Thème 1</span> Les Sélecteurs CSS</h2>

            <h3>📌 Présentation</h3>
            <p>
                Un <strong>sélecteur CSS</strong> permet de cibler un ou plusieurs éléments HTML
                pour leur appliquer des styles. C'est la première chose à maîtriser en CSS,
                car sans sélecteur, aucune règle ne peut être appliquée.
            </p>

            <h3>📖 Explication détaillée</h3>
            <p>Il existe plusieurs types de sélecteurs en CSS :</p>
            <table class="ref">
                <thead><tr><th>Type</th><th>Syntaxe</th><th>Cible</th></tr></thead>
                <tbody>
                    <tr><td>Universel</td><td><code>*</code></td><td>Tous les éléments</td></tr>
                    <tr><td>Balise</td><td><code>p</code>, <code>h1</code></td><td>Tous les &lt;p&gt;, &lt;h1&gt;</td></tr>
                    <tr><td>Classe</td><td><code>.nom-classe</code></td><td>Éléments avec cet attribut class</td></tr>
                    <tr><td>Identifiant</td><td><code>#mon-id</code></td><td>L'élément unique avec cet id</td></tr>
                    <tr><td>Descendant</td><td><code>div p</code></td><td>Les &lt;p&gt; à l'intérieur d'un &lt;div&gt;</td></tr>
                    <tr><td>Pseudo-classe</td><td><code>a:hover</code></td><td>État particulier (survol, focus…)</td></tr>
                </tbody>
            </table>

            <div class="info-box">
                💡 <strong>Priorité des sélecteurs :</strong>
                ID (#) &gt; Classe (.) &gt; Balise. En cas de conflit, la règle la plus spécifique gagne.
            </div>

            <h3>💻 Exemple de code</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">HTML + CSS</div>
                    <pre><span class="com">/* Sélecteur de balise */</span>
<span class="sel">p</span> {
    <span class="prop">color</span>: <span class="val">#333333</span>;
    <span class="prop">font-size</span>: <span class="val">15px</span>;
}

<span class="com">/* Sélecteur de classe */</span>
<span class="sel">.titre-vert</span> {
    <span class="prop">color</span>: <span class="val">#04AA6D</span>;
    <span class="prop">font-weight</span>: <span class="val">bold</span>;
}

<span class="com">/* Sélecteur d'ID */</span>
<span class="sel">#boite-speciale</span> {
    <span class="prop">background</span>: <span class="val">#EBF5FB</span>;
    <span class="prop">padding</span>: <span class="val">10px</span>;
    <span class="prop">border-radius</span>: <span class="val">6px</span>;
}

<span class="com">/* Pseudo-classe : survol */</span>
<span class="sel">a:hover</span> {
    <span class="prop">color</span>: <span class="val">#04AA6D</span>;
    <span class="prop">text-decoration</span>: <span class="val">underline</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat</div>
                    <div class="result-content">
                        <p style="color:#333; font-size:15px;">← Ciblé par le sélecteur de <strong>balise</strong> <code>p</code></p>
                        <p class="titre-vert" style="color:#04AA6D; font-weight:bold;">← Ciblé par la <strong>classe</strong> .titre-vert</p>
                        <div id="boite-speciale" style="background:#EBF5FB; padding:10px; border-radius:6px; margin:6px 0;">
                            ← Ciblé par l'<strong>ID</strong> #boite-speciale
                        </div>
                        <a href="#" style="color:#2980B9; transition:color 0.2s;">Passe la souris ici (hover)</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================
             THÈME 2 — LE MODÈLE DE BOÎTE (BOX MODEL)
        ================================================== -->
        <section class="theme-section" id="theme2">
            <h2><span class="badge">Thème 2</span> Le Modèle de Boîte</h2>

            <h3>📌 Présentation</h3>
            <p>
                En CSS, chaque élément HTML est représenté comme une <strong>boîte rectangulaire</strong>.
                Le <em>modèle de boîte</em> (Box Model) définit comment l'espace est calculé
                autour et à l'intérieur de cet élément.
            </p>

            <h3>📖 Explication détaillée</h3>
            <p>Le modèle de boîte est composé de 4 couches (de l'intérieur vers l'extérieur) :</p>
            <ul>
                <li><strong>Content</strong> — le contenu réel (texte, image…)</li>
                <li><strong>Padding</strong> — espace intérieur entre le contenu et la bordure</li>
                <li><strong>Border</strong> — la bordure qui entoure le padding</li>
                <li><strong>Margin</strong> — espace extérieur entre la bordure et les autres éléments</li>
            </ul>

            <!-- Schéma Box Model dessiné en CSS -->
            <div style="margin:20px 0; display:flex; justify-content:center;">
                <div style="background:#FADBD8;padding:20px;border:3px solid #E74C3C;font-size:12px;text-align:center;border-radius:4px;">
                    <span style="color:#C0392B;font-weight:bold;">MARGIN</span>
                    <div style="background:#FAD7A0;padding:16px;border:3px solid #E67E22;margin-top:10px;border-radius:2px;">
                        <span style="color:#935116;font-weight:bold;">BORDER</span>
                        <div style="background:#D5F5E3;padding:14px;border:2px dashed #27AE60;margin-top:8px;border-radius:2px;">
                            <span style="color:#1E8449;font-weight:bold;">PADDING</span>
                            <div style="background:#AED6F1;padding:12px;margin-top:8px;border-radius:2px;">
                                <span style="color:#1A5276;font-weight:bold;">CONTENT</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="warn-box">
                ⚠️ Par défaut, <code>width</code> en CSS ne compte que le <strong>content</strong>.
                Utilisez <code>box-sizing: border-box</code> pour inclure padding et border dans la largeur totale.
            </div>

            <h3>💻 Exemple de code</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">CSS</div>
                    <pre><span class="sel">.carte</span> {
    <span class="prop">width</span>: <span class="val">280px</span>;
    <span class="prop">padding</span>: <span class="val">20px</span>;           <span class="com">/* intérieur */</span>
    <span class="prop">border</span>: <span class="val">3px solid #2980B9</span>; <span class="com">/* bordure */</span>
    <span class="prop">margin</span>: <span class="val">10px auto</span>;       <span class="com">/* extérieur, centré */</span>
    <span class="prop">border-radius</span>: <span class="val">8px</span>;
    <span class="prop">background</span>: <span class="val">#EBF5FB</span>;
    <span class="prop">box-sizing</span>: <span class="val">border-box</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat</div>
                    <div class="result-content">
                        <div style="width:280px;padding:20px;border:3px solid #2980B9;margin:10px auto;border-radius:8px;background:#EBF5FB;box-sizing:border-box;text-align:center;">
                            <strong style="color:#1A3C6E;">Carte CSS</strong><br>
                            <small style="color:#555;">padding: 20px | border: 3px | margin: auto</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================
             THÈME 3 — COULEURS ET ARRIÈRE-PLANS
        ================================================== -->
        <section class="theme-section" id="theme3">
            <h2><span class="badge">Thème 3</span> Couleurs &amp; Arrière-plans</h2>

            <h3>📌 Présentation</h3>
            <p>
                CSS offre de nombreuses façons de définir des <strong>couleurs</strong> et des
                <strong>arrière-plans</strong> (backgrounds). On peut utiliser des couleurs unies,
                des dégradés (gradients), des images, ou même combiner plusieurs couches.
            </p>

            <h3>📖 Explication détaillée</h3>
            <table class="ref">
                <thead><tr><th>Format</th><th>Exemple</th><th>Description</th></tr></thead>
                <tbody>
                    <tr><td>Nom</td><td><code>red</code>, <code>blue</code></td><td>Noms prédéfinis en anglais</td></tr>
                    <tr><td>HEX</td><td><code>#04AA6D</code></td><td>6 chiffres hexadécimaux</td></tr>
                    <tr><td>RGB</td><td><code>rgb(4, 170, 109)</code></td><td>Rouge, Vert, Bleu (0-255)</td></tr>
                    <tr><td>RGBA</td><td><code>rgba(4,170,109,0.5)</code></td><td>RGB + transparence (0 à 1)</td></tr>
                    <tr><td>HSL</td><td><code>hsl(153, 95%, 34%)</code></td><td>Teinte, Saturation, Luminosité</td></tr>
                </tbody>
            </table>

            <h3>💻 Exemple de code — Couleurs</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">CSS</div>
                    <pre><span class="sel">.boite-hex</span>   { <span class="prop">background</span>: <span class="val">#1A3C6E</span>; <span class="prop">color</span>: <span class="val">white</span>; <span class="prop">padding</span>: <span class="val">12px</span>; }
<span class="sel">.boite-rgb</span>   { <span class="prop">background</span>: <span class="val">rgb(41,128,185)</span>; <span class="prop">color</span>: <span class="val">white</span>; <span class="prop">padding</span>: <span class="val">12px</span>; }
<span class="sel">.boite-rgba</span>  { <span class="prop">background</span>: <span class="val">rgba(4,170,109,0.7)</span>; <span class="prop">color</span>: <span class="val">white</span>; <span class="prop">padding</span>: <span class="val">12px</span>; }
<span class="sel">.boite-grad</span>  {
    <span class="prop">background</span>: <span class="val">linear-gradient(135deg, #1A3C6E, #04AA6D)</span>;
    <span class="prop">color</span>: <span class="val">white</span>;
    <span class="prop">padding</span>: <span class="val">12px</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat</div>
                    <div class="result-content" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                        <div style="background:#1A3C6E;color:white;padding:12px;border-radius:4px;text-align:center;font-size:13px;">#1A3C6E — HEX</div>
                        <div style="background:rgb(41,128,185);color:white;padding:12px;border-radius:4px;text-align:center;font-size:13px;">rgb(41,128,185)</div>
                        <div style="background:rgba(4,170,109,0.7);color:white;padding:12px;border-radius:4px;text-align:center;font-size:13px;">rgba avec opacité</div>
                        <div style="background:linear-gradient(135deg,#1A3C6E,#04AA6D);color:white;padding:12px;border-radius:4px;text-align:center;font-size:13px;">Dégradé (gradient)</div>
                    </div>
                </div>
            </div>

            <h3>💻 Exemple de code — Arrière-plan</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">CSS</div>
                    <pre><span class="sel">.fond-image</span> {
    <span class="prop">background-image</span>: <span class="val">url('image.jpg')</span>;
    <span class="prop">background-size</span>: <span class="val">cover</span>;       <span class="com">/* couvre tout l'élément */</span>
    <span class="prop">background-position</span>: <span class="val">center</span>;
    <span class="prop">background-repeat</span>: <span class="val">no-repeat</span>;
    <span class="prop">height</span>: <span class="val">150px</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat simulé</div>
                    <div class="result-content">
                        <div style="background:linear-gradient(135deg,#1c3a5e 0%,#0d7a4e 100%);height:120px;border-radius:6px;display:flex;align-items:center;justify-content:center;color:white;font-size:14px;letter-spacing:1px;">
                            background-size: cover | background-position: center
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================
             THÈME 4 — FLEXBOX
        ================================================== -->
        <section class="theme-section" id="theme4">
            <h2><span class="badge">Thème 4</span> Flexbox</h2>

            <h3>📌 Présentation</h3>
            <p>
                <strong>Flexbox</strong> (Flexible Box Layout) est un système de mise en page CSS
                qui permet d'aligner et de distribuer facilement des éléments dans un conteneur,
                même si leur taille est inconnue. C'est aujourd'hui l'outil principal pour créer
                des interfaces responsives.
            </p>

            <h3>📖 Explication détaillée</h3>
            <p>On distingue deux acteurs : le <strong>conteneur flex</strong> et les <strong>éléments flex</strong> :</p>

            <table class="ref">
                <thead><tr><th>Propriété (conteneur)</th><th>Valeurs courantes</th><th>Effet</th></tr></thead>
                <tbody>
                    <tr><td><code>display: flex</code></td><td>—</td><td>Active flexbox</td></tr>
                    <tr><td><code>flex-direction</code></td><td><code>row</code> | <code>column</code></td><td>Axe principal</td></tr>
                    <tr><td><code>justify-content</code></td><td><code>center</code> | <code>space-between</code></td><td>Alignement horizontal</td></tr>
                    <tr><td><code>align-items</code></td><td><code>center</code> | <code>stretch</code></td><td>Alignement vertical</td></tr>
                    <tr><td><code>flex-wrap</code></td><td><code>wrap</code> | <code>nowrap</code></td><td>Retour à la ligne</td></tr>
                    <tr><td><code>gap</code></td><td><code>10px</code></td><td>Espace entre éléments</td></tr>
                </tbody>
            </table>

            <h3>💻 Exemple de code — Centrage avec Flexbox</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">CSS + HTML</div>
                    <pre><span class="sel">.conteneur</span> {
    <span class="prop">display</span>: <span class="val">flex</span>;
    <span class="prop">justify-content</span>: <span class="val">space-between</span>;
    <span class="prop">align-items</span>: <span class="val">center</span>;
    <span class="prop">gap</span>: <span class="val">12px</span>;
    <span class="prop">background</span>: <span class="val">#F0F4F8</span>;
    <span class="prop">padding</span>: <span class="val">16px</span>;
    <span class="prop">border-radius</span>: <span class="val">8px</span>;
}

<span class="sel">.item</span> {
    <span class="prop">background</span>: <span class="val">#1A3C6E</span>;
    <span class="prop">color</span>: <span class="val">white</span>;
    <span class="prop">padding</span>: <span class="val">20px 24px</span>;
    <span class="prop">border-radius</span>: <span class="val">6px</span>;
    <span class="prop">font-weight</span>: <span class="val">bold</span>;
    <span class="prop">flex</span>: <span class="val">1</span>; <span class="com">/* occupe l'espace disponible */</span>
    <span class="prop">text-align</span>: <span class="val">center</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat — justify-content: space-between</div>
                    <div class="result-content">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;background:#F0F4F8;padding:16px;border-radius:8px;">
                            <div style="background:#1A3C6E;color:white;padding:20px 24px;border-radius:6px;font-weight:bold;flex:1;text-align:center;">Item 1</div>
                            <div style="background:#2980B9;color:white;padding:20px 24px;border-radius:6px;font-weight:bold;flex:1;text-align:center;">Item 2</div>
                            <div style="background:#04AA6D;color:white;padding:20px 24px;border-radius:6px;font-weight:bold;flex:1;text-align:center;">Item 3</div>
                        </div>
                    </div>
                </div>
            </div>

            <h3>💻 Exemple — flex-direction: column</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">CSS</div>
                    <pre><span class="sel">.colonne</span> {
    <span class="prop">display</span>: <span class="val">flex</span>;
    <span class="prop">flex-direction</span>: <span class="val">column</span>;
    <span class="prop">align-items</span>: <span class="val">center</span>;
    <span class="prop">gap</span>: <span class="val">8px</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat — flex-direction: column</div>
                    <div class="result-content">
                        <div style="display:flex;flex-direction:column;align-items:center;gap:8px;">
                            <div style="background:#1A3C6E;color:white;padding:10px 50px;border-radius:5px;font-weight:bold;">En-tête</div>
                            <div style="background:#2980B9;color:white;padding:10px 50px;border-radius:5px;font-weight:bold;">Contenu</div>
                            <div style="background:#04AA6D;color:white;padding:10px 50px;border-radius:5px;font-weight:bold;">Pied de page</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================
             THÈME 5 — ANIMATIONS CSS
        ================================================== -->
        <section class="theme-section" id="theme5">
            <h2><span class="badge">Thème 5</span> Animations CSS</h2>

            <h3>📌 Présentation</h3>
            <p>
                CSS permet de créer des <strong>animations</strong> sans JavaScript. Il existe
                deux approches : les <strong>transitions</strong> (animation entre deux états)
                et les <strong>animations @keyframes</strong> (séquences d'étapes librement définies).
            </p>

            <h3>📖 Explication détaillée — Transitions</h3>
            <p>Une transition anime un changement de propriété CSS sur une durée définie :</p>

            <table class="ref">
                <thead><tr><th>Propriété</th><th>Exemple</th><th>Rôle</th></tr></thead>
                <tbody>
                    <tr><td><code>transition-property</code></td><td><code>background</code></td><td>Propriété animée</td></tr>
                    <tr><td><code>transition-duration</code></td><td><code>0.4s</code></td><td>Durée</td></tr>
                    <tr><td><code>transition-timing-function</code></td><td><code>ease</code></td><td>Courbe de vitesse</td></tr>
                    <tr><td><code>transition-delay</code></td><td><code>0.1s</code></td><td>Délai avant départ</td></tr>
                </tbody>
            </table>

            <h3>💻 Exemple — Transition sur bouton (survolez !)</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">CSS</div>
                    <pre><span class="sel">.btn</span> {
    <span class="prop">background</span>: <span class="val">#1A3C6E</span>;
    <span class="prop">color</span>: <span class="val">white</span>;
    <span class="prop">padding</span>: <span class="val">12px 28px</span>;
    <span class="prop">border</span>: <span class="val">none</span>;
    <span class="prop">border-radius</span>: <span class="val">6px</span>;
    <span class="prop">cursor</span>: <span class="val">pointer</span>;
    <span class="prop">transition</span>: <span class="val">all 0.3s ease</span>; <span class="com">/* la magie ici */</span>
}

<span class="sel">.btn:hover</span> {
    <span class="prop">background</span>: <span class="val">#04AA6D</span>;
    <span class="prop">transform</span>: <span class="val">scale(1.08)</span>;
    <span class="prop">box-shadow</span>: <span class="val">0 6px 18px rgba(4,170,109,0.4)</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat — Survolez le bouton !</div>
                    <div class="result-content" style="text-align:center;padding:30px;">
                        <style>
                            .btn-demo {
                                background:#1A3C6E; color:white; padding:12px 28px;
                                border:none; border-radius:6px; cursor:pointer;
                                font-size:15px; font-family:inherit;
                                transition:all 0.3s ease;
                            }
                            .btn-demo:hover {
                                background:#04AA6D;
                                transform:scale(1.08);
                                box-shadow:0 6px 18px rgba(4,170,109,0.4);
                            }
                        </style>
                        <button class="btn-demo">Cliquez-moi !</button>
                    </div>
                </div>
            </div>

            <h3>📖 Explication détaillée — @keyframes</h3>
            <p>Les <code>@keyframes</code> permettent de définir des étapes précises dans une animation :</p>

            <h3>💻 Exemple — Animation @keyframes</h3>
            <div class="code-then-result">
                <div class="code-bloc">
                    <div class="code-label">CSS</div>
                    <pre><span class="kw">@keyframes</span> <span class="sel">apparaitre</span> {
    <span class="val">0%</span>   { <span class="prop">opacity</span>: <span class="val">0</span>; <span class="prop">transform</span>: <span class="val">translateY(30px)</span>; }
    <span class="val">100%</span> { <span class="prop">opacity</span>: <span class="val">1</span>; <span class="prop">transform</span>: <span class="val">translateY(0)</span>; }
}

<span class="kw">@keyframes</span> <span class="sel">pulse</span> {
    <span class="val">0%, 100%</span> { <span class="prop">transform</span>: <span class="val">scale(1)</span>; }
    <span class="val">50%</span>      { <span class="prop">transform</span>: <span class="val">scale(1.15)</span>; }
}

<span class="sel">.carte-animee</span> {
    <span class="prop">animation</span>: <span class="val">apparaitre 0.8s ease forwards</span>;
}

<span class="sel">.point-vert</span> {
    <span class="prop">animation</span>: <span class="val">pulse 1.5s ease-in-out infinite</span>;
}</pre>
                </div>
                <div class="result-box">
                    <div class="result-label">▶ Résultat — Animations actives</div>
                    <div class="result-content" style="display:flex;gap:20px;align-items:center;flex-wrap:wrap;">
                        <style>
                            @keyframes apparaitre {
                                0%   { opacity:0; transform:translateY(30px); }
                                100% { opacity:1; transform:translateY(0); }
                            }
                            @keyframes pulse {
                                0%, 100% { transform:scale(1); }
                                50%      { transform:scale(1.15); }
                            }
                            @keyframes tourner {
                                from { transform:rotate(0deg); }
                                to   { transform:rotate(360deg); }
                            }
                            .carte-anim {
                                background:#1A3C6E; color:white; padding:16px 22px;
                                border-radius:8px; animation:apparaitre 0.8s ease forwards;
                                font-size:13px; text-align:center;
                            }
                            .point-anim {
                                width:28px; height:28px; border-radius:50%;
                                background:#04AA6D;
                                animation:pulse 1.5s ease-in-out infinite;
                            }
                            .roue-anim {
                                width:36px; height:36px; border:4px solid #2980B9;
                                border-top:4px solid transparent; border-radius:50%;
                                animation:tourner 1s linear infinite;
                            }
                        </style>
                        <div class="carte-anim">Apparition<br>animée</div>
                        <div style="text-align:center;">
                            <div class="point-anim" style="margin:auto;"></div>
                            <small style="font-size:11px;color:#555;">pulse</small>
                        </div>
                        <div style="text-align:center;">
                            <div class="roue-anim" style="margin:auto;"></div>
                            <small style="font-size:11px;color:#555;">rotation</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>



    </main>
</div>

<!-- Script pour activer le lien courant dans le sidebar -->
<script>
    const liens = document.querySelectorAll('.sidebar nav a');
    const sections = document.querySelectorAll('.theme-section');

    // Marque le lien actif selon la section visible
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                liens.forEach(l => l.classList.remove('active'));
                const lienActif = document.querySelector(`.sidebar a[href="#${entry.target.id}"]`);
                if (lienActif) lienActif.classList.add('active');
            }
        });
    }, { threshold: 0.3 });

    sections.forEach(s => observer.observe(s));

    // Défilement doux
    liens.forEach(lien => {
        lien.addEventListener('click', e => {
            e.preventDefault();
            const cible = document.querySelector(lien.getAttribute('href'));
            if (cible) cible.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>

<?php include("footer.php"); ?>