<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 

	$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
     if (!$connexion){
        echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
    }

	$nomP = $_POST['nomP'];
	$dureeVie = $_POST['dureeVie'];
	$etatSante = $_POST['etatSante'];
	$prix = $_POST['prix'];
	$voieExtinction = $_POST['voieExtinction'];
	$nomClimat = $_POST['climat'];
	$idTP = $_POST['idTP'];
	//fonction qui va ajouter dans la base de donnée les informations concernant la nouvelle plante
   	ajoutPlante($connexion, $nomP, $dureeVie, $etatSante, $prix, $voieExtinction, $nomClimat, $idTP );

?>

