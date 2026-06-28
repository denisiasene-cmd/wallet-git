<?php
include_once ("services.php");
include_once ("validator.php");

function verifierChoix($choix){
    switch($choix){
        case 1:
      
            do {
                $telephone = readline("entrer votre numero de telephone : ");
                $numeroValide = controllerNumero($telephone);
                if (!$numeroValide) {
                    echo "Numéro invalide \n";
                }
            } while (!$numeroValide);

            do {
                $nom = readline("entrer votre nom : ");
                $nomValide = controlerNom($nom);
                if (!$nomValide) {
                    echo "Nom invalide .\n";
                }
            } while (!$nomValide);

            do {
                $code = readline("entrer votre code secret : ");
                $codeValide = controlerCode($code);
                if (!$codeValide) {
                    echo "Code secret valide.\n";
                }
            } while (!$codeValide);

            do {
                $solde = readline("entrer votre solde : ");
                $soldeValide = controlerSolde($solde);
                if (!$soldeValide) {
                    echo "Solde invalide \n";
                }
            } while (!$soldeValide);

          
            creeWallet($nom, $telephone, $solde, $code);
            echo "wallet creer  !\n";
            break;

        case 2: 
            echo("faire depots :\n");
            break;
        case 3: 
            echo("faire retraits \n");
            break;
        case 4: 
            echo("lister les transactions \n");
            break;
        case 0: 
            echo("quitter\n");
            break;
    }
}
?>
