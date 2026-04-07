




<?php
session_start();

require 'configsql.php';

if(isset($_POST['reussite'])){

  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $Email = $_POST['Email'];
  $pseudo = $_POST['pseudo'];
  $pass = $_POST['pass'];


    if(!filter_var($Email, FILTER_VALIDATE_EMAIL)){

  $_SESSION['erreur'] = "Email invalide";
  

    header("Location: inscription.php");

    exit();
  }

  $securite_code = password_hash($pass, PASSWORD_DEFAULT);

try{

  $requete = $pdo->prepare("INSERT INTO utilisateur (username, nom, prenom, email, password) VALUES(:pseudo, :nom, :prenom, :Email, :pass)");
  $requete->execute(
    array(
      "pseudo" => $pseudo,
      "nom" => $nom,
      "prenom" => $prenom,
      "Email" => $Email,
      "pass" => $securite_code,
    )
  
 );

echo "l'inscription a été une franche réussite";

  header("Location: index.php");

  exit();
  } 
   catch(Exception $e) {
    $_SESSION['erreur'] = " INFO : L'email est déjà été utilisé";

    header("Location: inscription.php");
    
    exit();
}
  
}
  

?>