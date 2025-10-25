<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php


$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE, BD);
if (!$connexion) {
    echo "<p>Connexion échouée : " . mysqli_error($connexion) . "</p>";
}


$idAA = $_POST['atelier_id'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$mail = $_POST['mail'];


inscritAA($connexion, $idAA, $prenom, $nom, $mail);
?>

