<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? $page_title : 'WebLab - Formations & Développement Web'; ?></title>
<?php if (isset($meta_description)): ?>
<meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
<?php endif; ?>
<meta name="robots" content="<?php echo isset($meta_robots) ? htmlspecialchars($meta_robots) : 'index, follow'; ?>">
<?php if (isset($canonical_url)): ?>
<link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
<?php endif; ?>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@2.15.1/devicon.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<?php if (isset($extra_css)) { echo $extra_css; } ?>
</head>
<body>
<header class="banniere">
    <div class="banniere-haut">
        <div class="banniere-texte">
            <p class="banniere-titre">WebLab</p>
            <p class="banniere-soustitre">Formations &amp; Développement Web</p>
        </div>
        <img class="banniere-illustration" src="weblab-banniere.svg" alt="Illustration WebLab : laptop et fiole de code">
    </div>
    <div class="banniere-icones">
        <i class="devicon-html5-plain colored" title="HTML"></i>
        <i class="devicon-css3-plain colored" title="CSS"></i>
        <i class="devicon-php-plain colored" title="PHP"></i>
        <i class="devicon-bootstrap-plain colored" title="Bootstrap"></i>
        <i class="devicon-jquery-plain colored" title="JQuery"></i>
    </div>
</header>