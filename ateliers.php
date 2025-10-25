<?php require('include/entete.php'); ?>
<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php 
session_start();

if (empty($_SESSION['mail'])) {
    $_SESSION['message'] = "Vous n'êtes pas connectés.";
    header("Location: login.php");
} else {
    $mail = $_SESSION['mail'];
}

$connexion = mysqli_connect("p:" . SERVEUR, NOM, PASSE, BD);
if (!$connexion) {
    echo "<p>Problème : Connexion au serveur " . SERVEUR . " ou à la base " . BD . " impossible. <br> Erreur : " . mysqli_error() . "</p>";
}
?>

<!-- Fonction qui va affiché en-dessous de l'en-tête si c'est un employé ou un utilisateur qui est connecté 
 ainsi que son nom et prénom
-->
<?php
AfficheNomSession($mail,$connexion)
?>
<main>

 
  
  <section class="section-visites">
    <h2>📘 Ateliers d'apprentissage</h2>
    <p>Découvrez nos ateliers accessibles aux acheteurs !</p>
    <?php AfficheBoutonInscriptionAA($connexion, $mail)?>
    <?php AfficheBoutonAjoutAA($connexion,$mail) ?>
    <?php AfficheAteliersApprentissage($mail, $connexion); ?>
  </section>

  <!-- Ateliers Soins -->
  <section class="section-visites">
    <h2>🧴 Ateliers de soins (réservés aux parrains)</h2>
    <p>Offrez des soins à votre plante, réservé aux parrains.</p>
     <?php
      AfficheBoutonAjoutAS($connexion,$mail)
    ?>
    <?php AfficheAteliersSoins($mail, $connexion); ?>
  </section>


</main>

<?php require('include/pied.php'); ?>
