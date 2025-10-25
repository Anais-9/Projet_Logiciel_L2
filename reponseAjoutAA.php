<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php


$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE, BD);
if (!$connexion) {
    echo "<p>Connexion échouée : " . mysqli_error($connexion) . "</p>";
}

$dateAA = $_POST['dateAA'];
$heureAA = $_POST['heureAA'];
$nbMax = $_POST['nbMax'];
$typeAA = $_POST['typeAA'];
$prenomE = $_POST['employe_prenom'];
$nomE = $_POST['employe_nom'];
$mailE = $_POST['employe_mail'];

ajoutAA($connexion,$dateAA, $heureAA, $nbMax, $typeAA, $prenomE, $nomE, $mailE);
?>






