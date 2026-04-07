<?php

require 'configsql.php';

$categorie_film = $_GET['category'] ?? '';

if(!in_array($categorie_film, ['action', 'drama'])) {


 header("Location: index.php");
   
exit();
}

$recuperation_domaine_film = $pdo -> prepare("SELECT * FROM film WHERE category = :category");
 $recuperation_domaine_film->execute([ 
    'category'=> $categorie_film
]);

$resultat = $recuperation_domaine_film->fetchAll(PDO::FETCH_ASSOC);


  
?>

<!DOCTYPE html>
<html lang="fr" mode-theme="nuit"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Bebas+Neue&family=Epunda+Slab:ital,wght@0,300..900;1,300..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Oswald:wght@200..700&family=Stack+Sans+Headline:wght@200..700&family=Story+Script&display=swap" rel="stylesheet">
    <title>  YARHEINS FILMS </title>
    <link rel="stylesheet" href="film.css">

</head>

<body>

<nav class="navig">
<div class ="titre">
<h1 class ="titre-effet">Film Disponible</h1>
</div>
<div class="menu-personnalise">
  <ul>
    <li><a href="index.php">Acceuil</a></li>
    <li><a href="film.php?category=action">Film d'Action</a></li>
    <li><a  href="film.php?category=drama">Film Drame</a></li>
    <li><a href="cart.php">Achat</a></li>
    <li><a href="login.php">Connexion</a></li>
    <li><a href="inscription.php">S'inscrire</a></li>
   
  </ul>
</div>
<div class ="cube">
  <label class="mode-soleil-lune">
    <input id="theme" type="checkbox">
    <span class="coulissement"></span>
  </label>
</div>

</nav>

<div class="hero-section">
    <h2><?php echo ucfirst(htmlspecialchars($categorie_film)); ?></h2>
    <div class="autre-film" id="galerie_film">
        <?php foreach($resultat as $film): ?>
            <img src="https://image.tmdb.org/t/p/w500<?php echo htmlspecialchars($film['image']); ?>" alt="<?php echo htmlspecialchars($film['title']); ?>">
        <?php endforeach; ?>
    </div>
</div>

</div>



<div class="films-conteneur">
  <h2>
    Film à visionner !
  </h2>
  <div class="grille-film">

 

     <?php foreach( $resultat as $film): ?>
        <div class="carte">
        <a href="descriptionfilm.php?id=<?php echo (int) $film['id']  ; ?>">
        <img src="https://image.tmdb.org/t/p/w500<?php echo  htmlspecialchars( $film['image']) ; ?>" alt="<?php echo htmlspecialchars( $film['title'] ); ?>"
        />
    </a>
        <h3><?php echo  htmlspecialchars( $film['title']) ; ?></h3>
        <p><?php echo  htmlspecialchars( $film['director']); ?></p>
        <p class="prix"> <?php echo htmlspecialchars( $film['price']); ?>€</p>
        <a href="cart.php?id=<?php  echo (int) $film['id']; ?>">Ajouter au panier</a>
        
      </div>
    
     <?php endforeach; ?>

  </div>
</div>

<script src="index.js"></script>
</body>
</html>

