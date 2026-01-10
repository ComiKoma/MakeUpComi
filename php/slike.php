<?php

function dohvatiSveSlike(){
    include "conn.php";
    $sql = "SELECT * FROM slike";
    $priprema = $conn->prepare($sql);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Slike ne postoji";
        }
    } else {
        return "server error";
    }
}

function kreirajSliku($href, $alt) {
    include "conn.php";
    $sql = "INSERT INTO slike (href, alt)
    VALUES (:href, :alt)";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':href', $href);
    $priprema->bindParam(':alt', $alt);
    $rezultat = $priprema->execute();

    if($rezultat) {
        return true;
    } else {
        return false;
    }
}

?>