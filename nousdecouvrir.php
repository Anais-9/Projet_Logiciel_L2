<?php  require('include/entete.php'); ?>
<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php
    
    // code PHP permettant de gérer le fait que l'utilisateur est bien logué et la connection à la BD pour la page.
    // Ce code pourrait être intégré dans une fonction car répété à chaque début de page. Attention toutefois dans ce cas-là à bien gérer les variables (locales et globales)

    // 1 . Gestion du login
    // Le login est stocké en variable de session si l'utilisateur est correctement logué.

    // obligatoire de prolonger la session
    session_start();

    // S'il n'y a rien dans la variable de session, on redirige vers la page de login
     if (empty($_SESSION['mail']))
    {
      $_SESSION['message']="Vous n'êtes pas connectés.";
      // on redirige vers login
      header("Location:login.php");
    }
    // sinon on stocke l'utilisateur courant dans la variable $pesudo
    else
    {
      $mail = $_SESSION['mail'];
    }


    // 2. Connexion à la base
    $connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE,BD);
    if (!$connexion)
    {
      echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br> Erreur : ".mysqli_error()."</p>";
     
    }
    
?>
<!-- Fonction qui va affiché en-dessous de l'en-tête si c'est un employé ou un utilisateur qui est connecté 
 ainsi que son nom et prénom
-->
<?php
AfficheNomSession($mail,$connexion)
?>

<main>
  <p>
    Découvrez nos serres innovantes, conçues pour une agriculture respectueuse de la planète 🌍
  </p>

  <h2>De nouvelles serres arrivent dans Les jardins du Muséum de Toulouse !</h2>
  <h4><strong>Notre but :</strong> les protéger !</h4>

  <div class="serre">
    <p><strong>En quoi consiste notre projet ?</strong></p>
    <p>
      Pour les 6 nouvelles serres des Jardins du Muséum de Toulouse, nous avons implémenté une solution domotique pour gérer les différentes serres et leurs conditions climatiques afin de protéger les plantes.
      Chaque serre représente un climat spécifique :
    </p>
    <ul>
      <li>Désertique</li>
      <li>Tropical</li>
      <li>Tempéré</li>
      <li>Océanique</li>
      <li>Glaciaire</li>
      <li>Spécial pour le cannabis (usage pharmaceutique)</li>
    </ul>
    <p>
      Elles abritent divers types de plantes, y compris des espèces en voie d’extinction.
    </p>
  </div>
  <br><br>

  <h3>Plusieurs avantages utilisateurs qui nous démarquent :</h3>
  <div class="serre">
    
    <p><strong>Parrainer :</strong></p>
    <ul>
      <li>Donnez un nom à votre plante</li>
      <li>Surveillez son état grâce aux mesures</li>
      <li>Participez à des ateliers pour apprendre à en prendre soin</li>
      <li>Recevez des photos et vidéos récapitulatives</li>
      <li>Voyagez dans le pays d’origine de la plante</li>
      <li>Profitez de tout cela pour seulement 15 à 40€/mois</li>
    </ul>
  </div>
  <br>
  <div class="serre">
    <p><strong>Acheter :</strong></p>
    <ul>
      <li>Protégez votre plante</li>
      <li>Suivez son évolution en atelier</li>
      <li>Apprenez à en prendre soin lors d’ateliers</li>
    </ul>
  </div>
  <br>
  <div class="serre">
    <p><strong>Visiter :</strong></p>
    <ul>
      <li>Comprenez les plantes et leurs climats</li>
      <li>Sensibilisez les visiteurs à la nature</li>
      <li>Contribuez à la protection des espèces</li>
    </ul>
    
  </div>
</main>


<?php require('include/pied.php'); ?>