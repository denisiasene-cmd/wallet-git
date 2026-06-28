<?php

$wallets = [
    [
        "telephone" => "771001010",
        "nom" => "Baila Wane",
        "code" => "1234",
        "solde" => 50000
    ],
    [
        "telephone" => "782345678",
        "nom" => "Hawa Baila Wane",
        "code" => "5678",
        "solde" => 100000
    ]
];
function enregistrerWallet($nom, $telephone, $code, $solde){
    global $wallets;

    $wallets[] = [
        "telephone" => $telephone,
        "nom" => $nom,
        "code" => $code,
        "solde" => $solde
    ];

    return true;
}

?>