<?php require('include/entete.php'); ?>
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
  <form action="reponseInscriptionAA.php" method="post">
    <fieldset>
      <legend>📝 Inscription à un atelier d'apprentissage</legend>

      <label for="atelier">Choisissez un atelier :</label>
      <select name="atelier_id" id="atelier" required>
        <?php
        $requete = "SELECT idAA, dateAA, heureAA, typeAA FROM AtelierApprentissage 
        WHERE nbPersonneMaxAtelier > nbPersonnePresenteAtelier AND dateAA >CURDATE() ORDER BY dateAA, heureAA";
        $resultat = mysqli_query($connexion, $requete);

        if ($resultat && mysqli_num_rows($resultat) > 0) {
          while ($atelier = mysqli_fetch_array($resultat)) {
            
            echo "<option value='".$atelier['idAA']."'> Date: ".$atelier['dateAA']." à ".$atelier['heureAA']." - type: ".$atelier['typeAA']."</option>";
            
          }
        } 
        elseif(!$resultat){
          echo "<p>Erreur dans l'exécution de la requête pour afficher les ateliers d'apprentissage.<br>";
          echo "Message du serveur de base de données : " . mysqli_error($connexion) . "</p>";
        }
        else {
          echo "<p>Erreur dans l'exécution de la requête.<br>";
          echo "Message du serveur de base de données : ".mysqli_error($connexion);
    
        }
        ?>
      </select><br><br>

      <label for="nom">Nom :</label>
      <input type="text" name="nom" id="nom" required><br><br>

      <label for="prenom">Prénom :</label>
      <input type="text" name="prenom" id="prenom" required><br><br>

      <label for="mail">Mail :</label>
      <input type="email" name="mail" id="mail" value="<?php echo htmlspecialchars($mail); ?>" readonly><br><br>

      <input type="submit" value="S'inscrire">
      <input type="reset" value="Réinitialiser">

      <p>
      <?php
        if (!isset($_SESSION['message'])) {
          $_SESSION['message'] = '';
        }
        echo $_SESSION['message'];
      ?>
      </p>
    </fieldset>
  </form>
</main>

<?php require('include/pied.php'); ?>
