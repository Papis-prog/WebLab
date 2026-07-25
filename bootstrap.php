<?php
// ==========================================
// 1. PARTIE PHP : LES DONNÉES DES 5 THÈMES
// ==========================================
$themes_bootstrap = [
    "sb_admin" => [
        "titre" => "1. SB Admin 2 (Pour les Tableaux de Bord)",
        "description" => [
            "SB Admin 2 est l'un des templates d'administration open-source les plus célèbres et les plus utilisés dans l'écosystème Bootstrap. Il est spécialement conçu pour les développeurs qui doivent mettre en place des interfaces de gestion, des back-offices, des CRM ou des outils d'analyse de données complexes sans repartir de zéro.",
            "Le style visuel de ce thème se veut moderne, extrêmement épuré et optimisé pour la lisibilité des données textuelles et chiffrées. Il utilise une barre latérale de navigation fixe et élégante, qui peut se replier pour maximiser l'espace de travail sur les écrans plus petits, garantissant ainsi une expérience utilisateur fluide.",
            "Sur le plan des fonctionnalités, il intègre nativement des outils puissants comme la bibliothèque Chart.js pour générer des graphiques interactifs (courbes, barres, diagrammes circulaires). Il propose également des tableaux de données avancés (DataTables) permettant le tri, la recherche et la pagination automatique des lignes.",
            "En somme, c'est le choix idéal pour un projet universitaire ou professionnel nécessitant la présentation de statistiques, la gestion d'utilisateurs ou le suivi d'indicateurs clés. Sa structure modulaire facilite grandement l'intégration avec des scripts PHP dynamiques liés à des bases de données MySQL."
        ],
        "capture_code" => '<div class="card border-start border-primary border-4 shadow h-100 py-2">
  <div class="card-body">
    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Revenus (Mensuels)</div>
    <div class="h5 mb-0 font-weight-bold text-gray-800">450 000 FCFA</div>
  </div>
</div>',
        "resultat_html" => '
        <div style="max-width: 350px;">
            <div class="card border-start border-primary border-5 shadow-sm py-2 bg-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1" style="font-size: 0.75rem;">Revenus de Vente (Mensuels)</div>
                            <div class="h5 mb-0 font-weight-bold text-dark">450 000 FCFA</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>'
    ],
    
    "creative" => [
        "titre" => "2. Creative (Pour les Sites Vitrines et Portfolios)",
        "description" => [
            "Le thème Creative est un modèle d'une seule page (one-page) particulièrement élégant, destiné à la mise en valeur de startups, d'agences créatives ou de produits uniques. Il mise énormément sur l'impact visuel pour capter immédiatement l'attention du visiteur dès le chargement de la page d'accueil.",
            "Son esthétique se distingue par l'utilisation d'une image ou d'une vidéo en plein écran en guise d'en-tête (Hero section), surmontée d'une typographie claire et de boutons d'action percutants. Au fur et à mesure que l'utilisateur fait défiler la page, la barre de navigation change subtilement de couleur pour rester visible.",
            "Parmi ses fonctionnalités phares, on trouve une galerie d'images entièrement responsive équipée d'effets de survol (hover) fluides qui affichent des informations textuelles supplémentaires. Elle intègre également des sections pré-structurées pour listar des services avec des icônes modernes ainsi qu'un formulaire de contact épuré.",
            "Ce template est parfait si vous devez réaliser un site vitrine promotionnel ou un portfolio d'entreprise. Sa légèreté et ses animations fluides basées sur le CSS de Bootstrap offrent une navigation agréable et professionnelle, s'adaptant à merveille sur les tablettes et les smartphones."
        ],
        "capture_code" => '<div class="text-center p-3">
  <i class="bi bi-laptop text-primary fs-1 mb-2"></i>
  <h3 class="h4 mb-2">Design Réactif</h3>
  <p class="text-muted mb-0">Nos modèles s\'adaptent sur tous les écrans.</p>
</div>',
        "resultat_html" => '
        <div class="row bg-light p-3 rounded">
            <div class="col-sm-6 text-center border-end">
                <div class="text-success fs-2 mb-2">💻</div>
                <h5 class="fw-bold">Développement Web</h5>
                <p class="text-muted small">Des plateformes robustes codées en PHP et Bootstrap 5.</p>
            </div>
            <div class="col-sm-6 text-center">
                <div class="text-success fs-2 mb-2">📱</div>
                <h5 class="fw-bold">Applications Mobiles</h5>
                <p class="text-muted small">Des interfaces fluides adaptées à tous les smartphones.</p>
            </div>
        </div>'
    ],
    
    "freelancer" => [
        "titre" => "3. Freelancer (Pour un Portfolio Personnel)",
        "description" => [
            "Freelancer est un thème one-page haut en couleur, dynamique et extrêmement convivial, conçu sur mesure pour les professionnels indépendants, les designers et les développeurs. Il permet de centraliser sur une unique page toutes les informations cruciales pour se faire recruter ou obtenir des contrats.",
            "Le style graphique adopte les codes du Flat Design (design plat), caractérisé par l'absence d'effets 3D complexes au profit de blocs de couleurs unies, de formes géométriques simples et d'une esthétique épurée. La palette de couleurs par défaut associe généralement un bleu-vert foncé très professionnel à des fonds blancs lumineux.",
            "La grande force de ce thème réside dans sa grille de portfolio interactive. Lorsqu'un visiteur clique sur l'un des projets affichés, une fenêtre modale (pop-up) Bootstrap surgit au centre de l'écran pour dévoiler les détails du projet, des captures d'écran supplémentaires et des liens sans recharger la page.",
            "Il inclut également un en-tête mémorable avec un avatar personnalisé, une section de présentation textuelle 'À propos' disposée en colonnes, et un formulaire de contact fonctionnel. C'est un excellent point de départ pour concevoir votre propre CV en ligne pour vos recherches de stage."
        ],
        "capture_code" => '<div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal1">
  <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
    <div class="text-white fw-bold">+ Voir le Projet</div>
  </div>
</div>',
        "resultat_html" => '
        <div class="text-center p-3 border rounded bg-white" style="max-width: 300px;">
            <div class="bg-secondary text-white py-4 rounded mb-3 fw-bold">[ Aperçu Projet ]</div>
            <h6 class="fw-bold">Plateforme E-Commerce</h6>
            <button class="btn btn-sm text-white" style="background-color: #1abc9c;" data-bs-toggle="collapse" data-bs-target="#miniDemo">Afficher les détails</button>
            <div class="collapse mt-2" id="miniDemo"><p class="small text-muted">Gestion digitale complète des commandes.</p></div>
        </div>'
    ],
    
    "agency" => [
        "titre" => "4. Agency (Pour les Entreprises et Agences)",
        "description" => [
            "Le template Agency est un modèle corporatif haut de gamme, structuré pour répondre aux exigences de communication des petites et moyennes entreprises, des cabinets de conseil ou des agences de services. Sa mise en page est rigoureuse et inspire immédiatement la confiance et le professionnalisme.",
            "Son design s'articule autour d'une alternance de sections sombres et claires qui rythment la lecture et guident naturellement l'utilisateur à travers les différentes étapes de l'argumentaire commercial. L'utilisation de grands titres en gras et d'icônes circulaires permet de sectoriser efficacement les compétences.",
            "L'element le plus remarquable de ce thème est sa section 'Ligne du temps' (Timeline). Elle permet de raconter l'histoire d'une entreprise, de détailler les étapes méthodologiques d'un projet de fin d'études ou d'afficher un parcours historique de manière chronologique avec des images circulaires entrelacées.",
            "En plus de la frise chronologique, il embarque des sections complètes pour présenter les membres de l'équipe (avec leurs liens vers les réseaux sociaux), les logos des entreprises partenaires et un système de filtrage des réalisations. C'est le choix idéal pour un projet académique à l'image de marque forte."
        ],
        "capture_code" => '<ul class="timeline">
  <li>
    <div class="timeline-image"></div>
    <div class="timeline-heading"><h4>2024-2026</h4><h4 class="subheading">Notre Début</h4></div>
  </li>
</ul>',
        "resultat_html" => '
        <div class="p-3 border rounded bg-white">
            <div class="d-flex align-items-center mb-2">
                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width: 35px; height: 35px;">1</div>
                <div class="ms-3">
                    <h6 class="mb-0 fw-bold small">Cadrage (Mars 2026)</h6>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width: 35px; height: 35px;">2</div>
                <div class="ms-3">
                    <h6 class="mb-0 fw-bold small">Codage (Mai 2026)</h6>
                </div>
            </div>
        </div>'
    ],
    
    "bootswatch" => [
        "titre" => "5. Bootswatch (Variations d'UI Globale)",
        "description" => [
            "Bootswatch bouscule l'approche traditionnelle en ne proposant pas des modèles de pages figés, mais des thèmes de remplacement complets pour la feuille de style globale de Bootstrap. C'est une bibliothèque de fichiers CSS alternatifs configurés pour transformer l'apparence de chaque élément natif.",
            "Le thème 'Lux', par exemple, adopte un parti pris esthétique minimaliste, haut de gamme et raffiné. Il se base sur un contraste strict de noir et de blanc, une typographie fine et espacée, et des boutons aux bordures très légères, ce qui est parfait pour les sites d'art, de mode ou les portfolios d'architectes.",
            "À l'opposé, le style 'Morph' explore la tendance graphique moderne du Neumorphisme. Ce style imite les reliefs du monde réel en utilisant des ombres douces (une ombre claire et une ombre sombre), donnant l'illusion que les boutons et les cartes sont physiquement intégrés ou incrustés dans l'écran.",
            "L'avantage technique est spectaculaire : il vous suffit de remplacer le lien standard de votre fichier <code>bootstrap.min.css</code> par celui fourni par Bootswatch. Instantanément, l'intégralité de vos boutons, menus, formulaires et alertes adoptent la nouvelle identité visuelle sans modifier une seule ligne de votre code HTML."
        ],
        "capture_code" => '<link href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.0/lux/bootstrap.min.css" rel="stylesheet">',
        "resultat_html" => '
        <div class="p-3 bg-white border rounded">
            <button class="btn btn-dark rounded-0 px-3 text-uppercase btn-sm mb-2" style="letter-spacing: 1px;">Style Lux</button>
            <br>
            <button class="btn btn-light px-3 btn-sm" style="box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #fff; border: none; background-color: #f0f0f0;">Style Morph</button>
        </div>'
    ]
];

