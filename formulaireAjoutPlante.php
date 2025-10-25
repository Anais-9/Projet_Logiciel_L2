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
<!-- Ce formulaire est appelé dans la fonction AfficheBoutonAjoutPlante-->

<!-- Fonction qui va affiché en-dessous de l'en-tête si c'est un employé ou un utilisateur qui est connecté 
 ainsi que son nom et prénom
-->
<?php
//f
AfficheNomSession($mail,$connexion)
?>
<main>
  <form action="ajouterPlante.php" method="post">
		<fieldset>
			<label for="nomP">Nom de la plante: </label>
			<input type="text" name="nomP" id="nomP" required><br><br>

			<label for="dureeVie">Durée de vie de la plante : </label>
			<input type="number" name="dureeVie" id="dureeVie" required><br><br>

      <label for="etatSante">État de santé de la plante: </label>
			<input type="text" name="etatSante" id="etatSante" required><br><br>
      
			<label for="prix">Prix: </label>
			<input type="number" step = "0.01" name="prix" id="prix"><br><br>

      <label for="voieExtinction">Voie d'extinction: </label>
			<input type="text" name="voieExtinction" id="voieExtinction" required><br><br>

      <label for="climat">Nom du climat: </label>
      <select name="climat" id="climat" required>
        <option value="Tropical">Tropical</option>
        <option value="Tempéré">Tempéré</option>
        <option value="Désertique">Désertique</option>
        <option value="Océanique">Océanique</option>
        <option value="Polaire">Polaire</option>
      </select><br><br>

      
      <label for="idTP">Identifiant du type de la plante: </label>
			<input type="number" name="idTP" id="idTP" required><br><br>
      <p>Le climat que vous avez choisis doit être le même que le climat du type de plante que vous allez choisir.</p>
      <?php
          afficheTypePlante($connexion);
      ?>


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
