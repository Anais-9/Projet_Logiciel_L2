<!DOCTYPE html>
<html lang="fr" dir="ltr">
<!-- Page de login. Entête spécifique-->

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nos Serres - Site Vert</title>
  <link href="css.css" rel="stylesheet">
</head>

<body>
	<div class="wrapper row1"> 
		<header>
			<h1>Preserver la biodiversité avec nous 🌸</h1>
			<h2>Les Serres du Museum</h1>
		</header>
	</div>


	<div class="wrapper row2">
		<div class="clear">
			<!-- bannière -->
			<section class="clear">
				<h3 id="h3log">Connectez-vous pour voir les plantes</h3>
					<?php 
					// on remet à zero la session quelle que soit la façon dont on est arrivé sur cette page
					if(!isset($_SESSION)){
    					session_start();
					}
					$_SESSION['pseudo']='';?>

					<form action="verifconnexion.php" method="post">
						<fieldset>
							<label for="mail">Mail : </label>
							<input type="text" name="mail" id="mail" required><br>
							<label for="pwd">Mot de passe : </label>
							<input type="password" name="pwd" id="pwd" required><br>

							<input type="submit" value="Connexion"> 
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
					
			</section>

		</div>
	</div>
	<!-- fin du contenu // row2 -->

	<?php  require('include/pied.php'); ?>


