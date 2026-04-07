<?php

require 'configsql.php';


$realisateur_film = $_GET['realisateur'] ?? '';
if(empty($realisateur_film)){
    header("Location: index.php");
    exit();
}

$realisateur_film = $_GET['realisateur'];

$info_realisateur = $pdo -> prepare("SELECT * FROM film WHERE director = :realisateur");
$info_realisateur->execute([ 
    'realisateur'=> $realisateur_film
]);

$extraction = $info_realisateur->fetchAll(PDO::FETCH_ASSOC);



  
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
    <link rel="stylesheet" href="index.css">
</head>

<body>

<nav class="navig">
<div class ="titre">
<h1 class ="titre-effet">Information Realisateur</h1>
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

<div class="hero-realisateur" >
  
   <h2>Le role du réalisateur</h2>
   <br>
    <p>Le réalisateur cinématographique est l'artiste chargé de diriger la fabrication d'une œuvre audiovisuelle.</p>
      <p> Son rôle principal est de traduire le scénario en images et en sons, en assurant la cohérence artistique et narrative du film. Les responsabilités du réalisateur sont vastes et englobent tous les aspects de la production cinématographique.</p>


  </form>
</div>

</div>

<div class="autre-film" id="galerie"></div>

<div class="films-conteneur">
  <h2>Participation cinématique </h2>
  <p></p>
  <div class="grille-film">

 

     <?php foreach( $extraction as $film): ?>
        <div class="carte">
        <a href="descriptionfilm.php?id=<?php echo (int)$film['id']; ?>">
        <img src="https://image.tmdb.org/t/p/w500<?php echo htmlspecialchars(  $film['image']); ?>" alt="<?php echo htmlspecialchars( $film['title']); ?>"
        />
    </a>
        <h3><?php echo htmlspecialchars( $film['title'] ); ?></h3>
       <p class="info-realisateur" href="realisateur.php?realisateur=<?php echo htmlspecialchars( $film['director']); ?>">

       <?php echo htmlspecialchars( $film['director'] ); ?>
     </p>
        <p class="prix"><?php echo htmlspecialchars( $film['price']); ?>€</p>
        <a href="cart.php?id=<?php echo  (int)$film['id']; ?>">Ajouter au panier</a>
        
      </div>
    
     <?php endforeach; ?>

  </div>
</div>

<script src="index.js"></script>
</body>
</html>

