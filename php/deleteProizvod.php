<?php
     include_once "conn.php";
     if(isset($_GET['id'])) {
        try{
            $sql = "DELETE FROM proizvodi WHERE id = :id";
            $priprema = $conn->prepare($sql);
            $priprema->bindParam(':id', $_GET['id']);
            $rezultat = $priprema->execute();
    
            header("Location: ../adminproizvodi.php");
        }
        catch(PDOException $e){
            header("Location: ../adminproizvodi.php");
        }
     } else {
            header("Location: ../adminproizvodi.php");
     }
     
 
?>