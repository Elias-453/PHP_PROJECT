<?php

session_start();
require 'configsql.php';



if(!isset($_SESSION['identification_utilisateur'])){

    header("Location: login.php");
    exit();
}

if(isset($_GET['deconnexioncompteprofil'])){

    session_destroy();
    header("Location: index.php");
    exit();
}

if(isset($_POST['nouveau_password'])){

   $password_actuel = $_POST['pass'];
   $pseudo = $_POST['pseudo'];
   $nouveau_passsword = $_POST['newpass'];

   


      $verification_ancien_password = $pdo->prepare("SELECT * FROM utilisateur WHERE id = :id");
         $verification_ancien_password->execute([
            'id' => $_SESSION['identification_utilisateur']
      ]);

      $diffusion= $verification_ancien_password->fetch(PDO::FETCH_ASSOC);

      if($diffusion && password_verify($password_actuel, $diffusion['password']) && $diffusion['username'] === $pseudo){


       $newcode = password_hash($nouveau_passsword, PASSWORD_DEFAULT);
       $MAJ_newcode = $pdo->prepare("UPDATE utilisateur SET password = :pass WHERE id= :id");
        
       $MAJ_newcode->execute([
    'pass'=> $newcode,
        'id' => $_SESSION['identification_utilisateur']
        ]);

      $reussite = "Mot de passe modifié";
     
} elseif($password_actuel != "" && $pseudo != "" && $nouveau_passsword != "" ) {

          $echec_cuisant = "Votre modification de mot de passe a échoué";
        }
   }


$achat = $_SESSION['identification_utilisateur'];

$historique_panier = $pdo->prepare(" SELECT film.title , film.image , film.price , film.director , film.description ,film.id as film_id ,COUNT(historique_panier_achat.movie_id) as quantite FROM film JOIN historique_panier_achat ON film.id = historique_panier_achat.movie_id WHERE historique_panier_achat.user_id = :utilisateur_achat GROUP BY film.id"); 
$historique_panier->execute([
'utilisateur_achat' => $_SESSION['identification_utilisateur']
]);

$historique = $historique_panier->fetchAll(PDO::FETCH_ASSOC);

$prix_total = 0;

foreach($historique as $film){
    $prix_total += $film['price'] * $film['quantite'];
}

?>
<!DOCTYPE html>
<html lang="fr" mode-theme="nuit">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;600&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="profil.css">
</head>
<body>

<nav class="navig">
    <div class="titre">
        <h1 class="titre-effet">YARHEINS FILMS</h1>
    </div>
    <div class="menu-personnalise">
        <ul>
            <li><a href="index.php">Acceuil</a></li>
            <li><a href="film.php?category=action">Film d'Action</a></li>
            <li><a href="film.php?category=drama">Film Drame</a></li>
            <li><a href="cart.php">Achat</a></li>
        </ul>
    </div>
    <div class="cube">
        <label class="mode-soleil-lune">
            <input id="theme" type="checkbox">
            <span class="coulissement"></span>
        </label>
    </div>
</nav>

<div class="profil">
    <h2>Mon Profil</h2>

    <?php


     $affichage_donne = $pdo->prepare("SELECT username, email FROM utilisateur WHERE id = :id");

$affichage_donne->execute(['id' => $_SESSION['identification_utilisateur']]);

        $info_user = $affichage_donne->fetch(PDO::FETCH_ASSOC);
    ?>

    <?php if($info_user): ?>

        <p>Pseudo :<?= htmlspecialchars($info_user['username'])  ?></p>
    <br>
    
        <p>Email: <?= htmlspecialchars($info_user['email'])?></p>
    <?php else: ?>
  
        <p>Erreur utilisateur</p>



    <?php endif; ?>

</div>
<div class="contenaire">
<div class="formulaire">
    <form method="POST" action="">

        <div class="champ">
            <label for="pass">Mot de passe Actuel</label>
            <input type="password" id="pass" name="pass" required>
        </div>

        <div class="champ">
            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo" required>
        </div>

        <div class="champ">
            <label for="newpass">Nouveau Mot de passe</label>

            <input type="password" id="newpass" name="newpass" required>

        </div>

        <p>Confirmez votre nouveau mot de passe ci-dessous !</p>

        <?php if(isset($reussite)): ?>

    <p class="message-succes"><?= $reussite ?></p>

<?php endif; ?>

<?php if(isset($echec_cuisant)): ?>

    <p class="message-echec"><?= $echec_cuisant ?></p>

<?php endif; ?>



        <input type="submit" name="nouveau_password" value="Modifier">

    </form>
</div>
</div>

<div class="profil-section">

    <h2>Vos films achetés</h2>


    <?php if(empty($historique)) :?>

        <p class="message">Vous n'avez acheté aucun film !</p>



    <?php else :?>

        <div class="grille-film">
            <?php foreach($historique as $panier_hist): ?>
            <div class="carte">
                
            <a href="descriptionfilm.php?id=<?= (int)$panier_hist['film_id']; ?>">
                    <img src="https://image.tmdb.org/t/p/w500<?php echo  htmlspecialchars($panier_hist['image']); ?>" alt="<?=htmlspecialchars($panier_hist['title']); ?>"/>
                </a>

                <h3><?=htmlspecialchars($panier_hist['title']); ?></h3>

                <p><?=htmlspecialchars($panier_hist['director']); ?></p>

                <p class="prix"><?=htmlspecialchars($panier_hist['price']); ?>€</p>
                <p>Acheté <?= htmlspecialchars( $panier_hist['quantite'] );?> fois</p>
            </div>

            <?php endforeach; ?>
        </div>


    <?php endif; ?>
     <br>

    <h1 class="total">Achat TTC : <?= number_format($prix_total, 2)  ?> €</h1>

            <br>
            <br>

    <a href="profil.php?deconnexioncompteprofil">Se déconnecter</a>

</div>

<script src="index.js"></script>

</body>
</html>