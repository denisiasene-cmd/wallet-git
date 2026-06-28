<?php
function creeWallet($nom ,$telephone,$solde,$code){
    global $wallets;
     echo ("creer wallet");
    $wallets[]=[
            
             'telephone'=>$telephone,
             'nom'=>$nom,
             'solde'=>$solde,
             'code'=>$code,
    ];
   
}
?>