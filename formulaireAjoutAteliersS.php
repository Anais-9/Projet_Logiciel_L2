<?php require('include/entete.php'); ?>
<?php  require('include/connect.php'); ?>
<?php  require('include/fonctions.php'); ?>

<?php  


session_start();

// Vérification de la session pour s'assurer que l'utilisateur est connecté
if (empty($_SESSION['mail'])) {
    $_SESSION['message'] = "Vous n'êtes pas connectés.";
    header("Location:login.php");
    exit();
} else {
    $mail = $_SESSION['mail'];
}

// Connexion à la base de données
$connexion = mysqli_connect("p:".SERVEUR, NOM, PASSE, BD);
if (!$connexion) {
    echo "<p>Problème : Connexion au serveur ".SERVEUR." ou à la base ".BD." impossible. <br> Erreur : ".mysqli_error($connexion)."</p>";
    exit();
}
?>
<!-- Fonction qui va affiché en-dessous de l'en-tête si c'est un employé ou un utilisateur qui est connecté 
 ainsi que son nom et prénom
-->
<?php
AfficheNomSession($mail,$connexion)
?>
<main>
    <form action="reponseAjoutAS.php" method="post">
        <fieldset>
            <legend>🍀 Ajouter un atelier de soins</legend>

            <label for="employe_prenom">Prénom de l'employé effectuant l'atelier :</label>
            <input type="text" name="employe_prenom" id="employe_prenom" required><br><br>

            <label for="employe_nom">Nom de l'employé effectuant l'atelier :</label>
            <input type="text" name="employe_nom" id="employe_nom" required><br><br>


            <label for="employe_mail">Mail de l'employé effectuant l'atelier :</label>
            <input type="text" name="employe_mail" id="employe_mail" required><br><br>

            <!-- Champ pour le type de soins -->
            <label for="typeAS">Type de soins :</label>
            <input type="text" name="typeAS" id="typeAS" required><br><br>

            <!-- Champ pour la date de l'atelier -->
            <label for="dateAS">Date de l'atelier :</label>
            <input type="text" name="dateAS" id="dateAS" required>
            <small>Format : AAAA-MM-JJ (ex: 2025-06-10)</small><br><br>

            <!-- Champ pour l'heure de l'atelier -->
            <label for="heureAS">Heure de l'atelier :</label>
            <input type="text" name="heureAS" id="heureAS" required>
            <small>Format : HH:MM (ex: 14:30)</small><br><br>

            

            

            <!-- Boutons pour soumettre ou réinitialiser le formulaire -->
            <input type="submit" value="Créer l'atelier de soins">
            <input type="reset" value="Réinitialiser">

            <!-- Affichage du message de la session, s'il y en a un -->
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
