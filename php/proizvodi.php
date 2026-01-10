<?php
function dohvatiProizvodById($id){
    include "conn.php";
    $sql = "SELECT p.id, p.naziv, s.href, s.alt, p.cena
    FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id
    WHERE p.id = :id";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':id', $id);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() == 1) {
            return $priprema->fetch();
        } else {
            return "Proizvod ne postoji";
        }
    } else {
        return "server error";
    }
}

function dohvatiProizvodByCategory($katId){
    include "conn.php";
    $sql = "SELECT p.id, p.naziv, s.href, s.alt, p.cena
    FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id 
    WHERE p.katId = :katId";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':katId', $katId);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Proizvod ne postoji";
        }
    } else {
        return "server error";
    }
}

function dohvatiSveProizvode(){
    include "conn.php";
    $sql = "SELECT p.id, p.naziv, s.href, s.alt, k.naziv AS 'kategorija', p.cena
    FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id
    INNER JOIN kategorije k ON p.katId=k.id
    ORDER BY id ASC";
    $priprema = $conn->prepare($sql);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Proizvod ne postoji";
        }
    } else {
        return "server error";
    }


}

function dohvatiSveKategorije(){
    include "conn.php";
    $sql = "SELECT * FROM kategorije";
    $priprema = $conn->prepare($sql);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Kategorija ne postoji";
        }
    } else {
        return "server error";
    }
}

function kreirajKategoriju($naziv) {
    include "conn.php";
    $sql = "INSERT INTO kategorije (naziv)
    VALUES (:naziv)";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':naziv', $naziv);
    $rezultat = $priprema->execute();

    if($rezultat) {
        return true;
    } else {
        return false;
    }
}

function kreirajProizvod($naziv, $slika, $kategorija, $cena) {
    include "conn.php";
    $sql = "INSERT INTO proizvodi (naziv, idSlika, katId, cena)
    VALUES (:naziv, :idSlika, :katId, :cena)";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':naziv', $naziv);
    $priprema->bindParam(':idSlika', $slika);
    $priprema->bindParam(':katId', $kategorija);
    $priprema->bindParam(':cena', $cena);
    $rezultat = $priprema->execute();

    if($rezultat) {
        return true;
    } else {
        return false;
    }
}
