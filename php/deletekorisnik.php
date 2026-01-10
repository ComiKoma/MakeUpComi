<?php
     include_once "conn.php";
     if(isset($_GET['id'])) {
        try{
            $sql = "DELETE FROM korisnici WHERE id = :id";
            $priprema = $conn->prepare($sql);
            $priprema->bindParam(':id', $_GET['id']);
            $rezultat = $priprema->execute();
    
            header("Location: ../adminkorisnici.php");
        }
        catch(PDOException $e){
            header("Location: ../adminkorisnici.php");
        }
     } else {
            header("Location: ../adminkorisnici.php");
     }
     
 
?>