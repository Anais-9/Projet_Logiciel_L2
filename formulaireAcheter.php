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
//Fichier php appellé dans la fonction AffichePlantesSerre
AfficheNomSession($mail,$connexion)
?>
<main>
  <div>
    <?php
        $var = "Acheter";
        //récupère les données du formulaires caché de la fonction AffichePlantesSerre
        $idPA_recuperation_form = $_POST['idPA'];
        $idP_recuperation_form = $_POST['idP'];
        $_SESSION['idP'] = $idP_recuperation_form;
        AffichePlanteParrainerAcheter($connexion, $var);
    ?>
  </div>
  <div>
    <p> Achat de plante</p><br>

  </div>
  <div>
    <p> Message:<br>
      Après l'achat de la plante il vous seras proposer un atelier afin de savoir comment prendre soins de votre plante. <br>
      Vous pourrez venir récupérer la plante 4 jours ouvrés après l'achat de celle-ci ou juste après votre participation à l'atelier soins.
    </p><br>
  </div>
  <form action="ajoutAchat.php" method="post">
    <fieldset>
      <label for="utilisateur_prenom">Prénom de l'utilisateur :</label>
      <input type="text" name="utilisateur_prenom" id="utilisateur_prenom" required><br><br>

      <label for="utilisateur_nom">Nom de l'utilisateur :</label>
      <input type="text" name="utilisateur_nom" id="utilisateur_nom" required><br><br>

      <label for="utilisateur_mail">Mail de l'utilisateur :</label>
      <input type="text" name="utilisateur_mail" id="utilisateur_mail" required><br><br>


      <input type="hidden" name="idP" id="idP" value="<?php echo $idP_recuperation_form;?>">
      <input type="hidden" name="idPA" id="idPA" value="<?php echo $idPA_recuperation_form;?>">



      <label for="CB">Carte Bancaire: </label>
      <input type="text" name="CB" id="CB" required><br><br>

      <label for="pwd">Code carte bancaire:</label>
			<input type="password" name="pwd" id="pwd" required><br>


      <input type="submit" value="Acheter"> 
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