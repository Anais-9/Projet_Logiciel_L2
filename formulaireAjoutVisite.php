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
  <form action="ajouterVisite.php" method="post">
    <fieldset>
      <label for="dateVisite">Date de la visite :</label>
      <input type="text" name="dateVisite" id="dateVisite" required><br>
      <a>Écrire la date sous la forme: Année-Mois-Jour (exemple: 2025-03-15)</a>
      <br><br>

      <label for="heureVisite">Heure de la visite :</label>
      <input type="text" name="heureVisite" id="heureVisite" required><br>
      <a>Écrire l'heure sous la forme: hh:min(exemple: 08:10)</a>
      <br>
      <br>

      <label for="employe_prenom">Prénom de l'employé effectuant la visite :</label>
      <input type="text" name="employe_prenom" id="employe_prenom" required><br><br>

      <label for="employe_nom">Nom de l'employé effectuant la visite :</label>
      <input type="text" name="employe_nom" id="employe_nom" required><br><br>


      <label for="employe_mail">Mail de l'employé effectuant la visite :</label>
      <input type="text" name="employe_mail" id="employe_mail" required><br><br>

      <label for="nbPersonneMax">Nombre maximal de personnes :</label>
      <input type="number" min =  "1" name="nbPersonneMax" id="nbPersonneMax" required><br><br>

      <label for="climat">Nom du climat: </label>
      <select name="climat" id="climat" required>
        <option value="Tropical">Tropical</option>
        <option value="Tempéré">Tempéré</option>
        <option value="Désertique">Désertique</option>
        <option value="Océanique">Océanique</option>
        <option value="Polaire">Polaire</option>
      </select><br><br>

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