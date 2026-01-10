<?php

function dohvatiSveAnkete() {
    include "conn.php";
    $sql = "SELECT * FROM ankete";
    $priprema = $conn->prepare($sql);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Ankete ne postoji";
        }
    } else {
        return "server error";
    }
}

function dohvatiSveOpcije($id) {
    include "conn.php";
    $sql = "SELECT * FROM opcije WHERE anketaId = :id";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':id', $id);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Opcie ne postoji";
        }
    } else {
        return "server error";
    }
}

function odgovoriNaAnketu($anketaId, $opcijaId, $korisnikId) {
    include "conn.php";
    $sql = "SELECT * FROM odgovori WHERE anketaId = :anketaId AND korisnikId = :korisnikId";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':anketaId', $anketaId);
    $priprema->bindParam(':korisnikId', $korisnikId);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return false;
        }
    }

    $sql = "INSERT INTO odgovori (opcijaId, korisnikId, anketaId) VALUES (:opcijaId, :korisnikId, :anketaId)";
    $priprema1 = $conn->prepare($sql);
    $priprema1->bindParam(':opcijaId', $opcijaId);
    $priprema1->bindParam(':korisnikId', $korisnikId);
    $priprema1->bindParam(':anketaId', $anketaId);
    $rezultat1 = $priprema1->execute();

    if(!$rezultat1) {
        return false;
    }

    $sql = "SELECT * FROM opcije WHERE id = :opcijaId";
    $priprema2 = $conn->prepare($sql);
    $priprema2->bindParam(':opcijaId', $opcijaId);
    $rezultat2 = $priprema2->execute();

    $opcija;
    if($rezultat2) {
        if($priprema2->rowCount() == 1) {
            $opcija = $priprema2->fetch();
        } else {
            return false;
        }
    } else {
        return false;
    }

    $count = $opcija->count;
    $count++;

    $sql = "UPDATE opcije SET count=:count WHERE id=:id";
    $priprema3 = $conn->prepare($sql);
    $priprema3->bindParam(':id', $opcijaId);
    $priprema3->bindParam(':count', $count);
    $rezultat3 = $priprema3->execute();

    if($rezultat3) {
        return true;
    } else {
        return false;
    }
}

function dodajAnketu($pitanje) {
    include "conn.php";
    $sql = "INSERT INTO ankete (pitanje) VALUES (:pitanje)";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':pitanje', $pitanje);
    $rezultat = $priprema->execute();

    if($rezultat) {
        return true;
    } else {
        return false;
    }
}

function dodajOpciju($opcija, $anketaId) {
    include "conn.php";
    $sql = "INSERT INTO opcije (naziv, anketaId) VALUES (:naziv, :anketaId)";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':naziv', $opcija);
    $priprema->bindParam(':anketaId', $anketaId);
    $rezultat = $priprema->execute();

    if($rezultat) {
        return true;
    } else {
        return false;
    }
}

?>