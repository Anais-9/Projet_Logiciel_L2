<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 

	$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
     if (!$connexion){
        echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
    }
	$prenom = $_POST['employe_prenom'];
	$nom = $_POST['employe_nom'];
	$mailE = $_POST['employe_mail'];
	$dateVisite = $_POST['dateVisite'];
	$heureVisite = $_POST['heureVisite'];
	$nbPersonneMax = $_POST['nbPersonneMax'];
	$nomClimat = $_POST['climat'];

	//fonction qui va ajouter dans la base de donnée les informations concernant la nouvelle visite
    ajoutVisite($connexion, $dateVisite, $heureVisite, $prenom, $nom, $mailE, $nbPersonneMax, $nomClimat);

?>