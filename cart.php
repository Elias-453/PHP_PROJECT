<?php

session_start();
require 'configsql.php';

if(!isset($_SESSION['identification_utilisateur'])){
  header("Location: login.php");
  exit();
}


if(isset($_GET['annulationdeachatchoisi'])){
     $supprimer_film_choisi=  (int) $_GET['annulationdeachatchoisi'];

  $supprimer_film_panier = $pdo->prepare("DELETE FROM carte WHERE id = :carte_id AND user_id = :user_id");
 
  $supprimer_film_panier->execute([

        'user_id' => $_SESSION['identification_utilisateur'],
        'carte_id' => $supprimer_film_choisi
    ]);


    header("Location: cart.php");
    exit();
}

if(isset($_GET['nettoyercontenuepanier'])){

 $vidage_contenu_panier = $_GET['nettoyercontenuepanier'];
  $vider_panier = $pdo->prepare("DELETE FROM carte WHERE user_id = :user_id");

  $vider_panier->execute(['user_id' => $_SESSION['identification_utilisateur']]);

    header("Location: cart.php");
    exit();
  }

if(isset($_GET['id'])){

    $identification =  (int) $_GET['id'];

    $verification = $pdo->prepare("SELECT * FROM carte WHERE user_id = :user AND movie_id = :film");
    $verification->execute([


    'user' => $_SESSION['identification_utilisateur'],
        'film' => $identification

    ]);

    if(!$verification->fetch()){

   $insertion_sql_carte = $pdo->prepare("INSERT INTO carte (user_id, movie_id) VALUES(:utilisateur, :film)");
     $insertion_sql_carte->execute([

     'utilisateur' => $_SESSION['identification_utilisateur'],
     'film' => $identification
  ]);
    }
}

$acces_info_film = $pdo->prepare("SELECT  film.id as  film_id, film.image, film.title, film.director, film.actors, film.price, film.category, film.description, carte.id as carte_id FROM film JOIN carte ON film.id = carte.movie_id WHERE carte.user_id = :user_id");
$acces_info_film->execute([

    'user_id' => $_SESSION['identification_utilisateur']
]);

$panier_achat_film = $acces_info_film->fetchAll(PDO::FETCH_ASSOC);

$prix_total = 0;
foreach($panier_achat_film as $film_cinema){
    $prix_total += $film_cinema['price'];
}

if(isset($_GET['validation-achat'])){
    foreach($panier_achat_film as $film_cinema){
       
 $achat = $pdo->prepare("INSERT INTO historique_panier_achat (user_id, movie_id) VALUES(:utilisateur_client, :film)");
        
 $achat->execute([

 'utilisateur_client' => $_SESSION['identification_utilisateur'],
 'film' => $film_cinema['film_id']
 ]);
   
}
 $vider = $pdo->prepare("DELETE FROM carte WHERE user_id = :utilisateur_client");
 $vider->execute(['utilisateur_client' => $_SESSION['identification_utilisateur']]);

 header("Location: profil.php");
 exit();
}


?>

<!DOCTYPE html>
<html lang="fr" mode-theme="nuit"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Bebas+Neue&family=Epunda+Slab:ital,wght@0,300..900;1,300..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Oswald:wght@200..700&family=Stack+Sans+Headline:wght@200..700&family=Story+Script&display=swap" rel="stylesheet">
    <title>Votre Panier</title>
    <link rel="stylesheet" href="cart.css">
</head>

<body>

<nav class="navig">
<div class="titre">
<h1 class="titre-effet">VOTRE PANIER</h1>
</div>
<div class="menu-personnalise">
  <ul>
    <li><a href="index.php">Acceuil</a></li>
    <li><a href="film.php?category=action">Film d'Action</a></li>
    <li><a href="film.php?category=drama">Film Drame</a></li>
    <li><a href="login.php">Connexion</a></li>
    <li><a href="inscription.php">S'inscrire</a></li>
    <li><a href="profil.php">Compte Profil</a></li>
  </ul>
</div>
<div class="cube">
  <label class="mode-soleil-lune">
    <input id="theme" type="checkbox">
    <span class="coulissement"></span>
  </label>
</div>
</nav>

<div class="hero-panier">
   <h2>Bienvenue dans votre Panier</h2>
   <p>Obtenez votre film en FULL HD et telechargeable à volonté.</p>
<br>
   <p>Retrouvez ici les films que vous avez sélectionnés.</p>
<p>Avant de finaliser votre achat, prenez un moment pour vérifier votre sélection.</p>

</div>


<div class="films-conteneur">
  <h2>Achat Film</h2>

  <div class="grille-film">
    <?php foreach ($panier_achat_film as $film_cinema): ?>
      <div class="carte">
        <a href="descriptionfilm.php?id=<?php echo (int) $film_cinema['carte_id']; ?>">
          <img src="https://image.tmdb.org/t/p/w500<?php echo htmlspecialchars( $film_cinema['image'] ); ?>" alt="image_film"/>

        </a>
        <h3><?php echo htmlspecialchars( $film_cinema['title'] ); ?></h3>

        <p><?php echo htmlspecialchars($film_cinema['director']); ?></p>
        <p class="prix"><?php echo htmlspecialchars($film_cinema['price'] ); ?>€</p>

        <a href="cart.php?annulationdeachatchoisi=<?php echo (int) $film_cinema['carte_id']; ?>">Supprimer le produit</a>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="panier-client">
    <p class="prix-ttc">Le prix de votre Panier a atteint <?php echo number_format($prix_total, 2); ?>€</p>
  </div>

  <div class="action-panier">
    <a class="bouton-vider" href="cart.php?nettoyercontenuepanier=">Libérer votre panier</a>
 
    <a class="bouton-valider" href="cart.php?validation-achat=">Valider l achat</a>
  </div>

</div>

<script src="index.js"></script>
</body>
</html>