<?php
// ---------- Les 5 thèmes PHP : explications enrichies + 2 exemples par thème ----------
$themes = [

    'variables' => [
        'titre' => 'Variables et types de données',
        'description' => "<p>En PHP, une variable commence toujours par le symbole <code>\$</code> suivi de son nom (par exemple <code>\$nom</code>, <code>\$age</code>). Contrairement à d'autres langages, PHP est un langage à <strong>typage dynamique</strong> : on n'a jamais besoin de préciser à l'avance si une variable contient un texte, un nombre ou autre chose. Le type est déduit automatiquement selon la valeur qu'on lui donne, et peut même changer en cours de script si on lui réaffecte une valeur d'un autre type.</p>
        <p>PHP reconnaît plusieurs types de base : <strong>string</strong> (une chaîne de caractères, entre guillemets simples ou doubles), <strong>int</strong> (un nombre entier), <strong>float</strong> (un nombre à virgule), <strong>bool</strong> (vrai ou faux), <strong>array</strong> (un tableau de valeurs) et <strong>null</strong> (absence de valeur). On peut aussi convertir volontairement un type vers un autre grâce au <em>casting</em>, par exemple <code>(int) \"25\"</code> transforme le texte \"25\" en nombre entier 25.</p>
        <p>Pour vérifier à tout moment ce que contient une variable pendant qu'on développe, on utilise la fonction <code>var_dump()</code>, qui affiche à la fois le type et la valeur exacte, ou <code>gettype()</code> qui renvoie uniquement le nom du type sous forme de texte. Ce sont des outils indispensables pour déboguer un script.</p>
        <p><strong>À retenir :</strong></p>
        <ul>
        <li>Toute variable commence par <code>\$</code>, jamais par un chiffre.</li>
        <li>Le type est automatique : pas besoin de le déclarer.</li>
        <li>On concatène (assemble) des chaînes avec le point <code>.</code></li>
        <li><code>var_dump()</code> pour déboguer, <code>gettype()</code> pour connaître le type seul.</li>
        </ul>",
        'exemples' => [
            [
                'sous_titre' => 'Exemple 1 — Déclaration et vérification des types',
                'code' => '&lt;?php
<span class="code-variable">$nom</span> = <span class="code-chaine">"Awa"</span>;
<span class="code-variable">$age</span> = 21;
<span class="code-variable">$actif</span> = <span class="code-mot-cle">true</span>;
<span class="code-variable">$notes</span> = [14, 16, 12];

<span class="code-commentaire">// On affiche le type ET la valeur de chaque variable</span>
<span class="code-fonction">var_dump</span>(<span class="code-variable">$nom</span>);
<span class="code-fonction">var_dump</span>(<span class="code-variable">$age</span>);
<span class="code-fonction">var_dump</span>(<span class="code-variable">$actif</span>);
<span class="code-fonction">print_r</span>(<span class="code-variable">$notes</span>);',
                'resultat' => 'string(3) "Awa"
int(21)
bool(true)
Array
(
    [0] => 14
    [1] => 16
    [2] => 12
)',
            ],
            [
                'sous_titre' => 'Exemple 2 — Concaténation et conversion de type (casting)',
                'code' => '&lt;?php
<span class="code-variable">$prenom</span> = <span class="code-chaine">"Awa"</span>;
<span class="code-variable">$age_texte</span> = <span class="code-chaine">"21"</span>;

<span class="code-commentaire">// Conversion du texte "21" en vrai nombre entier</span>
<span class="code-variable">$age_nombre</span> = (<span class="code-mot-cle">int</span>) <span class="code-variable">$age_texte</span>;

<span class="code-commentaire">// Concaténation avec le point "."</span>
<span class="code-fonction">echo</span> <span class="code-variable">$prenom</span> . <span class="code-chaine">" a "</span> . (<span class="code-variable">$age_nombre</span> + 1) . <span class="code-chaine">" ans l\\\'an prochain."</span>;',
                'resultat' => 'Awa a 22 ans l\'an prochain.',
            ],
        ],
    ],

    'conditions' => [
        'titre' => 'Structures conditionnelles (if / else / switch)',
        'description' => "<p>Une structure conditionnelle permet d'exécuter un bloc de code <strong>seulement si</strong> une condition est vraie. La structure la plus courante est <code>if / elseif / else</code> : PHP teste chaque condition dans l'ordre et exécute le premier bloc dont la condition est vraie ; si aucune ne l'est, c'est le bloc <code>else</code> qui s'exécute.</p>
        <p>Pour comparer des valeurs, on utilise des opérateurs comme <code>==</code> (égal, sans vérifier le type), <code>===</code> (égal ET même type, plus sûr et recommandé), <code>!=</code> ou <code>!==</code> (différent), <code>&lt;</code>, <code>&gt;</code>, <code>&lt;=</code>, <code>&gt;=</code>, et les opérateurs logiques <code>&&</code> (ET, les deux conditions doivent être vraies) et <code>||</code> (OU, au moins une condition doit être vraie) pour combiner plusieurs conditions.</p>
        <p>Quand on doit comparer une même variable à de nombreuses valeurs possibles (par exemple un jour de la semaine, un niveau scolaire...), la structure <code>switch</code> est beaucoup plus lisible qu'une longue suite de <code>elseif</code>. Chaque cas se termine par <code>break;</code> pour éviter que l'exécution ne continue dans le cas suivant (ce qu'on appelle le \"fall-through\"), et <code>default</code> gère le cas où aucune valeur ne correspond.</p>
        <p><strong>À retenir :</strong></p>
        <ul>
        <li>Toujours préférer <code>===</code> à <code>==</code> pour éviter les comparaisons ambiguës.</li>
        <li><code>switch</code> remplace avantageusement plusieurs <code>elseif</code> sur une même variable.</li>
        <li>Ne pas oublier <code>break;</code> dans chaque cas d'un <code>switch</code>.</li>
        </ul>",
        'exemples' => [
            [
                'sous_titre' => 'Exemple 1 — if / elseif / else',
                'code' => '&lt;?php
<span class="code-variable">$age</span> = 20;

<span class="code-mot-cle">if</span> (<span class="code-variable">$age</span> &lt; 13) {
    <span class="code-fonction">echo</span> <span class="code-chaine">"Enfant"</span>;
} <span class="code-mot-cle">elseif</span> (<span class="code-variable">$age</span> &lt; 18) {
    <span class="code-fonction">echo</span> <span class="code-chaine">"Adolescent"</span>;
} <span class="code-mot-cle">else</span> {
    <span class="code-fonction">echo</span> <span class="code-chaine">"Majeur"</span>;
}',
                'resultat' => 'Majeur',
            ],
            [
                'sous_titre' => 'Exemple 2 — switch sur un niveau scolaire',
                'code' => '&lt;?php
<span class="code-variable">$niveau</span> = <span class="code-chaine">"Intermediaire"</span>;

<span class="code-mot-cle">switch</span> (<span class="code-variable">$niveau</span>) {
    <span class="code-mot-cle">case</span> <span class="code-chaine">"Debutant"</span>:
        <span class="code-fonction">echo</span> <span class="code-chaine">"Bases du langage."</span>;
        <span class="code-mot-cle">break</span>;
    <span class="code-mot-cle">case</span> <span class="code-chaine">"Intermediaire"</span>:
        <span class="code-fonction">echo</span> <span class="code-chaine">"Projets guidés."</span>;
        <span class="code-mot-cle">break</span>;
    <span class="code-mot-cle">case</span> <span class="code-chaine">"Avance"</span>:
        <span class="code-fonction">echo</span> <span class="code-chaine">"Projets libres."</span>;
        <span class="code-mot-cle">break</span>;
    <span class="code-mot-cle">default</span>:
        <span class="code-fonction">echo</span> <span class="code-chaine">"Niveau inconnu."</span>;
}',
                'resultat' => 'Projets guidés.',
            ],
        ],
    ],

    'boucles' => [
        'titre' => 'Les boucles (for, while, foreach)',
        'description' => "<p>Une boucle permet de répéter une action sans réécrire le code plusieurs fois. PHP propose trois boucles principales. La boucle <code>for</code> est utilisée quand on connaît à l'avance le nombre exact d'itérations (par exemple, répéter 10 fois) : elle contient une initialisation, une condition d'arrêt, et une instruction exécutée à chaque tour.</p>
        <p>La boucle <code>while</code> répète un bloc <strong>tant qu'</strong>une condition reste vraie, utile quand on ne connaît pas le nombre de répétitions à l'avance (par exemple, tant que l'utilisateur n'a pas donné de bonne réponse). Attention à toujours faire évoluer la condition à l'intérieur de la boucle, sinon on obtient une boucle infinie qui bloque le script.</p>
        <p>La boucle <code>foreach</code> est la plus pratique en PHP dès qu'on travaille avec un tableau (<code>array</code>) : elle parcourt automatiquement chaque élément, un par un, sans avoir à gérer un compteur manuellement. On peut aussi récupérer à la fois la clé et la valeur de chaque élément grâce à la syntaxe <code>as \$cle => \$valeur</code>. Les mots-clés <code>break</code> (sort complètement de la boucle) et <code>continue</code> (passe directement au tour suivant) permettent de contrôler finement son déroulement.</p>
        <p><strong>À retenir :</strong></p>
        <ul>
        <li><code>for</code> : nombre d'itérations connu à l'avance.</li>
        <li><code>while</code> : répétition tant qu'une condition est vraie.</li>
        <li><code>foreach</code> : le plus simple pour parcourir un tableau.</li>
        <li><code>break</code> arrête la boucle, <code>continue</code> passe au tour suivant.</li>
        </ul>",
        'exemples' => [
            [
                'sous_titre' => 'Exemple 1 — foreach sur un tableau d\'étudiants',
                'code' => '&lt;?php
<span class="code-variable">$etudiants</span> = [<span class="code-chaine">"Awa"</span>, <span class="code-chaine">"Moussa"</span>, <span class="code-chaine">"Fatou"</span>];

<span class="code-mot-cle">foreach</span> (<span class="code-variable">$etudiants</span> <span class="code-mot-cle">as</span> <span class="code-variable">$index</span> => <span class="code-variable">$nom</span>) {
    <span class="code-fonction">echo</span> (<span class="code-variable">$index</span> + 1) . <span class="code-chaine">" - "</span> . <span class="code-variable">$nom</span> . <span class="code-chaine">"\\n"</span>;
}',
                'resultat' => '1 - Awa
2 - Moussa
3 - Fatou',
            ],
            [
                'sous_titre' => 'Exemple 2 — for avec condition d\'arrêt (table de multiplication)',
                'code' => '&lt;?php
<span class="code-variable">$table</span> = 4;

<span class="code-mot-cle">for</span> (<span class="code-variable">$i</span> = 1; <span class="code-variable">$i</span> &lt;= 5; <span class="code-variable">$i</span>++) {
    <span class="code-fonction">echo</span> <span class="code-variable">$table</span> . <span class="code-chaine">" x "</span> . <span class="code-variable">$i</span> . <span class="code-chaine">" = "</span> . (<span class="code-variable">$table</span> * <span class="code-variable">$i</span>) . <span class="code-chaine">"\\n"</span>;
}',
                'resultat' => '4 x 1 = 4
4 x 2 = 8
4 x 3 = 12
4 x 4 = 16
4 x 5 = 20',
            ],
        ],
    ],

    'fonctions' => [
        'titre' => 'Les fonctions',
        'description' => "<p>Une fonction est un bloc de code réutilisable, défini une seule fois avec le mot-clé <code>function</code>, que l'on peut ensuite appeler autant de fois que nécessaire. Cela évite de dupliquer le même code à plusieurs endroits, et rend le programme beaucoup plus facile à corriger et à maintenir : si un calcul doit changer, on ne modifie qu'un seul endroit.</p>
        <p>Une fonction peut recevoir des <strong>paramètres</strong> entre parenthèses (les valeurs qu'on lui donne à chaque appel), et peut renvoyer un résultat grâce au mot-clé <code>return</code>. Une fois qu'une fonction rencontre un <code>return</code>, elle s'arrête immédiatement et renvoie la valeur au code qui l'a appelée. On peut aussi donner une <strong>valeur par défaut</strong> à un paramètre, utilisée automatiquement si l'appelant ne fournit rien pour ce paramètre.</p>
        <p>Ici, la fonction <code>calculerMoyenne()</code> reçoit un tableau de notes, calcule leur somme avec <code>array_sum()</code>, la divise par le nombre de notes avec <code>count()</code>, puis arrondit le résultat avec <code>round()</code>.</p>
        <p><strong>À retenir :</strong></p>
        <ul>
        <li>Une fonction se définit une fois, s'appelle plusieurs fois.</li>
        <li><code>return</code> renvoie une valeur et arrête immédiatement la fonction.</li>
        <li>Un paramètre peut avoir une valeur par défaut : <code>function f(\$x = 10)</code>.</li>
        </ul>",
        'exemples' => [
            [
                'sous_titre' => 'Exemple 1 — calculerMoyenne() avec un tableau de notes',
                'code' => '&lt;?php
<span class="code-mot-cle">function</span> <span class="code-fonction">calculerMoyenne</span>(<span class="code-variable">$notes</span>) {
    <span class="code-variable">$somme</span> = <span class="code-fonction">array_sum</span>(<span class="code-variable">$notes</span>);
    <span class="code-variable">$moyenne</span> = <span class="code-variable">$somme</span> / <span class="code-fonction">count</span>(<span class="code-variable">$notes</span>);
    <span class="code-mot-cle">return</span> <span class="code-fonction">round</span>(<span class="code-variable">$moyenne</span>, 1);
}

<span class="code-variable">$notes</span> = [14, 16, 12, 15];
<span class="code-fonction">echo</span> <span class="code-chaine">"Moyenne obtenue : "</span> . <span class="code-fonction">calculerMoyenne</span>(<span class="code-variable">$notes</span>) . <span class="code-chaine">" / 20"</span>;',
                'resultat' => 'Moyenne obtenue : 14.3 / 20',
            ],
            [
                'sous_titre' => 'Exemple 2 — paramètre avec valeur par défaut',
                'code' => '&lt;?php
<span class="code-mot-cle">function</span> <span class="code-fonction">saluerEtudiant</span>(<span class="code-variable">$nom</span>, <span class="code-variable">$module</span> = <span class="code-chaine">"PHP"</span>) {
    <span class="code-mot-cle">return</span> <span class="code-chaine">"Bienvenue "</span> . <span class="code-variable">$nom</span> . <span class="code-chaine">" dans le module "</span> . <span class="code-variable">$module</span> . <span class="code-chaine">" !"</span>;
}

<span class="code-commentaire">// Appel sans préciser le module : la valeur par défaut "PHP" est utilisée</span>
<span class="code-fonction">echo</span> <span class="code-fonction">saluerEtudiant</span>(<span class="code-chaine">"Fatou"</span>);',
                'resultat' => 'Bienvenue Fatou dans le module PHP !',
            ],
        ],
    ],

    'formulaires' => [
        'titre' => 'Formulaires et superglobales ($_GET, $_POST)',
        'description' => "<p>Quand un visiteur remplit et envoie un formulaire HTML, ses valeurs deviennent accessibles côté PHP grâce aux <strong>superglobales</strong> <code>\$_GET</code> et <code>\$_POST</code>. Avec la méthode <code>GET</code>, les valeurs apparaissent directement dans l'URL (visibles, adaptées à des recherches ou des filtres, faciles à partager en lien). Avec la méthode <code>POST</code>, les valeurs sont envoyées dans le corps de la requête, invisibles dans l'URL, ce qui convient mieux aux formulaires sensibles (inscription, connexion, envoi de mot de passe...).</p>
        <p>On vérifie d'abord que le formulaire a bien été soumis avec <code>\$_SERVER['REQUEST_METHOD']</code>, puis on récupère chaque champ avec <code>\$_POST['nom_du_champ']</code>. Il est essentiel de passer les valeurs saisies par l'utilisateur dans <code>htmlspecialchars()</code> avant de les afficher, pour éviter d'exécuter du code malveillant qu'un visiteur aurait pu injecter (faille XSS - Cross-Site Scripting).</p>
        <p>Pour les listes déroulantes (<code>&lt;select&gt;</code>), la valeur choisie est envoyée exactement comme une valeur de champ texte : on la récupère de la même façon avec <code>\$_POST['nom_de_la_liste']</code>. C'est exactement cette technique qui est utilisée par la page <strong>Contact</strong> du site pour récupérer le nom et le module choisi par le visiteur, puis afficher un message de confirmation.</p>
        <p><strong>À retenir :</strong></p>
        <ul>
        <li><code>\$_GET</code> : valeurs visibles dans l'URL.</li>
        <li><code>\$_POST</code> : valeurs envoyées de façon invisible, pour les données sensibles.</li>
        <li>Toujours passer les données utilisateur dans <code>htmlspecialchars()</code> avant affichage.</li>
        </ul>",
        'exemples' => [
            [
                'sous_titre' => 'Exemple 1 — Traitement basique d\'un formulaire POST',
                'code' => '&lt;?php
<span class="code-mot-cle">if</span> (<span class="code-variable">$_SERVER</span>[<span class="code-chaine">\'REQUEST_METHOD\'</span>] === <span class="code-chaine">\'POST\'</span>) {
    <span class="code-variable">$nom</span> = <span class="code-fonction">htmlspecialchars</span>(<span class="code-variable">$_POST</span>[<span class="code-chaine">\'nom\'</span>]);
    <span class="code-variable">$module</span> = <span class="code-fonction">htmlspecialchars</span>(<span class="code-variable">$_POST</span>[<span class="code-chaine">\'module\'</span>]);

    <span class="code-fonction">echo</span> <span class="code-chaine">"Merci $nom, inscription au module $module enregistrée."</span>;
}',
                'resultat' => 'Merci Diop, inscription au module PHP enregistrée.',
            ],
            [
                'sous_titre' => 'Exemple 2 — Liste déroulante des modules (select)',
                'code' => '&lt;?php
<span class="code-commentaire">// Coté HTML du formulaire :</span>
<span class="code-commentaire">// &lt;select name="module"&gt;</span>
<span class="code-commentaire">//   &lt;option value="PHP"&gt;PHP&lt;/option&gt;</span>
<span class="code-commentaire">//   &lt;option value="CSS"&gt;CSS&lt;/option&gt;</span>
<span class="code-commentaire">// &lt;/select&gt;</span>

<span class="code-variable">$module_choisi</span> = <span class="code-fonction">htmlspecialchars</span>(<span class="code-variable">$_POST</span>[<span class="code-chaine">\'module\'</span>] ?? <span class="code-chaine">\'\'</span>);

<span class="code-mot-cle">if</span> (<span class="code-variable">$module_choisi</span> !== <span class="code-chaine">\'\'</span>) {
    <span class="code-fonction">echo</span> <span class="code-chaine">"Module sélectionné : "</span> . <span class="code-variable">$module_choisi</span>;
}',
                'resultat' => 'Module sélectionné : PHP',
            ],
        ],
    ],
];

// ---------- On récupère le thème demandé dans l'URL ----------
$theme_demande = isset($_GET['theme']) ? $_GET['theme'] : 'variables';

if (!array_key_exists($theme_demande, $themes)) {
    $theme_demande = 'variables';
}

$theme_actuel = $themes[$theme_demande];

// Métadonnées SEO : titre dynamique selon le thème affiché
$page_title = 'Cours PHP : ' . $theme_actuel['titre'] . ' | WebLab';
$meta_description = "Apprenez le PHP avec WebLab : variables, formulaires, superglobales et bien plus. Cours pratique avec exemples de code et résultats commentés.";
$meta_robots = "index, follow";
// Canonical fixe (sans ?theme=) : les 5 onglets sont des variantes du même contenu.
$canonical_url = "https://www.weblab-formation.sn/php.php";
?>
<?php include("header.php"); ?>
<?php include("menu.php"); ?>

<main>
<h1>Module PHP</h1>
<p>Découvrez les bases du langage PHP à travers <?= count($themes) ?> thèmes : chaque thème présente une explication détaillée, des points clés à retenir, et deux exemples de code réels avec leur résultat exact obtenu à l'exécution.</p>

<div class="page-theme">

    <nav class="menu-theme">
    <ul>
        <?php foreach ($themes as $cle => $t): ?>
            <li>
                <a href="php.php?theme=<?= $cle ?>"
                   class="<?= $cle === $theme_demande ? 'theme-actif' : '' ?>">
                    <?= $t['titre'] ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    </nav>

    <article class="contenu-theme">
        <h2><?= $theme_actuel['titre'] ?></h2>

        <?= $theme_actuel['description'] ?>

        <?php foreach ($theme_actuel['exemples'] as $exemple): ?>
            <h3 style="color:#1d4ed8; margin-top:25px;"><?= $exemple['sous_titre'] ?></h3>

            <div class="bloc-code">
                <div class="code-header">
                    <span class="dot dot-rouge"></span>
                    <span class="dot dot-jaune"></span>
                    <span class="dot dot-vert"></span>
                    <span class="titre-code">— <?= $theme_actuel['titre'] ?></span>
                </div>
                <pre><code><?= $exemple['code'] ?></code></pre>
            </div>

            <div class="bloc-resultat">
                <strong>Résultat obtenu</strong><?= htmlspecialchars($exemple['resultat']) ?>
            </div>
        <?php endforeach; ?>

    </article>

</div>
</main>

<?php include("footer.php"); ?>