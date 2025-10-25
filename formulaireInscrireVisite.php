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
  <?php
  $idV_recuperation_form = $_POST['idV'];
  ?>
  <form action="InscrireVisite.php" method="post">
    <fieldset>
      <label for="nom">Nom de famille :</label>
      <input type="text" name="nom" id="nom" required><br><br>

      <label for="prenom">Prénom :</label>
      <input type="text" name="prenom" id="prenom" required><br><br>


      <label for="utilisateur_mail">Mail du compte :</label>
      <input type="text" name="utilisateur_mail" id="utilisateur_mail" required><br><br>


      <input type="hidden" name="idV" id="idV" value="<?php echo $idV_recuperation_form;?>">


      <input type="submit" value="Envoyer le formulaire"> 
	    <input type="reset" value="Reset">

      <p>
			  <?php
			  if (!isset($_SESSION['message'])) {
				  $_SESSION['message'] = '';
				}
				echo $_SESSION['message']; ?>
			</p>
    </fieldset>
  </form>
</main>

<?php  require('include/pied.php'); ?>