<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 

	$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
     if (!$connexion){
        echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
    }

    $mail = $_POST['mail'];
	$idPA = $_POST['idPA'];
    $idP = $_POST['idP'];
    $choix = $_POST['choixparrain'];
   	suppressionParrain($connexion, $mail, $choix, $idPA, $idP);

?>

