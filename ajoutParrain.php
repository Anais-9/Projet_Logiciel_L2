<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 

	$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
     if (!$connexion){
        echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
    }
	$idP = $_POST['idP'];
	$prix_parrainage_mensuel = $_POST['prix_parrainage_mensuel'];
	$prenomU = $_POST['utilisateur_prenom'];
	$nomU = $_POST['utilisateur_nom'];
	$mailU = $_POST['utilisateur_mail'];
	$surnom = $_POST['surnom'];

	//fonction qui va ajouter dans la base de donnée les informations concernant le nouveau parrain
	ajoutParrain($connexion, $prenomU, $nomU, $mailU, $surnom, $idP, $prix_parrainage_mensuel);

?>