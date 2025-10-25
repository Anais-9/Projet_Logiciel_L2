<?php  require('include/connectDomoticz.php'); ?>


<?php


//fonction appelé sur la page verifconnexion, qui vérifie si le mail et mdp rentré sont correctes
function verifieProfil($connexion, $mail, $pwd){ 
    //requête pour savoir si c'est un employé ou utilisateur qui tente de se connecter
    $queryUtil = "select * from Utilisateur where mailU ='".$mail."' and mdpU = '".$pwd."'";
    $queryEmp = "select * from Employe where mailE ='".$mail."' and mdpE = '".$pwd."'";

    $resultatUtil =  mysqli_query($connexion,$queryUtil);
    $resultatEmp =  mysqli_query($connexion,$queryEmp);

    //verification que les requête ont bien fonctionné
    if($resultatUtil and $resultatEmp){
        // Si l'utilisateur est bien logué, on initialise la session et on redirige vers Accueil.php 
        if (mysqli_num_rows($resultatUtil) == 1 and mysqli_num_rows($resultatEmp) == 0){ 
            session_start();
            $_SESSION['mail']=$mail;
            $_SESSION['message']='';
            header("Location:Accueil.php"); //redirection vers Accueil.php
            exit();//on sort de la fonction
        }

        // Si l'employé est bien logué, on initialise la session et on redirige vers Accueil.php 
        elseif (mysqli_num_rows($resultatEmp) == 1 and mysqli_num_rows($resultatUtil) == 0){ 
            session_start();
            $_SESSION['mail']=$mail;
            $_SESSION['message']='';
            header("Location:Accueil.php"); //redirection vers Accueil.php
            exit();//on sort de la fonction
        }

        //sinon on redirige de nouveau vers la page de login avec un message d'erreur
        else{
            session_start();
            $_SESSION['message']='Login ou mot de passe incorrect';
            header("Location:login.php");
        }
    }
    else{
        echo "<p>Erreur dans l'exécution de la requête pour l'employé ou utilisateur dans verifieProfil.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
              
}




//fonction qui est appelé sur toutes les pages connecté de l'utilisateur ou de l'employé afin de savoir si c'est un employe ou 
// un utilisateur qui est connecté et il y a aussi son nom est prénom d'afficher.
function AfficheNomSession($mail,$connexion){

    //requete pour savoir si c'est un employe qui est connecté et si c'est le cas pour recuperer son nom et prénom
    $query = "select * from Employe where mailE = '".$mail."' ";
    $resultat_employe = mysqli_query($connexion, $query);
    //on verifie que la requete fonctionne
    if($resultat_employe){
        //si le nombre de ligne renvoyé est égale à 1 alors c'est un employe qui est connecté
        if (mysqli_num_rows($resultat_employe) == 1){
            $identite = mysqli_fetch_array($resultat_employe);
            //affichage de Session employé et du nom et prénom
            echo "<div id=\"session\">";
            echo "<h3> Session Employé: </h3>";
            echo " <strong>Prénom:</strong> ".$identite["prenomE"]." <strong>Nom:</strong> ".$identite["nomE"]."";
            echo "</div>";
        }
        //si le nombre de ligne renvoyé est n'est pas égale à 1 alors c'est un utilisateur qui est connecté
        else{
            //requête pour récuperer le nom et prénom de l'utilisateur
            $query = "select * from Utilisateur where mailU = '".$mail."' ";
            $resultat_utilisateur = mysqli_query($connexion, $query);
            //vérification que la requête utilisateur a bien fonctionné
            if($resultat_utilisateur){
                //affichage de Session employé et du nom et prénom
                $identite = mysqli_fetch_array($resultat_utilisateur);
                echo "<div id=\"session\">";
                echo "<h3> Session Utilisateur </h3>";
                echo "<strong>Prénom:</strong> ".$identite["prenomU"]." <strong> Nom:</strong> ".$identite["nomU"]."";
                echo "</div>";
            }
            //si la requête utilisateur n'a pas fonctionné on renvoie un message d'erreur
            else{
                echo "<p>Erreur dans l'exécution de la requête AfficheNomSession pour l'utilisateur.<br>";
                echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }
        }
    }
    //si la requête pour l'employe ne fonctione pas on renvoie l'erreur
    else{
        echo "<p>Erreur dans l'exécution de la requête AfficheNomSession pour l'employé.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//fonction qui va récupérer les données que renvoie le fibaro door/window sensor 2 et mettre à jour la base de donnée en 
// conséquence. Cette fonction est appelé dans les 6 fichiers php serres (cannabis, desertique, oceanique, polaire, tempere 
// et tropical )

function RecupDonneePorte($connexion, $idS){
    //on met dans l'url qui sera solliciter l'idX de la porte qu'on retrouve sur le site de domoticz et qui est définit 
    // comme la constante PORTE dans idXDomoticz.php (dans include)
    $porte_donnee=curl_init("http://192.168.4.1:8080/json.htm?type=devices&rid=".PORTE.""); 
    
    //on récupère la réponse du serveur dans une variable
    curl_setopt($porte_donnee, CURLOPT_RETURNTRANSFER, 1);
    //on se connecte à domoticz avec le nom d'utilisateur et le mdp qui sont définis comme constantes dans connectDomoticz.php
    // (dans include)
    curl_setopt($porte_donnee, CURLOPT_USERPWD, NOM_DOMOTICZ.':'.PASSE_DOMOTICZ);
    
    //lance la transaction avec le serveur
    $output=curl_exec($porte_donnee);
    $reponse_porte=json_decode($output);

    //si tous c'est bien passé et qu'on a pus décoder le fichier json
    if($reponse_porte){
        //on va récupérer l'identifiant du capteur de la porte de lié à l'identifiant de la serre
        // (exemple si on est sur la serre Tropical qui a pour idS 1 alors c'est l'idCP
        // du CapteurPorte qui va avoir l'idS 1 qui va être récupéré)
        $query = "select CP.idCP as idCP_recup from CapteurPorte CP join Serre S on S.idCP = CP.idCP
                     where idS = '".$idS."' ";
        $resultat_porte = mysqli_query($connexion, $query);

        //on vérifie que la requête n'a pas eu de problème
        if($resultat_porte){
            //pour après pouvoir récupérer l'idCP qui est l'identifiant de la porte
            $idCP = mysqli_fetch_array($resultat_porte);

            //$porte va stocker la valeur de Data qui est dans le fichier json qui à était décodé dans $reponse_porte
            $porte = $reponse_porte->result[0]->Data;

            //requête pour faire la mise à jour des données dans la table CapteurPorte, on va mettre l'heure et la date
            //  à laquelle la porte de la serre mis en paramètre à été ouverte et on va mettre On ou Off ouvertFerme
            $query = "update CapteurPorte set ouvertFerme = '".$porte."', dateCP = CURDATE(), heureCP = NOW() 
                     where idCP = ".$idCP['idCP_recup']."";
            $MAJ = mysqli_query($connexion,$query);
            //verification que la requête mise à jour marche
            if(!$MAJ){
                echo "<p>Erreur lors de la MAJ des données dans la Porte: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
        }
        //si la requête à eu un problème
        else{
            echo "<p>Erreur lors de la récupération de idCP: </p><br>";
            echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
        }
    }
    //si on est pas rentré
    else{
        echo "Problème \$reponse_porte <br>";
        echo "Il faut lancer la domoticz pour ne plus afficher cette erreur <br>";
    }
    curl_close($porte_donnee);
     
}


//fonction qui va récupérer les données que renvoie le Aeotec MultiSensor 6 et mettre à jour la base de donnée en 
// conséquence. Cette fonction est appelé dans les 6 fichiers php serres (cannabis, desertique, oceanique, polaire, tempere 
// et tropical )
function RecupDonneeMultiSensor($connexion, $idS){
    //TEMP_HUM_1 est définit comme la constante PORTE dans idXDomoticz.php (dans include)
    //on va d'abord chercher les données pour la température et l'humidité
    $temperature_humidite=curl_init("http://192.168.4.1:8080/json.htm?type=devices&rid=".TEMP_HUM.""); 
   
    
    curl_setopt($temperature_humidite, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($temperature_humidite, CURLOPT_USERPWD, NOM_DOMOTICZ.':'.PASSE_DOMOTICZ);

    $output=curl_exec($temperature_humidite);

    $reponse_temperature_humidite=json_decode($output);

    //si tous c'est bien passé et qu'on a pus décoder le fichier json
    if($reponse_temperature_humidite){
        //LUMINOSITE est définit comme la constante PORTE dans idXDomoticz.php (dans include)
        //on va ensuite chercher les données pour la luminosité
        $luminosite=curl_init("http://192.168.4.1:8080/json.htm?type=devices&rid=".LUMINOSITE.""); 
       
        curl_setopt($luminosite, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($luminosite, CURLOPT_USERPWD, NOM_DOMOTICZ.':'.PASSE_DOMOTICZ);
        $output=curl_exec($luminosite);
        $reponse_luminosite=json_decode($output);

        //si tous c'est bien passé et qu'on a pus décoder le fichier json
        if($reponse_luminosite){
            //on va récupérer l'identifiant du capteur de la porte de lié à l'identifiant de la serre 
            // (exemple si on est sur la serre Tropical qui a pour idS 1 alors c'est l'idM
            // du MultiSensor qui va avoir l'idS 1 qui va être récupéré)
            $query = "select M.idM as idM_recup from MultiSensor M 
                    join InclusDans ID on ID.idM = M.idM
                    join Serre S on S.idS = ID.idS
                    where S.idS = '".$idS."' ";
            $resultat_idM = mysqli_query($connexion,$query);

            //si la requête a fonctionné
            if($resultat_idM){
                //on récupère l'idM dans lequelle on va faire la mise à jour des données
                $m = mysqli_fetch_array($resultat_idM);
                $idM = $m["idM_recup"];

                // on récupère les données pour l'humidité la température et la luminosité
                $humidite = $reponse_temperature_humidite->result[0]->Humidity;
                $temperature = $reponse_temperature_humidite->result[0]->Temp;
                $lum = $reponse_luminosite->result[0]->Data;

                //requête pour la mise à jour des données température, luminosité et humidité, de l'heure et 
                // de la date du multisensor
                $query = "update MultiSensor set dateM = CURDATE(), heureM = NOW(), tauxHumidite = ".$humidite.", 
                tauxLuminosite ='".$lum."', temperature = ".$temperature." where idM = ".$idM."";
                $ajout = mysqli_query($connexion,$query);
                //si la requête & eu un problème
                if(!$ajout){
                    echo "<p>Erreur lors de l'ajout des données dans le MultiSensor: </p><br>";
                    echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                }
                //ferme la transaction avec le serveur
                curl_close($luminosite);
                curl_close($temperature_humidite);
                
            }
            //erreur si la requête pour récupérer le idM n'a pas fonctionné
            else{
                echo "<p>Erreur lors de la requête idM: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
        }
        //si domoticz n'est pas lancé et que le MultiSensor n'est pas branché, il ne pourras pas avoir de récupération de donné 
        // et donc le curl_init ne pourras pas fonctionner
        else{
            echo "Pb \$reponse_luminosite";
            echo "Il faut lancer la domoticz et brancher le MultiSensor pour ne plus afficher cette erreur";
        }
    }
    //si domoticz n'est pas lancé et que le MultiSensor n'est pas branché, il ne pourras pas avoir de récupération de donné 
     // et donc le curl_init ne pourras pas fonctionner
    else{
        echo "Pb \$reponse_temperature_humidite <br>";
        echo "Il faut lancer la domoticz et brancher le MultiSensor pour ne plus afficher cette erreur";
    }

    
}

//fonction qui va récupérer les données que renvoie le Fibaro Wall plug et mettre à jour la base de donnée en 
// conséquence. Cette fonction est appelé dans les 6 fichiers php serres (cannabis, desertique, oceanique, polaire, tempere 
// et tropical )
function RecupDonnePrise($connexion, $mail, $idS){
    //PRISE_1 et _2 sont définit comme la constante PORTE dans idXDomoticz.php (dans include)
    //Les 3 premières serres (Tropical, Tempéré et Désertique) vont récupérer les données de la prise 1
    if ($idS<4){
        $prise=curl_init("http://192.168.4.1:8080/json.htm?type=devices&rid=".PRISE_1.""); 
    }
    //Les 3 dernières serres (Océanique, Polaire et Cannabis) vont récupérer les données de la prise 2 
    else{
        $prise=curl_init("http://192.168.4.1:8080/json.htm?type=devices&rid=".PRISE_2.""); 
    }
    
    
    curl_setopt($prise, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($prise, CURLOPT_USERPWD, NOM_DOMOTICZ.':'.PASSE_DOMOTICZ);

    $output=curl_exec($prise);

    $reponse_prise=json_decode($output);

    //si tous c'est bien passé et qu'on a pus décoder le fichier json
    if($reponse_prise){
        // on récupère les données pour la prise
        $donne_prise = $reponse_prise->result[0]->Data;

        //requête pour récupérer l'idPR de la prise pour laquelle on à la page de serre affiché
        //(exemple si on est sur la serre Tropical qui a pour idS 1 alors c'est l'idPR
        // de la prise qui va avoir l'idS 1 qui va être récupéré)
        $query = "select PR.idPR as idPR_recup from Prise PR  
                    join FaitPartieDe FPD on FPD.idPR = PR.idPR
                    join Serre S on S.idS = FPD.idS
                    where S.idS = '".$idS."' ";
        $resultat_idPR = mysqli_query($connexion,$query);

        //vérification que la requête a fonctionné
        if($resultat_idPR){
            //pour récupérer l'idPR
            $m =mysqli_fetch_array($resultat_idPR);

            //requête pour mettre à jour les données de datePR, heurePR et de la valeur (On/Off) de la prise de la table Prise
            $query = "update Prise set datePR = CURDATE(), heurePR = NOW(), valeurPR = '".$donne_prise."'
                 where idPR = ".$m['idPR_recup']."";
            $ajout = mysqli_query($connexion,$query);

            //vérification que l'ajout à bien fonctionné
            if(!$ajout){
                echo "<p>Erreur lors de l'ajout des données dans la Prise: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
        }
        else{
            echo "<p>Erreur dans l'exécution de la requête idPR dans RecupDonnePrise.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }
        

    }
    else{
        echo "Pb \$reponse_Prise <br>";
        echo "Il faut lancer la domoticz et brancher le MultiSensor pour ne plus afficher cette erreur";
    }


    curl_close($prise);
}



//fonction qui va afficher les données des tables CapteurPorte, MultiSensor, Prise et CapteurBouton.
// Cette fonction est appelé dans les 6 fichiers php serres (cannabis, desertique, oceanique, polaire, tempere 
// et tropical )
function AfficheDonneeSerre($connexion, $mail, $idS){

    //message pour indiquer l'importance de lancer domoticz et d'avoir la domotique qui le nécessite branché
    echo "<p class=\"messageRouge\">Attention:<br> ";
    echo "Pensez à brancher toute la domotique et à lancer domoticz afin que les données suivantes soient le 
    plus juste possible</p><br>";

    //va afficher si la porte est ouverte ou fermé, et si les lumières (donc prises) sont allumés, ces informations 
    // ne sont visible que sur la session employe
    $query = "select * from Employe where mailE='".$mail."'";
    $resultat_employe = mysqli_query($connexion, $query);
    //vérification que la requête a fonctionné
    if($resultat_employe){
        //si on est bien connecté sur la session employé
        if( mysqli_num_rows($resultat_employe)>0){
            //requête pour récupérer les informations de la table Prise de la serre sur laquelle on est sur le site
            //(exemple si on est sur la serre Tropical qui a pour idS 1 alors c'est les informations
            // de la prise qui va avoir l'idS 1 qui vont être affichés)
            $query = "select PR.* from Prise PR join FaitPartieDe FPD on FPD.idPR = PR.idPR
                    join Serre S on S.idS = FPD.idS where S.idS = ".$idS."";
            $resultat_pr = mysqli_query($connexion, $query);

            //vérification que la requête fonctionne
            if($resultat_pr){
                //pour récupérer la valeur de la prise
                $pr = mysqli_fetch_array($resultat_pr);

                //Affichage du statut de la lumière (donc prise) 
                if($pr['valeurPR'] == "On"){
                    echo "<p> Lumière allumée<br>";
                }
                else{
                    echo "<p> Lumière éteinte<br>";
                }
                //affichage de la date et l'heure à laquelle la lumière a été éteinte ou allumée
                echo "Date: ".$pr['datePR']." <br> Heure: ".$pr['heurePR']."</p>";
                
            }
            else{
                echo "<p>Erreur dans l'exécution de la requête Prise dans AfficheDonneSerre.<br>";
                echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }

            //requête pour récupérer les informations de la table CapteurPorte de la serre sur laquelle on est sur le site
            //(exemple si on est sur la serre Tropical qui a pour idS 1 alors c'est les informations
            // du CapteurPorte qui va avoir l'idS 1 qui vont être affichés)
            $query = "select CP.* from CapteurPorte CP join Serre S on S.idCP = CP.idCP where S.idS = ".$idS."";
            $resultat_cp = mysqli_query($connexion, $query);

            //vérifcation que la requête a fonctionné
            if($resultat_cp){
                //pour récupérer les valeur de la porte
                $cp = mysqli_fetch_array($resultat_cp);

                //Affichage du statut du CapteurPorte
                if($cp['ouvertFerme'] == "On"){
                    echo "<p> Porte Ouverte<br>"; 
                }
                else{
                    echo "<p> Porte Fermée<br>";
                }
                //affichage de la date et l'heure à laquelle le CapteurPorte a été déclenché
                echo "Date: ".$cp['dateCP']." <br> Heure: ".$cp['heureCP']."</p><br>";
            }
            else{
                echo "<p>Erreur dans l'exécution de la requête CapteurPorte dans AfficheDonneSerre.<br>";
                echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }
        }

    }
    else{
        echo "<p>Erreur dans l'exécution de la requête Employé pour AfficheDonneSerre.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }

    //va récupérer les données présentes dans le multisensor
    //(exemple si on est sur la serre Tropical qui a pour idS 1 alors c'est les informations
    // du MultiSensor qui va avoir l'idS 1 qui vont être affichés)
    $query = "select M.*  from MultiSensor M 
                    join InclusDans ID on ID.idM = M.idM
                    join Serre S on S.idS = ID.idS
                    where S.idS = '".$idS."' ";
    $resultat_MS = mysqli_query($connexion, $query);

    //et la dernière fois que les plantes dans la serre ont était arrosé
    //(exemple si on est sur la serre CapteurBouton qui a pour idS 1 alors c'est les informations
    // de la prise qui va avoir l'idS 1 qui vont être affichés)
    $query = "select * from CapteurBouton";
    $resultat_CB = mysqli_query($connexion, $query);

    //vérification que les deux requêtes ont fonctionnés
    if($resultat_MS and $resultat_CB){
        //Pour récupérer les données du CapteurBouton
        $CB = mysqli_fetch_array($resultat_CB);

        //Affichage de la dernière fois que le bouton à été appuyé
        echo "<p> Dernier arrosage des plantes de la serre: <br>";
        echo "Date: ".$CB['dateCB']."  Heure: ".$CB['heureCB']." <br></p>";

        //Pour récupérer les données du MultiSensor
        $MS = mysqli_fetch_array($resultat_MS);

        //Affichage des données du MultiSensor et de la dernière fois qu'elles ont été récupéré
        echo "<p> Temperature: ".$MS['temperature']." °C <br>";
        echo "Humidité: ".$MS['tauxHumidite']." % <br>";
        echo "Luminosité: ".$MS['tauxLuminosite']."<br>";
        echo "Date de la dernière mesure: ".$MS['dateM']." <br> Heure de la dernière mesure: ".$MS['heureM']."</p><br>";
    }
    else{
        echo "<p>Erreur dans l'exécution de la requête MultiSensor ou CapteurBouton de AfficheDonneSerre.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }

}


//fonction qui va afficher un bouton On/Off pour activer ou désactiver les prises.
//Bouton visible seulement sur la session Employé
// Cette fonction est appelé dans les 6 fichiers php serres (cannabis, desertique, oceanique, polaire, tempere 
// et tropical )
function AfficheBoutonOnOffPrise($connexion, $mail, $idS){

    //requête pour vérifier que ce soit bien un employé qui soit connecté
    $query = "select * from Employe where mailE = '".$mail."'"; 
    $resultat_employe = mysqli_query($connexion, $query);
    //vérification de la requête
    if($resultat_employe){
        //Si c'est bien un employé qui est connecté alors on affiche le bouton
        if(mysqli_num_rows($resultat_employe) == 1){

            //requête pour récupérer l'idPR de la prise sur laquelle on à le site affiche dessus
            //(exemple si on est sur la serre Tropical qui a pour idS 1 alors c'est l'idPR
            // de la prise qui va avoir l'idS 1 qui va être récupéré)
            $query = "select PR.* from Prise PR join FaitPartieDe FPD on FPD.idPR = PR.idPR
                    join Serre S on S.idS = FPD.idS where S.idS = ".$idS."";
            $resultat_pr = mysqli_query($connexion, $query);

            //vérification que la requête a fonctionné
            if($resultat_pr){
                //pour récupérer l'idPR
                $idPR = mysqli_fetch_array($resultat_pr);

                //récupération du statut de la prise (si c'est on ou off)
                $query = "select valeurPR from Prise where idPR = ".$idPR['idPR']." ";
                $resultat_valeur = mysqli_query($connexion, $query);

                //PRISE_1 et _2 sont définit comme la constante PORTE dans idXDomoticz.php (dans include)
                //les trois premières serres (Tropical, Tempéré et Désertique) sont liées à l'idx de la prise 1
                if($idS<4){
                    $idx_prise = PRISE_1;
                }
                //les trois dernières serres (Océanique, Polaire et Cannabis) sont liées à l'idx de la prise 2
                else{
                    $idx_prise = PRISE_2;
                }
                
                //si la requête du statut de la prise à fonctionner
                if($resultat_valeur){
                    //Affichage d'un message indiquant qu'il est nécessaire de brancher les prises avant d'appuyer sur le bouton
                    //pour éteindre ou allumer les lumières au risque de créer un décalage entre la base de donnée et le 
                    // véritable état de la prise
                    echo "<p class=\"messageRouge\">Attention:<br> ";
                    echo "Veuillez brancher les prises avant d'appuyer sur le bouton pour éteindre ou allumer les lumières sous risques de 
                    provoquer des erreurs entre la base de donnée et l'état actuelle de la prise</p><br>";
                    
                    //pour récupérer la valeur de la prise (on ou off)
                    $valeur = mysqli_fetch_array($resultat_valeur);
                
                    //formulaire avec des inputs caché pour pouvoir récupérer l'idS (identifiant serre), l'idX et l'idPR
                    //  (identifiant prise), lorsque l'on appuie sur un des 2 boutons submit ca appelle le fichier OnOff.php 
                    // qui va appeler la fonction OnOff qui va activer ou désactiver les prises
                    echo "<form action = OnOff.php method = \"POST\">";
                    echo "<input type=\"hidden\" name=\"idS\" id=\"idS\" value=\"".$idS."\">";
                    echo "<input type=\"hidden\" name=\"idPR\" id=\"idPR\" value=\"".$idPR['idPR']."\">";
                    echo "<input type=\"hidden\" name=\"idx\" id=\"idx\" value=\"".$idx_prise."\">";
                    
                    //si la prise est allumé alors on veut l'éteindre
                    if ($valeur['valeurPR'] == "On"){
                        echo "<input type=\"submit\" value=\"Éteindre les lumières\"> ";
                        echo "</form>";
                    }
                    //si la prise est éteinte alors on veut l'alluméé
                    else{
                        echo "<input type=\"submit\" value=\"Allumer les lumières\"> ";
                    }
                    echo "</form> ";
                }
                else{
                    echo "<p>Erreur dans l'exécution de la requête valeurPrise AfficheBoutonOnOffPrise.<br>";
                    echo "Message du serveur de base de données : ".mysqli_error($connexion);
                }
            }
            else{
                    echo "<p>Erreur dans l'exécution de la requête idPr AfficheBoutonOnOffPrise.<br>";
                    echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }
        }
    }
    else{
        echo "<p>Erreur dans l'exécution de la requête Employé AfficheBoutonOnOffPrise.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//fonction appelé dans le fichier OnOff.php, cette fonction va mettre la valeur (Data) de la prise à On ou Off selon son état 
// de base
function OnOff($connexion,$idS,$idPR, $idx){
    //requête pour savoir le nom du climat (nomC) pour qu'une fois que le statut de la prise a changé on sache vers quel 
    // fichier php il faut renvoyer (cannabis.php, desertique.php, oceanique.php, polaire.php, tempere.php tropicale.php)
    $query = "Select nomC from Climats where idC in (select idC from Serre where idS = ".$idS.") ";
    $resultat_nomC = mysqli_query($connexion,$query);

    //vérifcation que la requête fonctionne
    if($resultat_nomC){

        //pour récupérer la valeur de la prise (on ou off) et donc savoir si il faut faire un on ou off sur la prise
        $query = "select valeurPR from Prise where idPR = ".$idPR." ";
        $resultat_valeur = mysqli_query($connexion, $query);
        
        //si la requête a fonctionné
        if($resultat_valeur){
            //pour savoir si la prise est On ou Off
            $valeur = mysqli_fetch_array($resultat_valeur);
            //Pour savoir le nom du climat est donc savoir vers où renvoyer une fois la prise allumé ou éteinte
            $nomC = mysqli_fetch_array($resultat_nomC);
    
            //si la prise est allumé alors on l'éteint, l'idx a été mis dans le formulaire caché de la fonction 
            // AfficheBoutonOnOff et récupérer avec POST dans le fichier php OnOff, qui l'a ensuite mis en paramètre 
            // de la fonction
            if ($valeur['valeurPR'] == "On"){
                $prise=curl_init("http://192.168.4.1:8080/json.htm?type=command&param=switchlight&idx=".$idx."&switchcmd=Off");
            }
            else{
                $prise=curl_init("http://192.168.4.1:8080/json.htm?type=command&param=switchlight&idx=".$idx."&switchcmd=On");
            }
            curl_setopt($prise, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($prise, CURLOPT_USERPWD, NOM_DOMOTICZ.':'.PASSE_DOMOTICZ);
            $output=curl_exec($prise);
            $reponse=json_decode($output);

            //si le decodage du fichier json a fonctionné
            //on ne met pas à jour la table prise dans cette fonction car ici on va recharger une page de serre et dans 
            // les pages php des serres on rappelle les fonctions recupDonne... (prise, multisensor, bouton) et ce sont 
            // dans ces fonctions là qu'on fait la mise à jour des données de la table
            if ($reponse->status == "OK") {
                //si le nom du climat est tropical on renvoit vers tropicale.php
                if($nomC['nomC'] == 'Tropical'){
                    header("Location:tropicale.php");
                    exit();
                }
                elseif($nomC['nomC'] == 'Tempéré'){
                    header("Location:tempere.php");
                    exit();
                }
                elseif($nomC['nomC'] == 'Désertique'){
                    header("Location:desertique.php");
                    exit();
                }
                elseif($nomC['nomC'] == 'Océanique'){
                    header("Location:oceanique.php");
                    exit();
                }
                elseif($nomC['nomC'] == 'Polaire'){
                    header("Location:polaire.php");
                    exit();
                }
                elseif($nomC['nomC'] == 'Spéciale'){
                    header("Location:cannabis.php");
                    exit();
                }
            }
            curl_close($prise);
        }
        else
        {
            echo "<p>Erreur dans l'exécution de la requête ONOFF valeur PR.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }
    }
    else
    {
      echo "<p>Erreur dans l'exécution de la requête OnOff nomC.<br>";
      echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }

}



//fonction qui affiche les plantes présentes dans les serres
// fonction appelé dans les fichier des serres (hors cannabis) donc dans les fichiers desertique.php 
// oceanique.php polaire.php tempere.php et tropicale.php
function AffichePlantesSerre($connexion,$var,$mail){

    //on récupère les informations des plantes concerné par le climat sur lequelle la page du site est affiché 
    // (par exemple si c'est la serre tropicale ce sont les plantes du climats tropical qui vont s'afficher)
    $query_plante = "select P.* from Plante P join Serre S on S.idS = P.idS
                                        join Climats C on C.idC = S.idC

                    where C.nomC ='".$var."'";
    
    $resultat_plante = mysqli_query($connexion, $query_plante);

    //requête pour savoir si c'est un utlisateur qui est connecté car l'affichage des boutons Parrainer et Acheter 
    // ne vont apparaître que sur les sessions utilisateurs
    $query_utilisateur="select * from Utilisateur where mailU='".$mail."'";
    $resultat_utilisateur = mysqli_query($connexion, $query_utilisateur);

    //vérification que les deux requêtes fonctionnent
    if($resultat_plante){
        if($resultat_utilisateur){
            //on va aller sur toutes les lignes des plantes récupérer grâce à la requête
            while ($m = mysqli_fetch_array($resultat_plante)){
                //si les plantes n'ont pas été acheté alors on peut les afficher
                if($m["acheterP"] == null ){
                    //affichage des informations concernant la plante
                    echo "<div class=\"affichePlante\">";
                    echo "<p> Nom: ".$m["nomP"]."<br>";

                    //si elle a un surnom
                    if ($m["surnom"]!=null){
                        echo "Surnom: ".$m["surnom"]."<br>";
                    }
                    //si elle a une photo
                    if ($m["photo"]!=null){
                        echo "<figure><img src =\"".$m["photo"]."\" alt=\"image cactus tropical\"> </figure>";
                    }

                    echo "Durée de vie: ".$m["dureeVie"]." ans<br>";
                    echo "État de santé: ".$m["etatSante"]." <br>";
                    echo "En voie d'extinction: ".$m["voieExtinction"]." <br>";
                    echo "Prix: ".$m["prixPL"]."€</p><br>";

                    //si une plante n'est pas en voie d'extinction et n'est pas déjà parrainer 
                    // alors elle peut être acheté, le bouton acheté n'apparait que sur la session de l'utilisateur
                    if($m["voieExtinction"] == "Non" and $m["idPA"] == null and mysqli_num_rows($resultat_utilisateur) == 1){
                        //formulaire caché qui va permettre de faire passer quelques informations nécessaire à l'ajout de la 
                        // ligne achat si l'utilisateur veut acheter la plante, le formulaire renvoie vers le fichier formulaireAcheter.php
                        echo "<form action=\"formulaireAcheter.php\" method = \"POST\">";
                        echo "<input type = \"hidden\" name=\"idP\" value=\"".$m["idP"]."\" >";
                        echo "<input type = \"hidden\" name=\"idPA\" value=\"".$m["idPA"]."\" >";
                        echo "<input type=\"submit\" value=\"Acheter\" class =\"boutonAcheter\"> ";
                        echo "</form>";
                         
                    }
                    //si la plante n'est pas déjà parrainer elle peut l'être, 
                    // le bouton parrainer n'apparait que sur la session de l'utilisateur
                    if($m["idPA"] == null and mysqli_num_rows($resultat_utilisateur) == 1){
                        //formulaire caché qui va permettre de faire passer quelques informations nécessaire à l'ajout de la 
                        // ligne parrain si l'utilisateur veut parrainer la plante, le formulaire renvoie vers le fichier 
                        // formulaireAjoutParrain.php
                        echo "<form action=\"formulaireAjoutParrain.php\" method = \"POST\">";
                        echo "<input type = \"hidden\" name=\"idP\" value=\"".$m["idP"]."\" >";
                        echo "<input type=\"submit\" value=\"Parrainer\" class =\"boutonParrain\"> ";
                        echo "</form>";
                    }
                    // si la plante est déjà parrainée alors on affiche un petit message
                    if($m["idPA"]!=null){
                        echo "<p>Plante parrainée</p>";
                    }
                    echo "</div>";
                }
            }
        }
        else
        {
            echo "<p>Erreur dans l'exécution de la requête utilisateur dans AffichePlantesSerre.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }
    }
    else
    {
      echo "<p>Erreur dans l'exécution de la requête plante dans AffichePlantesSerre.<br>";
      echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}


//fonction qui est appelé dans les formulaires formulaireAcheter.php formulaireAjoutParrain.php et formulaireSuppParrain.php
// Cette fonction va afficher les informations de la plante qui s'apprête à être parrainer, acheter ou alors a ne plus avoir 
// de parrain
function AffichePlanteParrainerAcheter($connexion, $var){
    //on récupère l'idP
    $idP = $_SESSION['idP'];

    //récupération des informations concernant les plantes
    $query = "select * from Plante where idP = ".$idP.";";
    $resultat = mysqli_query($connexion, $query);
    //vérification que la requête fonctionne
    if($resultat){
        if(mysqli_num_rows($resultat) == 1){
            $m = mysqli_fetch_array($resultat);
            //affichage des informations de la plante
            echo "<p> Nom: ".$m["nomP"]."<br>";
            if ($m["photo"]!=null){
                echo "<figure><img src =\"".$m["photo"]."\" alt=\"image cactus tropical\"> </figure>";
            }
            //si elle ne vas plus être parrainer et qu'elle avait un surnom
            if($var == "SupParrainer" && $m["surnom"]!=null){
                echo "Surnom: ".$m["surnom"]."<br>";
            }
            echo "Durée de vie: ".$m["dureeVie"]." ans<br>";
            echo "État de santé: ".$m["etatSante"]." <br>";
            echo "En voie d'extinction: ".$m["voieExtinction"]." <br> <br>";

            //si elle va être parrainer on affiche le prix de parrainage à payer tous les mois
            if($var == "Parrainer"){
                echo "Prix de la plante: ".$m["prixPL"]."€<br>";

                $prix_parrainage_mensuel = $m["prixPL"] * 0.5;
                $_SESSION['PrixParrainage']=$prix_parrainage_mensuel;
                echo "Prix de parrainage: ".$prix_parrainage_mensuel."€ </p><br><br>";
            }
            //si elle est acheter on affiche juste le prix de la plante
            elseif($var == "Acheter"){
                echo "Prix de la plante: ".$m["prixPL"]."€ </p><br>";
            }
        }
    }
    else
    {
      echo "<p>Erreur dans l'exécution de la requête AffichePlanteParrainerAcheter.<br>";
      echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
    $_SESSION['idP'] = $idP;
    
}

//fonction qui est appelé dans le fichier AjoutParrain.php( qui est appelé depuis le formulaire formulaireAjoutParrain.php)
//Cette fonction va récuperer les données du formulaire pour ajouter un nouveau parrain
function ajoutParrain($connexion, $prenomU, $nomU, $mailU, $surnom,$idP,$prix_parrainage_mensuel){
    //onn récupère l'idU de l'utilisater qui veut parrainer la plante
    $query = "select idU from Utilisateur where lower(nomU) = lower('".$nomU."') and lower(prenomU) = lower('".$prenomU."') and mailU = '".$mailU."' ";
    $resultat_utilisateur = mysqli_query($connexion,$query);

    //vérification de la requête
    if($resultat_utilisateur){
        //si cette utilisateur existe bien dans la base de donnée
        if (mysqli_num_rows($resultat_utilisateur)==1){
            //pour récupérer l'idU
            $u = mysqli_fetch_array($resultat_utilisateur);

            //pour qu'après lors de l'ajout de la ligne Parrain on puisse faire +1 pour l'idPA
            $query = "select MAX(idPA) as max_idPA from Parrain";
            $resultat_idPA = mysqli_query($connexion,$query);
            //vérification de la requête
            if($resultat_idPA){
                //pour récupérer max_idPA
                $m = mysqli_fetch_array($resultat_idPA);
                
                $idPA_recuperation = $m["max_idPA"];
                $idPA = $idPA_recuperation + 1;

                //requête pour insérer la nouvelle ligne du parrain avec les informations nécessaires
                $query = "insert into Parrain(idPA, prixPA, dateP, payerMois, idU) 
                values(".$idPA.", ".$prix_parrainage_mensuel.", CURDATE(), 'Oui', ".$u["idU"]." )";
                $ajout = mysqli_query($connexion,$query);

                //vérification que l'ajout a bien fonctionné
                if($ajout){
                    //mise à jour de la ligne de la plante qui vient d'être parrainer pour lui rajouter l'idPA du parrain 
                    //qui vient d'être ajouter
                    $query = "update Plante set idPA = ".$idPA." WHERE idP = ".$idP."";
                    $MAJ_1 = mysqli_query($connexion,$query);

                    //vérification de la requête
                    if($MAJ_1){
                        //si la parrain à mis un surnom alors on met à jour la ligne de la plante qui vient d'être parrainé 
                        // pour lui ajouter le surnom
                        if($surnom!=null){
                            $query = "update Plante set surnom = '".$surnom."' WHERE idP = ".$idP."";
                            $MAJ_2 = mysqli_query($connexion,$query);
                            //vérification de la requête, si elle a marché on renvoie sur la page serres.php
                            if($MAJ_2){
                                header("Location:serres.php");
                                exit();
                            }
                            else{
                                echo "<p>Erreur lors de la MAJ 2 de plante pour idPA dans la base de donnée: </p><br>";
                                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                            }
                        }
                        else{
                            header("Location:serres.php");
                            exit();
                        }
                    }
                    else{
                        echo "<p>Erreur lors de la MAJ 1 de plante pour idPA dans AjoutParrain: </p><br>";
                        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                    }
                }
                else{
                    echo "<p>Erreur lors de l'ajout de parrain dans AjoutParrain: </p><br>";
                    echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                }
            }   
            else{
                echo "<p>Erreur lors de la requête max idPA dans AjoutParrain: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
        }
        else{
            $_SESSION['message']="Nom, prenom ou mail de l'utilisateur pas correct ou pas lié à la personne connecté sur la session";
        }
    }
    else{
        echo "<p>Erreur lors de la requête vérification utilisateur dans AjoutParrain: </p><br>";
        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
    }


}

//fonction appelé dans le fichier ajoutAchat(fichier appelé depuis le formulaire formulaireAcheter.php) 
//fonction qui va récuperer les données du formulaire pour ajouter un nouveau achat
function ajoutAchat($connexion, $prenomU, $nomU, $mailU, $idP, $idPA){
    //requête pour récupérer l'identifiant de l'utilisateur qui souhaite acheter la plante
    $query = "select idU from Utilisateur where lower(nomU) = lower('".$nomU."') and lower(prenomU) = lower('".$prenomU."') and mailU = '".$mailU."' ";
    $resultat_utilisateur = mysqli_query($connexion,$query);

    //vérification de la requête
    if($resultat_utilisateur){
        //si l'utilisateur existe dans la base de donnée
        if (mysqli_num_rows($resultat_utilisateur)==1){
            //pour après récupérer l'idU
            $u = mysqli_fetch_array($resultat_utilisateur);

            //pour qu'après lors de l'ajout de la ligne Achat on puisse faire +1 pour l'idA
            $query = "select MAX(idA) as max_idA from Achat";
            $resultat_idA = mysqli_query($connexion,$query);

            //vérification de l'idA
            if($resultat_idA){
                //pour récupérer max_idA
                $m_idA = mysqli_fetch_array($resultat_idA);
                
                $idA_recuperation = $m_idA["max_idA"];
                $idA = $idA_recuperation + 1;

                //récupération du prix de la plante qui va être acheter, car nécessaire pour l'ajout de la ligne dans Achat
                $query = "select prixPL from Plante where idP = ".$idP."";
                $resultat_prix = mysqli_query($connexion,$query);

                //vérification de la requête
                if($resultat_prix){
                    //pour récupérer le prix de la plante
                    $m_prixPL = mysqli_fetch_array($resultat_prix);
                    $prixA = $m_prixPL["prixPL"];

                    //requête pour insérer la nouvelle ligne de l'Achat avec les informations nécessaires
                    $query = "insert into Achat(idA, prixA, dateA, idAA, idP, idU) 
                    values(".$idA.", ".$prixA.", CURDATE(), null, ".$idP.",".$u["idU"]." )";
                    $ajout = mysqli_query($connexion,$query);
                    //vérification de l'ajout
                    if($ajout){
                        //si c'est un parrain qui a acheté sa plante alors il faut supprimer sa ligne de parrainage mais avant 
                        // il faut supprimer tous les endroits où son idPA apparraissaient
                        if($idPA != null){
                            //suppression du idPA dans EffectuerSoins
                            $query = "delete from EffectuerSoins where idPA =".$idPA."";
                            $supp1 = mysqli_query($connexion,$query);

                            //vérification que la suppression ait fonctionné
                            if($supp1){
                                //on supprime la ligne du parrain
                                $query = "delete from Parrain where idPA =".$idPA."";
                                $supp2 = mysqli_query($connexion,$query);
                                //vérification que la suppressionn ait fonctionné
                                if(!$supp2){
                                    echo "<p>Erreur lors de la supression 2 de la plante dans AjoutAchat: </p><br>";
                                    echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                                }

                            }
                            else{
                                echo "<p>Erreur lors de la Suppression 1 de la plante dans AjoutAchaté: </p><br>";
                                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                            }
                        }
                        //une fois les supressions, si nécessaires, ont été faite on indique que la plante a été acheté afin 
                        // qu'elle n'apparaisse plus dans les plantes de la serre
                        $query="update Plante set acheterP = 'oui' where idP =".$idP." ";
                        $resultat = mysqli_query($connexion,$query);

                        //vérification que la requête ait marché
                        if($resultat){
                            header("Location:ateliers.php");
                            exit();
                        }
                        else{
                            echo "<p>Erreur lors de la MAJ 1 de la plante dans AjoutAchat: </p><br>";
                            echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                        }
                        
                        
                    }
                    else{
                        echo "<p>Erreur lors de l'ajout de achat dans AjoutAchat: </p><br>";
                        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                    }
                }
                else{
                    echo "<p>Erreur lors de la récupération du prix de la plante dans AjoutAchat: </p><br>";
                    echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                }

            }   
            else{
                echo "<p>Erreur lors de la requête max idA dans AjoutAchat: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
        }
        else{
            $_SESSION['message']="Nom, prenom ou mail de l'utilisateur pas correct ou pas lié à la personne connecté sur la session";
        }
    }
    else{
        echo "<p>Erreur lors de la requête vérification utilisateur ajoutAchat: </p><br>";
        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
    }


}


// Cette fonction est appelé dans les 6 fichiers php serres (cannabis, desertique, oceanique, polaire, tempere 
// et tropical )
//fonction qui affiche les infos de chaque serres lorsque l'on est sur une page de l'une des 6 serres
function AfficheInfoSerre($connexion, $var){
    //requête qui va récupérer les informations du climat de la serre, $var contient le nom du climat
    $query = "SELECT info FROM Climats WHERE nomC = '".$var."'";
    $resultat = mysqli_query($connexion, $query);

    //si la requête fonctionne, affichage des informations concernant la serre
    if($resultat){
        $m = mysqli_fetch_array($resultat);
        echo "<p>".$m["info"]."</p><br>";
    }
    else
    {
      echo "<p>Erreur dans l'exécution de la requête dans AfficheInfoSerre.<br>";
      echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

// Cette fonction est appelé dans 5 des fichiers php serres (desertique, oceanique, polaire, tempere 
// et tropical ), car on n'ajoute pas de plante pour la serre cannabis
//fonction qui affiche le bouton aux employés pour ajouter des plantes
function AfficheBoutonAjoutPlante($connexion,$mail){

    //requête pour savoir si c'est un employé qui est connecté
    $query_employe="select * from Employe where mailE='".$mail."'";
    $resultat_employe = mysqli_query($connexion, $query_employe);

    //vérification que la requête fonctionne
    if($resultat_employe){
        //on vérifie que ce soit bien un employé qui soit connecté
        if(mysqli_num_rows($resultat_employe) == 1){
            //affichage du bouton Ajouter une plante
            echo "<p>";
            echo "<a href=\"formulaireAjoutPlante.php\" class=\"boutonAjoutPlante\"> Ajouter une Plante </a><br>";
            echo "</p>";
        }
    }
    else{
        echo "<p>Erreur dans l'exécution de la requête dans AfficheBoutonAjoutPlante.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//fonction appelé dans le formulaireAjoutPlante 
//fonction qui affiche les types de plantse qui existent sur le formulaire d'ajout de plante de l'employe afin 
//qu'il sache quel idTP mettre à la plante qu'il ajoute
function afficheTypePlante($connexion){
    //on récupère toutes les informations concernant les Types de Plante
    $query = "select * from TypePlante";
    $resultat_typePlante = mysqli_query($connexion,$query);

    //vérifications que la requête fonctionne
    if($resultat_typePlante){
        echo"<p>";
        while ($m = mysqli_fetch_array($resultat_typePlante)){
            //afichage des informations concernant les types de plante
            echo "<p> idTP: ".$m["idTP"]."<br>";
            echo "Température été: ".$m["temperatureEte"]." °C<br>";
            echo "Température hiver: ".$m["temperatureHiver"]." °C<br>";
            echo "Luminosité ".$m["luminosite"]." <br>";
            echo "Description: ".$m["description"]." <br>";
            echo "Arrosage: ".$m["arrosage"]."<br>";
            echo "Humidité: ".$m["humidite"]."<br>";

            //requête pour aller chercher le nom du climat correspondant au climat du type de plante qui va être affiché
            $query = "select nomC from Climats where idC = '".$m["idC"]."'";
            $resultat_climat =  mysqli_query($connexion,$query);

            //vérification de la requête
            if($resultat_climat){
                //pour récupérer le nom du climat
                $s = mysqli_fetch_array($resultat_climat);
                //affichage du nom du climat
                echo "Nom du climat de ce type de plante: ".$s["nomC"]."</p><br>";

            }
            else{
                echo "<p>Erreur pour la requête nomC dans afficheTypePlante: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
            
        }
        echo"</p>";
    }
    else{
        echo "<p>Erreur lors de l'affichage de type plante dans afficheTypePlante: </p><br>";
        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
    }

}


//fonction appelé dans le fichier ajouterPlante.php (fichier qui est appelé depuis le formulaire formulaireAjoutPlante)
//fonction pour que l'employe puisse ajouter les plantes qui on été ajouté dans la serre sur le site
function ajoutPlante($connexion, $nomP, $dureeVie, $etatSante, $prix, $voieExtinction, $nomClimat, $idTP ){
    //récupération des différentes clés étrangère de la table Plante, afin de pouvoir après vérifier qu'elles existent 
    //pour ne pas avoir d'erreur lors de l'ajout de la nouvelle plante dans la abse de donnée
    $query = "select idC from Climats where nomc = '".$nomClimat."'";
    $resultatNomClimat = mysqli_query($connexion,$query);

    //vérification de la requête
    if($resultatNomClimat){
        //pour récupérer l'idC
        $m_nomClimat = mysqli_fetch_array($resultatNomClimat);

        //on vérifie que l'idTP donnée dans le formulaire AjoutPlante correspond à un type de plante ayant le même 
        //climat que la plante qui va être ajouté
        $query = "select idTP from TypePlante where idC ='".$m_nomClimat["idC"]."' and idTP='".$idTP."'";
        $resultat_idTP = mysqli_query($connexion,$query);

        //vérification de la requête
        if($resultat_idTP){

            //on récupère l'identifiant de la serre correspondant au climat choisi par l'employé
            $query = "select idS from Serre where idC ='".$m_nomClimat["idC"]."'";
            $resultatidS =  mysqli_query($connexion,$query);

            //vérification que la requête fonctionne et que les données indiqué comme not null, ne sont pas null
            if ($resultatidS and $nomP!=null and $dureeVie != null and $etatSante != null and $voieExtinction != null){
                //pour récupérer l'idS
                $s =  mysqli_fetch_array($resultatidS);

                //pour qu'après lors de l'ajout de la ligne Plante on puisse faire +1 pour l'idP
                $query = "select MAX(idP) as max_idP from Plante";
                $resultat_idP = mysqli_query($connexion, $query);
                
                //vérification de la requête
                if($resultat_idP){
                    //Pour récupérer l'idP
                    $idP =  mysqli_fetch_array($resultat_idP);
                    $idP_MAJ=$idP["max_idP"]+1;

                    //Ajout de la nouvelle plante dans la base de donnée
                    $query="insert into Plante(idP, nomP, surnom, dureeVie, etatSante, prixPL, voieExtinction, photo, video, idTP, idS, idPA)
                    values(".$idP_MAJ.", '".$nomP."', null ,".$dureeVie.",'".$etatSante."', ".$prix.", '".$voieExtinction."', null, null, ".$idTP.", ".$s["idS"].", null)";
                    $ajout = mysqli_query($connexion, $query);
        
                    //vérification de la requête
                    if($ajout){
                        header("Location:serres.php");
                        exit();
                    }
                    else{
                        echo "<p>Erreur lors de la requête ajout dans ajoutPlante: </p><br>";
                        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                    }
                }
                else{
                    echo "<p>Erreur lors de la requête idP dans ajoutPlante: </p><br>";
                    echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                }
                
            }
            //si la requête ne marche pas
            elseif(!$resultatidS){
                echo "<p>Erreur lors de la requête idC dans ajoutPlante: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
            //si une des données est null
            else{
                header("Location:formulaireAjoutPlante.php");
                echo "<p>La durée de vie, l'état de santé ou la voie d'extinction n'a pas été remplis</p>";
            }
        }
        else{
            echo "<p>Erreur lors de la requête idTP dans ajoutPlante: </p><br>";
            echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
        }
    }
    
    else{
        echo "<p>Erreur lors de la requête idC dans ajoutPlante: </p><br>";
        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
    }

}

//Fonction qui est appelé dans le fichier visites.php
//fonction qui affiche les visites du jour
function AfficheVisitesJour($mail, $connexion) {
    //on récupère toutes les informations que l'on souhaite affiché concernant les visites du jours
    $query = "SELECT V.idV as IDVisite, E.nomE, E.prenomE, V.dateVisite, V.heureVisite, V.nbPersonneMax, V.nbPersonnePresente, C.nomC
              FROM Employe E
              JOIN Realiser R ON R.idE = E.idE
              JOIN Visite V ON V.idV = R.idV
              JOIN Serre S ON S.idS = V.idS
              JOIN Climats C ON C.idC = S.idC
              WHERE V.dateVisite = CURDATE()";

    $resultat = mysqli_query($connexion, $query);

    //on vérifie que la requête fonctionne
    if ($resultat) {
        //s'il n'y a pas de visite
        if(mysqli_num_rows($resultat) == 0){
            echo "<p> Aucune visite n'est prévue aujourd'hui :(. </p>";
        }
        echo "<div class=\"serres-container\">";

        //si il y en a on les affiche
        while ($m = mysqli_fetch_array($resultat)) {
            echo '<div class="serre">';
            echo '<h3>' .($m["nomC"]) . '</h3>';
            echo '<p><strong>Employé :</strong> ' . ($m["prenomE"] . " " . $m["nomE"]) . '</p>';
            echo '<p><strong>Date :</strong> ' .($m["dateVisite"]) . '</p>';
            echo '<p><strong>Heure :</strong> ' . ($m["heureVisite"]) . '</p>';
            echo '<p><strong>Participants :</strong> ' .($m["nbPersonnePresente"]) . ' / ' . ($m["nbPersonneMax"]) . '</p>';
            echo '<p>💚 Visite du jour</p>';
            AfficheBoutonInscriptionVisite($connexion, $mail, $m["IDVisite"]);
            echo '</div>';
        }
        echo "</div>";
    } 
    else {
        echo "<p>Erreur dans l'exécution de la requête dans AfficheVisitesJour.<br>";
        echo "<p>Erreur : " . mysqli_error($connexion) . "</p>";
    }
}

//Fonction qui est appelé dans le fichier visites.php
//fonction qui affiche les visites à venir
function AfficheVisitesAvenir($mail, $connexion) {
    //on récupère toutes les informations que l'on souhaite affiché concernant les visites à venir
    $query = "SELECT V.idV as IDVisite, E.nomE, E.prenomE, V.dateVisite, V.heureVisite, V.nbPersonneMax, V.nbPersonnePresente, C.nomC
              FROM Employe E
              JOIN Realiser R ON R.idE = E.idE
              JOIN Visite V ON V.idV = R.idV
              JOIN Serre S ON S.idS = V.idS
              JOIN Climats C ON C.idC = S.idC
              WHERE V.dateVisite > CURDATE()
              ORDER BY V.dateVisite ASC";

    $resultat = mysqli_query($connexion, $query);

    //vérification de la requête
    if ($resultat) {
        //s'il n'y a pas de visite
        if(mysqli_num_rows($resultat) == 0){
            echo "<p> Aucune visite n'est prévue aujourd'hui :(. </p>";
        }
        echo "<div class=\"serres-container\">";

        //si il y en a on les affiche
        while ($m = mysqli_fetch_array($resultat)) {
            echo '<div class="serre">';
            echo '<h3>' .($m["nomC"]) . '</h3>';
            echo '<p><strong>Employé :</strong> ' . ($m["prenomE"] . " " . $m["nomE"]) . '</p>';
            echo '<p><strong>Date :</strong> ' . ($m["dateVisite"]) . '</p>';
            echo '<p><strong>Heure :</strong> ' .($m["heureVisite"]) . '</p>';
            echo '<p><strong>Participants :</strong> ' . ($m["nbPersonnePresente"]) . ' / ' .($m["nbPersonneMax"]) . '</p>';
            echo '<p>📅 Visite à venir</p>';
            AfficheBoutonInscriptionVisite($connexion, $mail, $m["IDVisite"]);
            echo '</div>';
        }
        echo "</div>";
    } 
    else {
        echo "<p>Erreur dans l'exécution de la requête dans AfficheVisitesAvenir.<br>";
        echo "<p>Erreur : " . mysqli_error($connexion) . "</p>";
    }
}

//fonction appelé dans les fonctions AfficheVisiteAvenir et AfficheVisitesJour
// fonction affichage du bouton pour s'inscrire pour les visites pour les utilisateurs
function AfficheBoutonInscriptionVisite($connexion, $mail, $IDVisite){

    //le bouton pour s'inscrire ne s'affiche que sur la session des utilisateurs
    $query_utilisateur="select * from Utilisateur where mailU='".$mail."'";
    $resultat_utilisateur = mysqli_query($connexion, $query_utilisateur);

    //vérification que la requête fonctionne
    if($resultat_utilisateur){
        //Pour après savoir si il y a assez de place pour qu'un nouvel utilisateur s'inscrive
        $query_nbPersonne = "select nbPersonneMax, nbPersonnePresente from Visite where idV = ".$IDVisite."";
        $resultat_nbPersonne =  mysqli_query($connexion, $query_nbPersonne);

        //vérification que la requête fonctionne
        if($resultat_nbPersonne){
            //pour récupérer les informations sur le nombre de personne
            $m = mysqli_fetch_array($resultat_nbPersonne);
            //pour savoir si c'est un utilisateur qui est connecté
            $u = mysqli_fetch_array($resultat_utilisateur);

            //si le nombre de personnes inscrite est inférieur au nombre de personne maximum et que c'est un 
            // utilisateur qui est connecté alors on affiche le bouton
            if($m["nbPersonnePresente"] < $m["nbPersonneMax"] and mysqli_num_rows($resultat_utilisateur) == 1){

                //on lance cette requête afin de savoir si l'utilisateur c'est déjà inscrit à cette visite
                $query_visiter = "select * from Visiter where idU = ".$u["idU"]." and idV = ".$IDVisite." ";
                $resultat_visiter =  mysqli_query($connexion, $query_visiter);

                //si la requête fonctionne
                if($resultat_visiter){
                    //si l'utilisateur ne c'est pas inscrit alors on peut afficher le bouton pour s'inscrire
                    if(mysqli_num_rows($resultat_visiter) == 0){
                        echo "<form action=\"formulaireInscrireVisite.php\" method = \"POST\">";
                        echo "<input type = \"hidden\" name=\"idV\" value=\"".$IDVisite."\" >";
                        echo "<input type=\"submit\" value=\"S'inscrire à la visite\" class =\"boutonAcheter\"> ";
                        echo "</form>";
                        
                    }
                    //Sinon on affiche un message indiquant que l'utilisateur est déjà inscrit
                    elseif(mysqli_num_rows($resultat_visiter) == 1){
                        echo "<p>Vous êtes déjà inscrit ! :)<br></p>";
                    }

                }
                else{
                    echo "<p>Erreur dans l'exécution de la requête visiter dans AfficheBoutonInscriptionVisite.<br>";
                    echo "Message du serveur de base de données : ".mysqli_error($connexion);
                }
            }
            //si il y a le même nombre de personne que de personne maximum autoriser à venir alors la visite est complète
            elseif($m["nbPersonnePresente"] == $m["nbPersonneMax"]){
                echo "<p>Visite complète :(<br></p>";
            }
        }
        else{
            echo "<p>Erreur dans l'exécution de la requête dans AfficheBoutonInscriptionVisite.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }

    }
    else{
        echo "<p>Erreur dans l'exécution de la requête utilisateur dans AfficheBoutonInscriptionVisite.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//Fonction appelé dans le fichier InscrireVisite.php (qui est appelé depuis le formulaire formulaireInscrireVisite)
//fonction qui va inscrire un utilisateur à une visite 
function inscrireVisite($connexion, $nom, $prenom, $mailU, $idV){
    // Vérifier que la visite existe
    $query = "SELECT nbPersonneMax, nbPersonnePresente FROM Visite WHERE idV = ".$idV;
    $resultat = mysqli_query($connexion, $query);

    //vérification de la requête
    if($resultat){
        //pour récupérer le nombre de personne
        $visite = mysqli_fetch_array($resultat);
        //si il y a encore de la place disponible alors on peut inscrire l'utilisateur
        if($visite["nbPersonnePresente"] < $visite["nbPersonneMax"]){
            //on récupère l'idU de l'utilisateur pour l'ajouter à la base de donné dans la table Visite
            $query = "SELECT idU FROM Utilisateur WHERE lower(nomU) = lower('".$nom."') AND lower(prenomU) = lower('".$prenom."')
                     AND mailU = '".$mailU."' ";
            $resultat_utilisateur = mysqli_query($connexion, $query);

            //vérification de la requête
            if($resultat_utilisateur){
                //pour récupérer l'idU
                $idU = mysqli_fetch_array($resultat_utilisateur);
                // Ajouter l'inscription dans la base de donnée
                $query = "INSERT INTO Visiter (idU, idV) VALUES (".$idU["idU"].", ".$idV.")";
                $ajout = mysqli_query($connexion, $query);

                //vérification que la requête fonctionne
                if($ajout){
                    // Mettre à jour le nombre de personnes présentes
                    $query = "UPDATE Visite SET nbPersonnePresente = nbPersonnePresente + 1 WHERE idV = ".$idV;
                    $maj = mysqli_query($connexion, $query);

                    //vérification que la requête fonctionne
                    if($maj){
                        header("Location: visites.php");
                        exit();
                    }
                    else{
                        echo "<p>Erreur lors de la mise à jour du nombre de participants dans InscrireVisite : </p>".mysqli_error($connexion);
                    }
                }
                else{
                    echo "<p>Erreur lors de l'inscription à la visite dans InscrireVisite: </p>".mysqli_error($connexion);
                }
            }
            else{
                echo "<p>Erreur lors de la recherche de l'utilisateur dans InscrireVisite : </p>".mysqli_error($connexion);
            }
        }
        else{
            echo "<p>La visite est complète.</p>";
        }
    }
    else{
        echo "<p>Erreur lors de la vérification de la visite dans InscrireVisite: </p>".mysqli_error($connexion);
    }
}


//Fonction appelé dans le fichier visites.php 
//fonction qui affiche le bouton pour ajouter des visites (visibles que par l'employé)
function AfficheBoutonAjoutVisite($mail,$connexion){
    //vérification que ce soit un employé qui est connecté
    $query_employe="select * from Employe where mailE='".$mail."'";
    $resultat_employe = mysqli_query($connexion, $query_employe);

    //vérification de la requêtte
    if($resultat_employe){
        //si c'est un employé qui est connecté
        if(mysqli_num_rows($resultat_employe) == 1){
            echo "<p>";
            echo "<a href=\"formulaireAjoutVisite.php\" class=\"boutonAjoutVisite\"> Ajouter une Visite </a><br>";
            echo "</p>";
        }
    }
    else{
        echo "<p>Erreur dans l'exécution de la requête dans AfficheBoutonAjoutVisite.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}


//fonction appelé dans le fichier ajouterVisite.php (qui est appelé dans le formulaire formulaireAjoutVisite)
//fonction pour que l'employe puisse ajouter les visites de serre sur le site
function ajoutVisite($connexion, $dateVisite, $heureVisite, $prenom, $nom, $mailE, $nbPersonneMax, $nomClimat){
    //récupération de l'idE de l'employé qui va faire la visite
    $query = "select idE from Employe where lower(prenomE) = lower('".$prenom."') and lower(nomE) = lower('".$nom."') and mailE='".$mailE."' ";
    $resultat_idE = mysqli_query($connexion,$query);

    //vérification de la requête et que l'employé existe
    if ($resultat_idE and mysqli_num_rows($resultat_idE)==1){
        $recupere_idE =  mysqli_fetch_array($resultat_idE);
        $idE = $recupere_idE["idE"];

        //récupération de l'identifiant du climat par rapport au nom du climat donné dans le formulaire (formulaireAjoutVisite)
        //par l'employe
        $query = "select idC from Climats where nomc = '".$nomClimat."'";
        $resultatNomClimat = mysqli_query($connexion,$query);

        //vérification de la requête et que le climat existe
        if($resultatNomClimat and mysqli_num_rows($resultatNomClimat)==1){
            $m = mysqli_fetch_array($resultatNomClimat);

            //pour récuperer l'identifiant de la serre où ul y aura la visite
            $query = "select idS from Serre where idC ='".$m["idC"]."'";
            $resultat_idS =  mysqli_query($connexion,$query);

            //vérification de la requête et que la date et l'heure de la visite et que le nombre de personne MAx soient bien rentrés
            if ($resultat_idS and mysqli_num_rows($resultat_idS)==1 and $dateVisite!=null and $heureVisite != null and $nbPersonneMax != null){
                $s =  mysqli_fetch_array($resultat_idS);

                //pour qu'après lors de l'ajout de la ligne Visite on puisse faire +1 pour l'idV
                $query = "select MAX(idV) as max_idV from Visite";
                $resultat_idV = mysqli_query($connexion, $query);

                //vérification de la requête
                if ($resultat_idV and mysqli_num_rows($resultat_idV)==1){
                    //pour récupérer l'idV
                    $idV =  mysqli_fetch_array($resultat_idV);
                    $idV_MAJ=$idV["max_idV"]+1;

                    //requête pour ajouter la visite
                    $query="insert into Visite(idV, dateVisite, heureVisite, nbPersonneMax, nbPersonnePresente, idS)
                        values(".$idV_MAJ.", '".$dateVisite."','".$heureVisite."',".$nbPersonneMax.", 0, ".$s["idS"].")";
                    $ajout_visite = mysqli_query($connexion, $query);
                    
                    //si la requête marche
                    if($ajout_visite){
                        //On ajoute l'employé qui va réaliser la visite
                        $query="insert into Realiser(idV, idE) values(".$idV_MAJ.", ".$idE." )";
                        $ajout_realiser = mysqli_query($connexion, $query);
                        //vérification que la requête fonctionne
                        if($ajout_realiser){
                            header("Location:visites.php");
                            exit();
                        }
                        else{
                            echo "<p>Erreur lors de la requête ajout_realiser dans AjoutVisite: </p><br>";
                            echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                        }
                    }
                    else{
                        echo "<p>Erreur lors de la requête ajout_visite dans AjoutVisite: </p><br>";
                        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                    }
                }
                else{
                    echo "<p>Erreur lors de la requête idV dans AjoutVisite: </p><br>";
                    echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                }
            }
            elseif($resultat_idS){
                echo "<p>Erreur lors de la requête ids dans AjoutVisite: </p><br>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
            else{
                header('Location:formulaireAjoutVisite');
                echo "<p>Date visite, heure visite ou nombre de personne max présente pas rentrée dans le formulaire</p>";
            }
        }
        else{
            echo "<p>Erreur lors de la requête idC dans AjoutVisite: </p><br>";
            echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
        }
    }
    else{
        echo "<p>Erreur lors de la requête idE dans AjoutVisite: </p><br>";
        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
    }
}


//Fonction appelé dans le fichier mesplantes.php
// fonction qui affiche les plantes que l'utilisateur parraine
function AffichePlanteU($mail , $connexion){
    //requête pour récupérer les plantes que l'utilisateur parraine, si il en parraine
    $query_plante = "select P.*, Pa.*
                from Plante P 
                join Parrain Pa on P.idPA = Pa.idPA 
                join Utilisateur U on Pa.idU = U.idU
                where U.mailU = '".$mail."'";
    
      
    $resultat_plante = mysqli_query($connexion, $query_plante);

    //pour vérifier que se soit un utilisateur qui est connecté
    $query_utilisateur="select * from Utilisateur where mailU='".$mail."'";
    $resultat_utilisateur = mysqli_query($connexion, $query_utilisateur);

    //vérification des deux requêtes
    if($resultat_plante){
        if($resultat_utilisateur){
            //si c'est un utilisateur qui est connecté mais qu'il n'a pas de plantes on lui affiche un message
            if(mysqli_num_rows($resultat_plante) == 0 and mysqli_num_rows($resultat_utilisateur) == 1){
                echo "<p>Vous n'avez pas parrainé de plante :(</p>";
            }
            //si c'est un employé qui est connecté on lui affiche un message
            if(mysqli_num_rows($resultat_utilisateur) == 0){
                echo "<p>Vous êtes un employé, vous ne pouvez pas parrainer de plantes :(</p>";
            }
            //affichage des plantes parrainés par l'utilisateur
            while ($m = mysqli_fetch_array($resultat_plante)){
                //si l'utilisateur n'a pas acheté la (les) plante(s) qu'il parraine
                if($m['acheterP']==NULL){
                    //afichage des informations concernant la plante
                    echo "<div class=\"affichePlante\">";
                    echo "<p> Nom: ".$m["nomP"]."<br>";
                    //si il a un surnom
                    if ($m["surnom"]!=null){
                        echo "Surnom: ".$m["surnom"]."<br>";
                    }
                    //si il a une photo
                    if ($m["photo"]!=null){
                        echo "<figure><img src =\"".$m["photo"]."\" alt=\"image\"> </figure>";
                    }
                    
                    echo "Durée de vie: ".$m["dureeVie"]." ans<br>";
                    echo "État de santé: ".$m["etatSante"]." <br>";
                    echo "En voie d'extinction: ".$m["voieExtinction"]." <br>";
                    echo "Prix du parrainage: ".$m["prixPA"]."€</p><br>";

                    //Pour pouvoir annuler le parrainage
                    echo "<form action=\"formulaireSuppParrain.php\" method = \"POST\">";
                    //information caché mais qui vont être nécessaire pour pouvoir annuler le parrainage
                    echo "<input type = \"hidden\" name=\"idPA\" value=\"".$m["idPA"]."\" >";
                    echo "<input type = \"hidden\" name=\"idP\" value=\"".$m["idP"]."\" >";
                    echo "<input type=\"submit\" value=\"Ne plus parrainer\" class =\"boutonParrainer\"> ";
                
                    echo "</form>";

                    //si la plante est en voie d'extinction alors l'utilisateur peut acheter la plante
                    if($m["voieExtinction"] == "Non"){
                        //Pouvoir acheter la plante
                        echo "<form action=\"formulaireAcheter.php\" method = \"POST\">";
                        //informationcd /var/www/html/ caché mais qui vont être nécessaire pour pouvoir acheter la plante
                        echo "<input type = \"hidden\" name=\"idPA\" value=\"".$m["idPA"]."\" >";
                        echo "<input type = \"hidden\" name=\"idP\" value=\"".$m["idP"]."\" >";
                        echo "<input type=\"submit\" value=\"Acheter la plante\" class =\"boutonParrainer\"> ";

                        echo "</form>";
                    }
                    echo "</div>";
                } 
            } 
        }
        else
        {
            echo "<p>Erreur dans l'exécution de la requête utilisateur dans AffichePlanteU.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        } 
    }
    else
    {
      echo "<p>Erreur dans l'exécution de la requête resultat_plante dans AffichePlanteU.<br>";
      echo "Message du serveur de base de données : ".mysqli_error($connexion);
    } 
}

//fonction appelé dans le fichier supprimerParrain (fichier qui est appelé dans le formulaire formulaireSuppParrain)
//fonction qui supprime le parrainage d'une personne
function suppressionParrain($connexion, $mail, $choix, $idPA, $idP){
    //Vérifier si l'utilisateur a choisi oui
    if($choix == "oui"){
        //vérifer que le parrain existe et parraine la plante
        $query = "select P.*
                    from Plante P 
                    join Parrain Pa on P.idPA = Pa.idPA 
                    join Utilisateur U on Pa.idU = U.idU
                    where U.mailU = '".$mail."' and P.idPA = ".$idPA." and P.idP = ".$idP."";
        $resultat = mysqli_query($connexion,$query);

        //vérification de la requête
        if($resultat and mysqli_num_rows($resultat) == 1){
            //Suppression du parrainage au niveau de la plante
            $query_supp_planteidPa = "update Plante set idPA = null, surnom = null where idPA = '$idPA'";
            $supp1 = mysqli_query($connexion, $query_supp_planteidPa);

            //verification de la requête
            if($supp1){
                //On vérifie si un atelier soin est programmé pour l'utilisateur et sa plante
                $query_verif_atelier = "select * from EffectuerSoins where idPA = '$idPA'";
                $supp2 = mysqli_query($connexion, $query_verif_atelier);

                //vérification de la requête
                if($supp2 and mysqli_num_rows($supp2) > 0){
                    //On supprime la ou les lignes correspondantes
                    $query_supp_atelier = "delete from EffectuerSoins where idPA = '$idPA'";
                    $supp3 = mysqli_query($connexion, $query_supp_atelier);

                    //vérification de la requête
                    if($supp3){
                        //Suppression du parrainage au niveau de la table Parrain
                        $query_supp_parrain = "delete from Parrain where idPA = '$idPA'"; 
                        $supp4 = mysqli_query($connexion, $query_supp_parrain);

                        //vérificaiton de la requête
                        if($supp4){
                            header('Location:mesplantes.php');
                            exit();
                        }

                        else{
                            echo "<p>La suppression du Parrain a échoué : " . mysqli_error($connexion) . "</p>";
                        }
                    }

                    else{
                        echo "<p>La suppression de l'atelier a échoué : " . mysqli_error($connexion) . "</p>";
                    }
                }
                //verification de la requête
                elseif ($supp2){
                    //Suppression du parrainage au niveau de la table Parrain
                    $query_supp_parrain = "delete from Parrain where idPA = '$idPA'"; 
                    $supp4 = mysqli_query($connexion, $query_supp_parrain);
                    //varification de la requête
                    if($supp4){
                        header('Location:mesplantes.php');
                        exit();
                    }
                    else{
                        echo "<p>La suppression de l'atelier a échoué : " . mysqli_error($connexion) . "</p>";
                        echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                    }
                }
                else{
                    echo "<p>La suppresion du parrain dans parrain a échoué : " . mysqli_error($connexion) . "</p>";
                    echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
                }
            }
            else{
                echo "<p>La suppresion du parrain dans plante a échoué : " . mysqli_error($connexion) . "</p>";
                echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
            }
        }
        else{
            echo "<p>L'annulation a échoué : </p>";
            echo "<p>Message d'erreur: </p>".mysqli_error($connexion);
        }
    }
    else{
        header('Location:mesplantes.php');
        exit();
    }
}

//fonction appelé dans le fichier ateliers.php
//fonction qui affiche les ateliers d'apprentissages
function AfficheAteliersApprentissage($mail, $connexion) {
    //requête qui vérifie que l'utilisateur à bien acheté une plante pour pouvoir lui affiché les ateliers d'apprentissage
    $reqAchat = "SELECT COUNT(*) as total FROM Achat a
                 JOIN Utilisateur u ON u.idU = a.idU
                 WHERE u.mailU = '$mail'";
    $res = mysqli_query($connexion, $reqAchat);
    //vérification de la requête
    if ($res){
        //pour récupérer le total
        $data = mysqli_fetch_array($res);

        //requête pour voir si c'est un employé qui est connecté afin que les employés puissent voir les ateliers 
        // d'apprentissages
        $reqEmploye = "SELECT * FROM Employe WHERE mailE = '".$mail."'";
        $resEmploye = mysqli_query($connexion, $reqEmploye);
        //vérification de la requête, que ce soit un employé ou que l'utilisateur a bien acheté une plante
        if (($resEmploye and mysqli_num_rows($resEmploye) == 1) or $data['total'] > 0) {

            //requête pour récupérer tous les ateliers apprentissage qui arrivent dans le futur
            $reqAteliers = "SELECT AA.*, E.nomE, E.prenomE FROM AtelierApprentissage AA 
            JOIN GererApprentissage GA ON GA.idAA = AA.idAA
            JOIN Employe E ON E.idE = GA.idE
             WHERE dateAA >= CURDATE()";
            $resAteliers = mysqli_query($connexion, $reqAteliers);

            echo '<div class="serres-container">';
            //vérification de la requête
            if($resAteliers){
                //affichage des ateliers
                while ($row = mysqli_fetch_array($resAteliers)) {
                    //requête qui vérifie si l'utilisateur est déjà inscrit à l'atelier
                    $reqUtilInscrit = "select U.* from Utilisateur U join Achat A on A.idU = U.idU
                                    where mailU = '".$mail."' and idAA = ".$row["idAA"]."";
                    $resUtilInscrit = mysqli_query($connexion, $reqUtilInscrit);
                    //verificatino de la requête
                    if($resUtilInscrit){
                        echo '<div class="serre">';
                        echo "<h3>🌱 Atelier d'apprentissage</h3>";
                        echo '<p><strong>Employé :</strong> ' . ($row["prenomE"] . " " . $row["nomE"]) . '</p>';
                        echo "<p><strong>Date :</strong> " . $row['dateAA'] . "</p>";
                        echo "<p><strong>Heure :</strong> " . $row['heureAA'] . "</p>";
                        echo "<p><strong>Places :</strong> " . $row['nbPersonnePresenteAtelier'] . " / " . $row['nbPersonneMaxAtelier'] . "</p>";
                        if($row["nbPersonnePresenteAtelier"] == $row["nbPersonneMaxAtelier"]){
                            echo "<p>L'atelier est complet</p>";
                        }
                        //si l'utilisateur est inscrit à l'atelier
                        if(mysqli_num_rows($resUtilInscrit) == 1){
                            echo "<p>Vous êtes inscrit à cette atelier</p>";
                        }
                        echo "</div>";
                    }
                    else{
                        echo "<p>Erreur dans l'exécution de la requête reqUtilInscrit dans AfficheAteliersApprentissage<br>";
                        echo "Message du serveur de base de données : ".mysqli_error($connexion);
                    }
                }
                echo '</div>';
            }
            else{
                echo "<p>Erreur dans l'exécution de la requête resAteliers dans AfficheAteliersApprentissage<br>";
                echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }
            
            
        } 
        elseif(!$resEmploye){
            echo "<p>Erreur dans l'exécution de la requête de resEmploye dans AfficheAteliersApprentissage.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }
        //si l'utilisateur n'a pas acheté de plante
        else {
            echo "<p>⚠️ Vous devez acheter une plante pour accéder aux ateliers d'apprentissage.</p>";
        }
    } 
    else {
        echo "<p>Erreur dans l'exécution de la requête reqAchat dans AfficheAteliersApprentissage.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//fonction appelé dans le fichier ateliers.php
//fonction qui affiche les ateliers de soins
function AfficheAteliersSoins($mail, $connexion) {
    //requête qui vérifie que l'utilisateur à bien parrainé une plante pour pouvoir lui affiché les ateliers de soins
    $reqParrain = "SELECT COUNT(*) as total, u.idU FROM Parrain p
                   JOIN Utilisateur u ON u.idU = p.idU
                   WHERE u.mailU = '".$mail."'";
    $res = mysqli_query($connexion, $reqParrain);
    //vérification de la requête
    if ($res) {
        //pour récupérer le total
        $data = mysqli_fetch_array($res);

        //requête pour voir si c'est un employé qui est connecté afin que les employés puissent voir les ateliers 
        // de soins
        $reqEmploye = "SELECT * FROM Employe WHERE mailE = '".$mail."'";
        $resEmploye = mysqli_query($connexion, $reqEmploye);

        //vérification de la requête, que ce soit un employé ou que l'utilisateur a bien parrainé une plante
        if (($resEmploye and mysqli_num_rows($resEmploye) == 1) or $data['total'] > 0) {

            //requête pour récupérer tous les ateliers soins qui arrivent dans le futur
            $reqAteliers = "SELECT A.*, E.nomE, E.prenomE FROM AtelierSoins A JOIN Employe E ON E.idE = A.idE
             WHERE dateAS >= CURDATE()";
            $resAteliers = mysqli_query($connexion, $reqAteliers);

            //vérification de la requête
            if($resAteliers){
                echo '<div class="serres-container">';
                //affichage des informations concernant les ateliers
                while ($row = mysqli_fetch_array($resAteliers)) {
                    echo '<div class="serre">';
                    echo "<h3>🍀 Atelier de soins</h3>";
                    echo "<p><strong>Employé :</strong> ".$row["prenomE"]." ".$row["nomE"]."</p>";
                    echo "<p><strong>Date :</strong> " . $row['dateAS'] . "</p>";
                    echo "<p><strong>Heure :</strong> " . $row['heureAS'] . "</p>";
                    echo "</div>";
                }
                echo '</div>';
            }
            else{
                 echo "<p>Erreur dans l'exécution de la requête resAteliers dans AfficheAteliersSoins.<br>";
                echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }
            
        } 
        elseif(!$resEmploye){
            echo "<p>Erreur dans l'exécution de la requête resEmploye dans AfficheAteliersSoins.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }
        else {
            echo '<p>🔒 Cet atelier est réservé aux parrains.</p>';
            echo '<a href="serres.php" class="more">→ Devenir parrain</a>';
        }
    }
    elseif(!$res){
        echo "<p>Erreur dans l'exécution de la requête res dans AfficheAteliersSoins.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//fonction qui est appelé dans ateliers.php
//affichge du bouton pour s'inscrire à un atelier d'apprentissage
function AfficheBoutonInscriptionAA($connexion, $mail) {
    //requête pour savoir si c'est un utilisateur qui est connecté
    $query_utilisateur = "SELECT * FROM Utilisateur WHERE mailU = '".$mail."'";
    $resultat_utilisateur = mysqli_query($connexion, $query_utilisateur);

    //si la requête marche
    if ($resultat_utilisateur) {
        //si c'est un utilisateur qui est connecté
        if (mysqli_num_rows($resultat_utilisateur) == 1) {
            echo "<p>";
            echo "<a href=\"formulaireInscriptionAA.php\" class=\"boutonAjoutPlante\"> S'inscrire à un atelier d'apprentissage </a><br>";
            echo "</p>";
        }
    } 
    else {
        echo "<p>Erreur dans l'exécution de la requête AfficheBoutonInscriptionAA.<br>";
        echo "Message du serveur de base de données : " . mysqli_error($connexion) . "</p>";
    }
}


//fonction qui est appelé dans ateliers.php
//fonction pour afficher le bouton pour ajouter un atelier soins (vu que par l'employé)
function AfficheBoutonAjoutAS($connexion, $mail) {
    //requête pour savoir si c'est un employé qui est connecté
    $query_employe = "SELECT * FROM Employe WHERE mailE = '".$mail."'";
    $resultat_employe = mysqli_query($connexion, $query_employe);

    //si la requête marche
    if ($resultat_employe) {
        //si c'est un employé qui est connecté
        if (mysqli_num_rows($resultat_employe) == 1) {
            echo "<p>";
            echo "<a href=\"formulaireAjoutAteliersS.php\" class=\"boutonAjoutPlante\"> Ajouter un atelier de soins </a><br>";
            echo "</p>";
        }
    } else {
        echo "<p>Erreur dans l'exécution de la requêt AfficheBoutonAjoutASe.<br>";
        echo "Message du serveur de base de données : " . mysqli_error($connexion) . "</p>";
    }
}

//fonction qui est appelé dans ateliers.php
//fonction pour afficher le bouton pour ajouter un atelier d'apprentissage (vu que par l'employé)
function AfficheBoutonAjoutAA($connexion,$mail){
    //requête pour savoir si c'est un employé qui est connecté
    $query_employe="select * from Employe where mailE='".$mail."'";
    $resultat_employe = mysqli_query($connexion, $query_employe);

    //si la requête marche
    if($resultat_employe){
        //si c'est un employé qui est connecté
        if(mysqli_num_rows($resultat_employe) == 1){
            echo "<p>";
            echo "<a href=\"formulaireAjoutAteliersA.php\" class=\"boutonAjoutPlante\"> Ajouter un atelier d'apprentissage </a><br>";
            echo "</p>";
        }
    }
    else{
        echo "<p>Erreur dans l'exécution de la requête AfficheBoutonAjoutAA.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//fonction appelé dans le fichier reponseInscriptionAA (fichier qui lui est appelé dans le formulaire formulaireInscriptionAA)
//fonction qui va faire l'ajout de l'inscritpion d'un utilisateur sur un atelier Apprentissage 
function inscritAA($connexion, $idAA, $prenom, $nom, $mail){
    // Vérifier si c'est un utilisateur qui est connecté
    $query = "SELECT idU FROM Utilisateur WHERE lower(prenomU) = lower('".$prenom."') 
    and lower(nomU) = lower('".$nom."') and mailU = '".$mail."'";
    $resultat_idU = mysqli_query($connexion, $query);
    
    //vérification de la requête et que ce soit bien un utilisateur qui soit connecté
    if($resultat_idU and mysqli_num_rows($resultat_idU) > 0){
        // Vérifier si la place est disponible
        $queryAA = "SELECT nbPersonneMaxAtelier, nbPersonnePresenteAtelier FROM AtelierApprentissage WHERE idAA = ".$idAA;
        $resAA = mysqli_query($connexion, $queryAA);
        //vérification de la requête
        if($resAA){
            $atelier = mysqli_fetch_array($resAA);
            if($atelier["nbPersonnePresenteAtelier"] < $atelier["nbPersonneMaxAtelier"]){
                // Inscrire l'utilisateur
                $idU = mysqli_fetch_array($resultat_idU);
                //l'inscription d'un utilisateur dans un atelier Apprentissage se fait en le mettant dans la table Achat
                $inscription = "UPDATE Achat SET idAA = ".$idAA." where idU = ".$idU['idU']."";
                $resInscription = mysqli_query($connexion, $inscription);

                if($resInscription){
                    // Mettre à jour le nombre de personnes présentes
                    $maj = "UPDATE AtelierApprentissage SET nbPersonnePresenteAtelier = nbPersonnePresenteAtelier + 1 
                            WHERE idAA = ".$idAA;
                    mysqli_query($connexion, $maj);
                    if($maj){
                        header("Location:ateliers.php");
                        exit();
                    }
                    else {
                    echo "<p>Erreur lors de la maj dans inscritAA : ".mysqli_error($connexion)."</p>";
                }
                } 
                else {
                    echo "<p>Erreur lors de l'inscription dans inscritAA : ".mysqli_error($connexion)."</p>";
                }
            } else {
                echo "<p>L'atelier est complet.</p>";
            }
        } 
        else {
            echo "<p>Erreur lors de la vérification des places dans inscritAA : ".mysqli_error($connexion)."</p>";
        }
    } 
    elseif(!$resultat_idU){
        echo "<p>Erreur dans l'exécution de la requête resultat idU dans inscritAA.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}

//fonction appelé dans le fichier reponseAjoutAS (fichier qui lui est appelé dans le formulaire formulaireAjoutAteliersS)
//fonction pour ajouter atelier soins
function ajoutAS($connexion, $dateAS, $heureAS, $typeAS, $prenomE, $nomE, $mailE){
    //pour qu'après lors de l'ajout de la ligne AteliersSoins on puisse faire +1 pour l'idAS
    $query = "SELECT MAX(idAS) AS MaxidAS FROM AtelierSoins";
    $resultat = mysqli_query($connexion, $query);
    //vérification de la requête
    if($resultat){
        $m = mysqli_fetch_array($resultat);
        $idAS = $m["MaxidAS"] + 1;

        //requête pour récupérer l'identifiant de l'employé qui va réaliser l'atelier Soins
        $query = "SELECT idE FROM Employe WHERE lower(prenomE) = lower('".$prenomE."') AND lower(nomE) = lower('".$nomE."') AND mailE = '".$mailE."'";
        $resultat_idE = mysqli_query($connexion, $query);
        //vérification de la requête
        if($resultat_idE){
            $idE = mysqli_fetch_array($resultat_idE);
            //ajout de l'atelier Apprentissage dans la base de donnée
            $ajout = "INSERT INTO AtelierSoins (idAS, dateAS, heureAS, typeAS, idE)
                      VALUES (".$idAS.", '".$dateAS."', '".$heureAS."', '".$typeAS."', ".$idE["idE"].")";
            $resultat = mysqli_query($connexion, $ajout);
            //vérification de la requête
            if($resultat){
                header("Location: ateliers.php");
                exit();
            } 
            else {
                echo "<p>Erreur dans l'exécution de la requête ajout atelier soins dans ajoutAS.<br>";
                echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }
        } 
        else {
            echo "<p>Erreur dans l'exécution de la requête pour récupérer l'idE dans ajoutAS.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }
    } 
    else {
        echo "<p>Erreur dans l'exécution de la requête Max_idAS dans ajoutAS.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }
}



//fonction appelé dans le fichier reponseAjoutAA (fichier qui lui est appelé dans le formulaire formulaireAjoutAteliersA)
//fonction pour ajouter atelier apprentissage 
function ajoutAA($connexion,$dateAA, $heureAA, $nbMax, $typeAA, $prenomE, $nomE, $mailE){
    //pour qu'après lors de l'ajout de la ligne Plante on puisse faire +1 pour l'idP
    $query = "select MAX(idAA) as MaxidAA from AtelierApprentissage";
    $resultat = mysqli_query($connexion,$query);

    //vérification de la requête
    if($resultat){
        $m = mysqli_fetch_array($resultat);
        $idAA = $m["MaxidAA"]+1;

        //requête pour récupérer l'identifiant de l'employé qui va réaliser l'atelier apprentissage
        $query = "select idE from Employe where prenomE= '".$prenomE."' and nomE = '".$nomE."' and mailE = '".$mailE."'";
        $resultat_idE = mysqli_query($connexion,$query);
        //vérification de la requête
        if($resultat_idE){
            //ajout de l'atelier Apprentissage dans la base de donnée
            $ajout = "INSERT INTO AtelierApprentissage (idAA, dateAA, heureAA, nbPersonneMaxAtelier, nbPersonnePresenteAtelier, typeAA) 
                        VALUES (".$idAA.", '".$dateAA."', '".$heureAA."', ".$nbMax.", 0, '".$typeAA."')"; 
            $resultat = mysqli_query($connexion,$ajout);
            //vérification de la requête
            if($resultat){
                $idE = mysqli_fetch_array($resultat_idE);
                //ajout de l'emmployé qui va gérer l'atelier dans la base de donnée
                $ajout = "INSERT INTO GererApprentissage(idAA, idE ) 
                        VALUES (".$idAA.", ".$idE["idE"].")"; 
                $resultat = mysqli_query($connexion,$ajout);
                //vérification de la requête
                if($resultat){
                    header("Location:ateliers.php");
                    exit();
                }
                else{
                    echo "<p>Erreur dans l'exécution de la requête ajout gerer apprentissage dans ajoutAA.<br>";
                    echo "Message du serveur de base de données : ".mysqli_error($connexion);
                }
            }
            else{
                echo "<p>Erreur dans l'exécution de la requête ajout atelier aprentissage dans ajoutAA.<br>";
                echo "Message du serveur de base de données : ".mysqli_error($connexion);
            }
        }
        else{
            echo "<p>Erreur dans l'exécution de la requête idE dans ajoutAA.<br>";
            echo "Message du serveur de base de données : ".mysqli_error($connexion);
        }
    }
    else{
        echo "<p>Erreur dans l'exécution de la requête max idAA dans ajoutAA.<br>";
        echo "Message du serveur de base de données : ".mysqli_error($connexion);
    }

}


?>