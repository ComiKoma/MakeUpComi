<?php


function dohvatiKorisnikaById($id){
    include "conn.php";
    $sql = "SELECT * FROM korisnici WHERE id = :id";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':id', $id);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() == 1) {
            return $priprema->fetch();
        } else {
            return "Niste registrovani";
        }
    } else {
        return "server error";
    }
}

function dohvatiKorisnikaByEmail($email){
    include "conn.php";
    $sql = "SELECT * FROM korisnici WHERE email = :email";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':email', $email);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() == 1) {
            return $priprema->fetch();
        } else {
            return "Niste registrovani";
        }
    } else {
        return "server error";
    }
}

function kreirajKorisnika($email, $pass, $admin, $ime, $prezime) {
    $regexEmail="/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/";
    $regexPassword="/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{4,}$/";

    if(!$ime) {
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Ime ne moze biti prazno!';
    }

    if(!$prezime) {
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Prezime ne moze biti prazno!';
    }

    $zaReturn = [];

    if(!preg_match($regexEmail, $email)){
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Neispravan mail';
        return $zaReturn;
    }
    if(!preg_match($regexPassword, $pass)){
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Lozinka mora da ima minimum 4 karaktera, najmanje
        jedno slovo i jedan broj';
        return $zaReturn;
    }
       

    include "conn.php";
    try{
        $password = md5($pass);
        $sql = "INSERT INTO korisnici (email, pass, admin, ime, prezime)
        VALUES (:email, :pass, :admin, :ime, :prezime)";
        $priprema = $conn->prepare($sql);
        $priprema->bindParam(':email', $email);
        $priprema->bindParam(':pass', $password);
        $priprema->bindParam(':admin', $admin);
        $priprema->bindParam(':ime', $ime);
        $priprema->bindParam(':prezime', $prezime);
        $rezultat = $priprema->execute();

        $zaReturn['success'] = true;
        return $zaReturn;
    }
    catch(PDOException $e){
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Server error';
        return $zaReturn;
    }
}

function updateKorisnika($id, $email, $ime, $admin, $prezime) {
    if(!$ime) {
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Ime ne moze biti prazno!';
    }

    if(!$prezime) {
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Prezime ne moze biti prazno!';
    }
    $regexEmail="/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/";
    $zaReturn = [];

    if(!preg_match($regexEmail, $email)){
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Neispravan mail';
        return $zaReturn;
    }


    include "conn.php";
    try {
        $sql = "UPDATE korisnici SET email=:email, admin=:admin, ime=:ime, prezime=:prezime WHERE id=:id";
        $priprema = $conn->prepare($sql);
        $priprema->bindParam(':email', $email);
        $priprema->bindParam(':admin', $admin);
        $priprema->bindParam(':ime', $ime);
        $priprema->bindParam(':prezime', $prezime);
        $priprema->bindParam(':id', $id);
        $rezultat = $priprema->execute();

        $zaReturn['success'] = true;
        return $zaReturn;
    } catch(PDOException $e) {
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Server error';
        return $zaReturn;
    }
}

function changePassword($id, $pass) {
    $regexPassword="/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{4,}$/";

    if(!preg_match($regexPassword, $pass)){
        $zaReturn['success'] = false;
        $zaReturn['message'] = 'Lozinka mora da ima minimum 4 karaktera, najmanje
        jedno slovo i jedan broj';
        return $zaReturn;
    }

    include "conn.php";
    try {
        $password = md5($pass);
        $sql = "UPDATE korisnici SET pass=:pass WHERE id=:id";
        $priprema = $conn->prepare($sql);
        $priprema->bindParam(':pass', $password);
        $priprema->bindParam(':id', $id);
        $rezultat = $priprema->execute();
        return true;
    } catch(PDOException $e) {
        return false;
    }
}

function dohvatiSveKorisnike() {
    include "conn.php";

    try {
        $sql = "SELECT * FROM korisnici";
        $priprema = $conn->prepare($sql);
        $priprema->execute();
        return $priprema->fetchAll();
    } catch(PDOException $e) {
        return false;
    }
}
?>