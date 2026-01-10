<?php

try {
    $conn = new PDO("mysql:host=localhost;dbname=comibaza;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) {
    echo $e->getMessage();
}

// function executeQuery($upit){
//     global $conn;
//     return $conn->query($upit)->fetchAll();
// }
?>