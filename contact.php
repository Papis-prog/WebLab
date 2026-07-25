<?php
session_start();

// Jeton anti-CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$succes  = false;
$erreurs = [];
$valeurs = ['prenom' => '', 'nom' => '', 'email' => '', 'telephone' => '', 'adresse' => '', 'formation' => '', 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Vérification du jeton CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $erreurs[] = "Formulaire invalide ou expiré, veuillez réessayer.";
    }

    // Récupération et nettoyage des champs
    $valeurs['prenom']    = trim($_POST['prenom'] ?? '');
    $valeurs['nom']       = trim($_POST['nom'] ?? '');
    $valeurs['email']     = trim($_POST['email'] ?? '');
    $valeurs['telephone'] = trim($_POST['telephone'] ?? '');
    $valeurs['adresse']   = trim($_POST['adresse'] ?? '');
    $valeurs['formation'] = trim($_POST['formation'] ?? '');
    $valeurs['message']   = trim($_POST['message'] ?? '');

    // Contrôles de saisie
    if ($valeurs['prenom'] === '' || strlen($valeurs['prenom']) < 2) {
        $erreurs[] = "Le prénom doit contenir au moins 2 caractères.";
    }
    if ($valeurs['nom'] === '' || strlen($valeurs['nom']) < 2) {
        $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
    }
    if ($valeurs['email'] === '' || !filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    if ($valeurs['adresse'] === '' || strlen($valeurs['adresse']) < 5) {
        $erreurs[] = "L'adresse est trop courte ou manquante.";
    }
    $formations_valides = ["HTML", "CSS", "PHP", "Bootstrap", "JQuery"];
    if (!in_array($valeurs['formation'], $formations_valides, true)) {
        $erreurs[] = "Veuillez choisir une formation dans la liste.";
    }

    if (empty($erreurs)) {
        $succes = true;
        // Nouveau jeton après succès (évite le renvoi du formulaire)
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

// Échappement pour l'affichage (protection XSS)
function e($valeur) {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}
$page_title = "Inscription à une formation WebLab - Dév. Web";
$meta_description = "Inscrivez-vous à une formation WebLab en développement web : remplissez le formulaire et nous vous recontactons rapidement.";
$meta_robots = "index, follow";
$canonical_url = "https://www.weblab-formation.sn/contact.php";
?>
<?php include("header.php"); ?>
<?php include("menu.php"); ?>
<main>
<h1>Inscription à une formation WebLab</h1>

<?php if ($succes): ?>
<p class="confirmation">
    Merci <?php echo e($valeurs['prenom']); ?> <?php echo e($valeurs['nom']); ?> !
    Votre inscription à la formation <strong><?php echo e($valeurs['formation']); ?></strong>
    a bien été enregistrée. Nous vous contacterons au <?php echo e($valeurs['telephone']); ?>
    ou à <?php echo e($valeurs['email']); ?>.
</p>
<?php endif; ?>

<?php if (!empty($erreurs)): ?>
<div class="erreurs">
    <strong>Merci de corriger les erreurs suivantes :</strong>
    <ul>
        <?php foreach ($erreurs as $erreur): ?>
        <li><?php echo e($erreur); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="post" action="contact.php" class="contact-form" novalidate>
<input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

<label for="prenom">Prénom :</label><br>
<input type="text" id="prenom" name="prenom" minlength="2" maxlength="50" value="<?php echo e($valeurs['prenom']); ?>" required><br><br>

<label for="nom">Nom :</label><br>
<input type="text" id="nom" name="nom" minlength="2" maxlength="50" value="<?php echo e($valeurs['nom']); ?>" required><br><br>

<label for="email">Email :</label><br>
<input type="email" id="email" name="email" maxlength="100" value="<?php echo e($valeurs['email']); ?>" required><br><br>

<label for="telephone">Téléphone :</label><br>
<input type="tel" id="telephone" name="telephone" placeholder="77 652 34 56 " value="<?php echo e($valeurs['telephone']); ?>" required><br><br>

<label for="adresse">Adresse :</label><br>
<input type="text" id="adresse" name="adresse" maxlength="150" placeholder="Numéro, rue, ville, code postal" value="<?php echo e($valeurs['adresse']); ?>" required><br><br>

<label for="formation">Formation souhaitée :</label><br>
<select id="formation" name="formation" required>
    <option value="">-- Choisissez une formation --</option>
    <option value="HTML" <?php echo $valeurs['formation'] === 'HTML' ? 'selected' : ''; ?>>HTML</option>
    <option value="CSS" <?php echo $valeurs['formation'] === 'CSS' ? 'selected' : ''; ?>>CSS</option>
    <option value="PHP" <?php echo $valeurs['formation'] === 'PHP' ? 'selected' : ''; ?>>PHP</option>
    <option value="Bootstrap" <?php echo $valeurs['formation'] === 'Bootstrap' ? 'selected' : ''; ?>>Bootstrap</option>
    <option value="JQuery" <?php echo $valeurs['formation'] === 'JQuery' ? 'selected' : ''; ?>>JQuery</option>
</select><br><br>

<label for="message">Message (optionnel) :</label><br>
<textarea id="message" name="message" maxlength="1000" rows="5"><?php echo e($valeurs['message']); ?></textarea><br><br>

<input type="submit" value="S'inscrire">
</form>
</main>
<?php include("footer.php"); ?>