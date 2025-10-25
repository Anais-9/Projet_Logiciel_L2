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
    <p>Découvrez nos serres innovantes, conçues pour une agriculture respectueuse de la planète 🌍</p>

    <div class="serres-container">
        <a href="tropicale.php" class="serre-link">
            <div class="serre">
                <h3>Serre Tropicale</h3>
                <p>Offrez-vous un bout de jungle luxuriante à la maison.</p>
            </div>
        </a>
        <a href="tempere.php" class="serre-link">
            <div class="serre">
                <h3>Serre Tempéré</h3>
                <p>Des plantes équilibrées, adaptées à tous les climats et faciles à cultiver.</p>
            </div>
        </a>
        <a href="desertique.php" class="serre-link">
            <div class="serre">
                <h3>Serre Désertique</h3>
                <p>Des plantes robustes, idéales pour un intérieur moderne et facile à entretenir.</p>
            </div>
        </a>
        <a href="oceanique.php" class="serre-link">
            <div class="serre">
                <h3>Serre Océanique</h3>
                <p>Végétation douce et résistante, inspirée des régions humides et venteuses.</p>
            </div>
        </a>
        <a href="polaire.php" class="serre-link">
            <div class="serre">
                <h3>Serre Polaire</h3>
                <p>Des espèces rares qui résistent au froid extrême, pour les amateurs de plantes uniques.</p>
            </div>
        </a>
        <a href="cannabis.php" class="serre-link">
            <div class="serre">
                <h3>Serre Cannabis</h3>
                <p>Production sous contrôle pour un usage strictement pharmaceutique, réservé aux professionnels de santé.</p>
            </div>
        </a>
    </div>
      
 
    <section id="destinations">
        <h2>Nos Destinations Végétales</h2>
        <p>
        Explorez les différentes régions du monde recréées dans nos serres !<br>
        De plus, après plusieurs années de parrainage, un parrain fidèle pourra profiter d'un voyage entièrement offert par notre entreprise, à la découverte du pays d’origine de la plante qu’il parraine.
        </p>
        
        <div class="countries">
            <div class="country-img">
                <img src="images/mada.jpeg" alt="Serre Tropicale">
                <p>Madagascar</p>
            </div>
            <div class="country-img">
                <img src="images/arizone.jpeg" alt="Serre Désertique">
                <p>Arizona</p>
            </div>
            <div class="country-img">
                <img src="images/islande.jpeg" alt="Serre Glaciaire">
                <p>Islande</p>
            </div>
            <div class="country-img">
                <img src="images/cote_azur.jpeg" alt="Serre Océanique">
                <p>Côte d'Azur</p>
            </div>
            <div class="country-img">
                <img src="images/turquie.jpeg" alt="Serre Tempéré">
                <p>Turquie</p>
            </div>
        </div>
          
    </section>
      
</main>
<?php  require('include/pied.php'); ?>
