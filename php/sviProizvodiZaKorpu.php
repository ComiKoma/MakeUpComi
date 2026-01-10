<?php
include "conn.php";
include "proizvodi.php";

$sql = "SELECT * FROM proizvodi p INNER JOIN slike s ON p.idSlika=s.id";
$priprema = $conn->prepare($sql);
$rezultat = $priprema->execute();

if($rezultat) {
    if($priprema->rowCount() > 0) {
        $proizvodi = $priprema->fetchAll();
    } else {
        return "Proizvod ne postoji";
    }
} else {
    return "server error";
}

echo json_encode($proizvodi);