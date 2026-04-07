<?php
require 'configsql.php';


if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$description_film =  (int) $_GET['id'];
$describ = $pdo->prepare("SELECT * FROM film WHERE id = :num_film");
$describ->execute([

 'num_film' => $description_film,

]);

$cinematique = $describ->fetch(PDO::FETCH_ASSOC);



if(!$cinematique){

    header("Location: index.php");
    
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
    <title>YARHEINS FILMS  </title>
    <link rel="stylesheet" href="description.css">
</head>

<body>

<nav class="navig">
<div class ="titre">
<h1 class ="titre-effet"><?php echo htmlspecialchars( $cinematique['title']); ?></h1>
</div>
<div class="menu-personnalise">
  <ul>
    <li><a href="index.php">Acceuil</a></li>
    <li><a href="film.php?category=action">Film d'Action</a></li>
    <li><a href="film.php?category=drama">Film Drame</a></li>
    <li><a href="cart.php">Achat</a></li>
    <li><a href="login.php">Connexion</a></li>
    <li><a href="inscription.php">S'inscrire</a></li>
     <li><a href="profil.php">Mon Profil</a></li>
  </ul>
</div>
<div class ="cube">
  <label class="mode-soleil-lune">
    <input id="theme" type="checkbox">
    <span class="coulissement"></span>
  </label>
</div>

</nav>


<div class="block-f">
  
  <div class="detail-y">

  <div class="poster-film">
    <div class="hero-section" style="background-image: url('https://image.tmdb.org/t/p/original<?php echo htmlspecialchars( $cinematique['image'] ); ?>')">

</div>
    <div class="info-film">
       <h2><?php echo htmlspecialchars ($cinematique['title']); ?></h2>
<br>
<br>
   <p><?php echo htmlspecialchars( $cinematique['description'] ); ?></p>
   <div class = "acteur">
         <a class="info-realisateur" href="realisateur.php?realisateur=<?php echo urlencode($cinematique['director']); ?>">

         <?php echo htmlspecialchars( $cinematique['director']); ?>
         </a>
        <p><?php echo htmlspecialchars( $cinematique['actors'] ); ?></p>
<p class="prix"><?php echo number_format( $cinematique['price'], 2); ?>€</p>
</div>
       
        <a href="cart.php?id=<?php echo (int) $cinematique['id']; ?>">Ajouter au panier</a>
    </div>
  </div>
  </div> 
</div>

<script src="index.js"></script>
</body>
</html>
