<?php
define("postOffset", 6);

function dohvatiZaPaginaciju(){
    global $conn;
    $result = $conn->query("SELECT COUNT(*) AS brojProizvoda FROM proizvodi")->fetch();
    $brojProizvoda = $result->brojProizvoda;

    return ceil($brojProizvoda / postOffset);
}

function sviProizvodiISlike($limit){
        global $conn;
    
        $select = $conn->prepare("SELECT *, p.id AS pId FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id LIMIT :limit, :postOffset");
        $limit = $limit * postOffset;
        $select->bindParam(":limit", $limit,PDO::PARAM_INT);
    
        $offset = postOffset;
        $select->bindParam(":postOffset", $offset, PDO::PARAM_INT);
    
        $select->execute();
        return $select->fetchAll();
}

function dohvatiZaPaginacijuPoKategoriji($id){
    global $conn;
    $result = $conn->query("SELECT COUNT(*) AS brojProizvoda FROM proizvodi WHERE katId = ".$id)->fetch();
    $brojProizvoda = $result->brojProizvoda;

    return ceil($brojProizvoda / postOffset);
}

function sviProizvodiISlikePoKategoriji($limit, $id){
    global $conn;

    $select = $conn->prepare("SELECT *, p.id AS pId FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id WHERE p.katId = :id LIMIT :limit, :postOffset");
    $limit = $limit * postOffset;
    $select->bindParam(":limit", $limit,PDO::PARAM_INT);
    $select->bindParam(":id", $id);

    $offset = postOffset;
    $select->bindParam(":postOffset", $offset, PDO::PARAM_INT);

    $select->execute();
    return $select->fetchAll();
}
?>