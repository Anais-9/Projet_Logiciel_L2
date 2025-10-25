<?php  require('include/entete.php'); ?>
<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php

session_start();


if (empty($_SESSION['mail']))
{
  $_SESSION['message']="Vous n'êtes pas connectés.";
  
  header("Location:login.php");
}
else
{
  $mail = $_SESSION['mail'];
}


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
  <form action="reponseAjoutAA.php" method="post">
    <fieldset>
      <legend>🧠 Ajouter un atelier d'apprentissage</legend>

      <label for="employe_prenom">Prénom de l'employé effectuant l'atelier :</label>
      <input type="text" name="employe_prenom" id="employe_prenom" required><br><br>

      <label for="employe_nom">Nom de l'employé effectuant l'atelier :</label>
      <input type="text" name="employe_nom" id="employe_nom" required><br><br>


      <label for="employe_mail">Mail de l'employé effectuant l'atelier :</label>
      <input type="text" name="employe_mail" id="employe_mail" required><br><br>

      <label for="dateAA">Date de l'atelier :</label>
      <input type="text" name="dateAA" id="dateAA" required>
      <small>Format : AAAA-MM-JJ (ex: 2025-06-10)</small><br><br>

      <label for="heureAA">Heure de l'atelier :</label>
      <input type="text" name="heureAA" id="heureAA" required>
      <small>Format : HH:MM (ex: 14:30)</small><br><br>

      <label for="nbMax">Nombre maximal de personnes :</label>
      <input type="number" min = "1" name="nbMax" id="nbMax" required><br><br>

      <label for="typeAA">Type d'atelier :</label>
      <input type="text" name="typeAA" id="typeAA" required><br><br>

      <input type="submit" value="Créer l'atelier">
      <input type="reset" value="Réinitialiser">
      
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

<?php require('include/pied.php'); ?>




