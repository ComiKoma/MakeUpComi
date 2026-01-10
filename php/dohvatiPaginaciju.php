<?php

header("Content-Type: application/json");
if(isset($_POST['strana'])){
    
    $strana = $_POST['strana'];
    include "conn.php";
    include "paginacija.php";

    if(isset($_POST['id']) && ($_POST['id'])>0){
        $id = $_POST['id'];
        $proizvodi = sviProizvodiISlikePoKategoriji($strana, $id);
        $brojProizvoda = dohvatiZaPaginacijuPoKategoriji($id);

    }else{
        $proizvodi = sviProizvodiISlike($strana);
        $brojProizvoda = dohvatiZaPaginaciju();
    }

    echo json_encode([
        "proizvodi" => $proizvodi,
        "brojProizvoda" => $brojProizvoda
    ]);
}