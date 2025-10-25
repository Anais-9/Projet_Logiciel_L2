#!/usr/bin/php
<?php  require('include/connect.php'); ?>

<?php 
//script php pour le bouton, mit dans le on action de la scene du bouton

// 2. Connexion à la base
$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
if (!$connexion)
{
  echo "Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br> Erreur : ".mysqli_error()."";
 
}
//requête pour mettre à jour les données de la base de donnée
$query = "update CapteurBouton set dateCB = CURDATE(), heureCB = NOW() ";
$MAJ = mysqli_query($connexion,$query);
if(!$MAJ){
    echo "Erreur lors de la requête ajout capteurBouton dans la base de donnée: ";
    echo "<p>Message d'erreur: ".mysqli_error($connexion);
    
}
system('/home/pi/piface/libpifacecad/pifacecad open');
system('/home/pi/piface/libpifacecad/pifacecad backlight on');
system('/home/pi/piface/libpifacecad/pifacecad write "Plante arrosee a"');

sleep(8);
$heure = date("H:i:s");
system('/home/pi/piface/libpifacecad/pifacecad write "Heure: '.$heure.' "');

sleep(8);
$date = date("d:m:Y");
system('/home/pi/piface/libpifacecad/pifacecad write "Date: '.$date.' "');

sleep(8);
system('/home/pi/piface/libpifacecad/pifacecad backlight off');



?>