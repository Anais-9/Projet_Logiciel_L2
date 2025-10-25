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
  <?php AfficheBoutonAjoutVisite($mail, $connexion); ?>
    <section class="section-visites">
    
        <h2>🌿 Visites du jour</h2>
        <p>Découvrez les serres aujourd'hui !</p>
        

    <?php AfficheVisitesJour($mail, $connexion); ?>
    
        <div class="more"><a href="#">En voir plus &raquo;</a></div>
    </section>

    <section class="section-visites">
        <h2>🔮 Visites à venir</h2>
        <p>Ne manquez pas les prochaines visites !</p>
        

        <?php AfficheVisitesAvenir($mail, $connexion); ?>
        
        <div class="more"><a href="#">En voir plus &raquo;</a></div>
    </section>
</main>

<?php require('include/pied.php'); ?>