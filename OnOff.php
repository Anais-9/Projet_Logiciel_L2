<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 
    //fichier appelé dans la fonction AfficheBoutonOnOff
	$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
     if (!$connexion){
        echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br/> Erreur : ".mysqli_error()."</p>";
           
    }
	$idS = $_POST["idS"];
	$idPR = $_POST['idPR'];
    $idx = $_POST['idx'];
	OnOff($connexion,$idS,$idPR, $idx);

?>