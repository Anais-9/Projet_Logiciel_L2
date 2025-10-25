<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 

	$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
     if (!$connexion){
        echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
    }
	$nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
	$mailU = $_POST['utilisateur_mail'];
    $idV = $_POST['idV'];
	
    inscrireVisite($connexion, $nom, $prenom, $mailU, $idV);

?>