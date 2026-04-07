<?php
session_start();

$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="inscription.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet"/>
</head>

<body>
    
<main class="log">
    <form method="POST" action="traitement.php">
        <h1>Inscription</h1>

       <div class="contenu">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" placeholder="Indiquez votre nom ...">
</div>

<div class="contenu">
    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" placeholder="Indiquez votre prénom ...">
</div>

<div class="contenu">
    <label for="Email">Email</label>
    <input type="email" id="Email" name="Email" placeholder="Indiquez votre email ..." required>
</div>

<div class="contenu">
    <label for="pseudo">Pseudo</label>
    <input type="text" id="pseudo" name="pseudo" placeholder="Indiquez votre Pseudo ...">
</div>

<div class="contenu">
    <label for="pass">Mot de passe</label>
    <input type="password" id="pass" name="pass" placeholder="Indiquez votre mot de passe ...">
</div>

<button class ="yan"  type = "submit" name = "reussite" >Inscription</button>

<p>Déja un compte ? <a href="login.php">Se connecter </a>  </p>
    </form>
</main>
</body>
</html>

<?php if(isset($erreur)): ?>
    <p style="color:red"><?php echo $erreur; ?></p>
<?php endif; ?>