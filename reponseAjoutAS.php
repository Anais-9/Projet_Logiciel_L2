<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php


$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE, BD);
if (!$connexion) {
    echo "<p>Connexion échouée : " . mysqli_error($connexion) . "</p>";
}



    $typeAS = $_POST['typeAS'];
    $dateAS = $_POST['dateAS'];
    $heureAS =  $_POST['heureAS'];
    $prenomE = $_POST['employe_prenom'];
    $nomE = $_POST['employe_nom'];
    $mailE = $_POST['employe_mail'];

ajoutAS($connexion, $dateAS, $heureAS, $typeAS, $prenomE, $nomE, $mailE)
?>
