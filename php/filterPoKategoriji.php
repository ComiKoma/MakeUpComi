<?php

if(isset($_GET['id'])){
    include "conn.php";
    include "proizvodi.php";
    include "paginacija.php";
    include_once "dohvatiPaginaciju.php";


    $id = $_GET['id'];

    if($id == 0){
        $sql = "SELECT * FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id LIMIT ".postOffset;
        $priprema = $conn->prepare($sql);
        $rezultat = $priprema->execute();

        if($rezultat) {
            if($priprema->rowCount() > 0) {
                $proizvodi = $priprema->fetchAll();
                $brojProizvoda = dohvatiZaPaginaciju();
            } else {
                return "Proizvod ne postoji";
            }
        } else {
            return "server error";
    }
    }else{
        $upit = "SELECT * FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id WHERE p.katId LIKE :id LIMIT ".postOffset;
        $rezultat = $conn->prepare($upit);
        $rezultat->bindParam(":id", $id);
        $rezultat->execute();
    
        if($rezultat) {
            if($rezultat->rowCount() > 0) {
                $proizvodi = $rezultat->fetchAll();
                $brojProizvoda = dohvatiZaPaginacijuPoKategoriji($id);
            } else {
                return "Proizvod ne postoji";
            }
        } else {
            return "server error";
        }    
    }

    echo json_encode([
        "proizvodi" => $proizvodi,
        "brojProizvoda" => $brojProizvoda
    ]);
} else {
    http_response_code(400);
}