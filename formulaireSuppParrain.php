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

  <div>
    <?php
    $var = "SupParrainer";
    $idPA_recuperation_form = $_POST['idPA'];
    $_SESSION['idPA'] = $idPA_recuperation_form;
    $idP_recuperation_form = $_POST['idP'];
    $_SESSION['idP'] = $idP_recuperation_form;
    
    AffichePlanteParrainerAcheter($connexion, $var);
    ?>
  </div>

  <form action="supprimerParrain.php" method="post">
		<fieldset>
      <legend>Êtes-vous sur de ne plus vouloir parrainer ?</legend>

      <div>
        <input type="radio" id="oui" name="choixparrain" value="oui" />
        <label for="oui">Oui</label>
      </div>

      <div>
        <input type="radio" id="non" name="choixparrain" value="non" checked />
        <label for="non">Non</label>
      </div>

      <input type="submit" value="Envoyer le formulaire"> 
			<input type="reset" value="Reset">

      <input type="hidden" name="idPA" id="idPA" value="<?php echo $idPA_recuperation_form;?>">
      <input type="hidden" name="mail" id="mail" value="<?php echo $_SESSION['mail'];?>">
      <input type="hidden" name="idP" id="idP" value="<?php echo $idP_recuperation_form;?>">

		</fieldset>
	</form>


</main>

<?php  require('include/pied.php'); ?>

