<?php


function dohvatiZaHeader(){
    include "conn.php";
    $sql = "SELECT * FROM navLink nl INNER JOIN navigacija n ON nl.navId=n.id WHERE n.id=1";
    $priprema = $conn->prepare($sql);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Link u headeru ne postoji";
        }
    } else {
        return "server error";
    }
}

function dohvatiZaFooter(){
    include "conn.php";
    $sql = "SELECT * FROM navLink nl INNER JOIN navigacija n ON nl.navId=n.id WHERE n.id=2 OR nl.hrefLinka = 'index.php'";
    $priprema = $conn->prepare($sql);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Link u footeru ne postoji";
        }
    } else {
        return "server error";
    }
}

function dohvatiZaAdminPanel(){
    include "conn.php";
    $sql = "SELECT * FROM navLink nl INNER JOIN navigacija n ON nl.navId=n.id WHERE n.id=3";
    $priprema = $conn->prepare($sql);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() > 0) {
            return $priprema->fetchAll();
        } else {
            return "Link u admin panelu ne postoji";
        }
    } else {
        return "server error";
    }
}