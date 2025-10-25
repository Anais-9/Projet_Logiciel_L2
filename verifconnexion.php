<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

 <?php 

      
      $connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
      if (!$connexion)
        {
            echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
        }

      $mail = $_POST["mail"]; //recuperation du pseudo qui est dans le formulaire de connexion et qui a comme nom pseudo (entre "" doit avoir le meme nom que le name dans le formulaire)
      $pwd = $_POST["pwd"];

      verifieProfil($connexion, $mail, $pwd);

?>