// Récupérer le thème sélectionné dans l'URL (par défaut : sb_admin)
$theme_courant = isset($_GET['theme']) ? $_GET['theme'] : 'sb_admin';

if (!array_key_exists($theme_courant, $themes_bootstrap)) {
    $theme_courant = 'sb_admin';
}

$donnees_affichees = $themes_bootstrap[$theme_courant];

// Métadonnées SEO : titre dynamique selon le thème affiché (version courte, sans la parenthèse descriptive)
$titre_court = preg_replace('/\s*\([^)]*\)\s*$/', '', strip_tags($donnees_affichees['titre']));
$page_title = 'Cours Bootstrap : Template ' . $titre_court . ' | WebLab';
$meta_description = "Apprenez Bootstrap avec WebLab : templates d'administration, sites vitrines et composants responsives prêts à l'emploi, avec exemples de code.";
$meta_robots = "index, follow";
// Canonical fixe (sans ?theme=) : les 5 templates sont des variantes du même contenu.
$canonical_url = "https://www.weblab-formation.sn/bootstrap.php";
?>

<?php include("header.php"); ?>
<?php include("menu.php"); ?>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 sidebar p-0 border-end">
            <div class="sidebar-title"> Bootstrap</div>
            
            <div class="accordion accordion-flush" id="bootstrapMenu">
                <div class="accordion-item bg-transparent">
                    
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#dropdownThemes">
                                THEMES
                        </button>
                    </h2>
                    
                    <div id="dropdownThemes" class="accordion-collapse collapse show" data-bs-parent="#bootstrapMenu">
                        <div class="accordion-body p-0 sidebar-links">
                            <a href="?theme=sb_admin" class="nav-link <?php echo $theme_courant == 'sb_admin' ? 'active-item' : ''; ?>">SB Admin 2</a>
                            <a href="?theme=creative" class="nav-link <?php echo $theme_courant == 'creative' ? 'active-item' : ''; ?>">Creative Vitrine</a>
                            <a href="?theme=freelancer" class="nav-link <?php echo $theme_courant == 'freelancer' ? 'active-item' : ''; ?>">Freelancer Portfolio</a>
                            <a href="?theme=agency" class="nav-link <?php echo $theme_courant == 'agency' ? 'active-item' : ''; ?>">Agency Business</a>
                            <a href="?theme=bootswatch" class="nav-link <?php echo $theme_courant == 'bootswatch' ? 'active-item' : ''; ?>">Bootswatch Styles</a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
 
        <div class="col-md-9 main-content">
            <h1 class="display-6 fw-bold theme-title mb-4 text-dark"><?php echo $donnees_affichees['titre']; ?></h1>
            <hr class="text-muted">
            
            <div class="content-description my-4 text-secondary" style="font-size: 1.05rem; line-height: 1.7; text-align: justify;">
                <?php foreach ($donnees_affichees['description'] as $paragraphe) : ?>
                    <p class="mb-3"><?php echo $paragraphe; ?></p>
                <?php endforeach; ?>
            </div>
 
            <div class="my-5">
                <h4 class="text-dark fw-bold mb-3" style="font-size: 1.1rem;">Structure du Code / Capture :</h4>
                <div class="bg-dark text-white p-3 rounded shadow-sm position-relative">
                    <span class="badge bg-success position-absolute top-0 end-0 m-2 font-monospace" style="font-size: 0.7rem;">HTML</span>
                    <pre class="m-0"><code class="font-monospace text-warning" style="font-size: 0.9rem;"><?php echo htmlspecialchars($donnees_affichees['capture_code']); ?></code></pre>
                </div>
            </div>
 
            <div class="my-5">
                <h4 class="text-dark fw-bold mb-3" style="font-size: 1.1rem;">Rendu visuel du thème :</h4>
                <div class="border p-4 bg-light rounded shadow-sm border-2">
                    <?php echo $donnees_affichees['resultat_html']; ?>
                </div>
            </div>
        </div>
 
    </div>
</div>

<?php include("footer.php"); ?>