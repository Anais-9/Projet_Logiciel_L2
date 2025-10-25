<?php  require('include/entete.php'); ?>
<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>
<?php  require('include/idXDomoticz.php'); ?>
<?php  require('include/idS.php'); ?>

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
    
    <a href=serres.php id="btnSerre">Retour aux serres</a>
    
    <div class=texteSerre>
        <br>
        <h2>Serre désertique</h2>
        <?php $var = "Désertique" ?>
        <?php AfficheInfoSerre($connexion, $var) ?>
    </div>
   
    <div>
      <?php
        RecupDonneePorte($connexion, DESERTIQUE);
        RecupDonneeMultiSensor($connexion, DESERTIQUE);
        RecupDonnePrise($connexion, $mail, DESERTIQUE);
        AfficheBoutonOnOffPrise($connexion, $mail, DESERTIQUE);
        AfficheDonneeSerre($connexion, $mail, DESERTIQUE);
        
      ?>
    </div>
    <div>
    <?php
      AfficheBoutonAjoutPlante($connexion,$mail)
    ?>
    </div>
    <div>
        <h2>Plantes Désertique</h2>
        <div class="affichePlante-container">
            <?php
            AffichePlantesSerre($connexion,$var,$mail)
            ?>
        </div>
    </div>


</main>

<?php  require('include/pied.php'); ?>
