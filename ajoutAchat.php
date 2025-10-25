<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 

	$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
     if (!$connexion){
        echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
    }
	$idPA = $_POST["idPA"];
	$idP = $_POST["idP"];
	$prenomU = $_POST['utilisateur_prenom'];
	$nomU = $_POST['utilisateur_nom'];
	$mailU = $_POST['utilisateur_mail'];
	//fonction qui va ajouter dans la base de donnée les informations concernant l'achat qui vient d'être fait
	ajoutAchat($connexion, $prenomU, $nomU, $mailU, $idP, $idPA);

?>