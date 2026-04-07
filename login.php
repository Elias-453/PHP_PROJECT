
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="inscription.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet"/>
    <title>Login</title>
</head>
<body>
     
    <main class="log">

<h1>Connexion</h1>

<?php

require 'configsql.php';
session_start(); 


if($_SERVER["REQUEST_METHOD"] == "POST"){
  
  $pseudo = $_POST['pseudo'];
  $Email = $_POST['Email']; 
  $pass = $_POST['pass'];

    if($Email != "" && $pseudo!= "" && $pass!= ""){
  
    $transmission = $pdo->prepare("SELECT * FROM utilisateur WHERE username = :pseudo AND  email = :Email" ); 
    $transmission->execute(['Email' => $Email, 'pseudo' => $pseudo]);
    $reponse = $transmission->fetch();
  
    if($reponse && password_verify($pass , $reponse['password'])){
      $_SESSION['identification_utilisateur'] = $reponse['id'];
      $_SESSION['pseudo'] = $reponse['username'];
     header("Location: index.php");
     exit();
  
    } else {
          $message_erreur = "Email ou mot de passe incorrect";
      }
}  
    
}
?>

  <form method="POST"  action="" >

<div class="contenu">
  <label for="pseudo">Pseudo</label>
  <input type="text" name ="pseudo" id="pseudo" placeholder="Ecrivez votre Pseudo" required>
</div>

  <div class="contenu">
  <label for="Email">Email</label>
  <input type="email" name ="Email" id="Email" placeholder="Ecrivez votre Email" required>
</div>

  <div class="contenu">
  <label for="password">Password</label>
  <input type="password" name ="pass" id="pass" placeholder="Ecrivez votre mot de passe" required>
</div>
  
  <button class="yan" type="submit" name="connexion">Connexion</button>
  <p> Pas encore de compte ? <a href="inscription.php" >S'inscrire</a> </p>

</form>


<?php
if( isset($message_erreur)){
?>
<p><?php echo $message_erreur; ?> </p>

<?php

}


?>
</main>
</body>
</html>



