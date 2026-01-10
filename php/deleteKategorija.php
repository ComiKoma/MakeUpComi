<?php
     include_once "conn.php";
     if(isset($_GET['id'])) {
        try{
            $sql = "DELETE FROM kategorije WHERE id = :id";
            $priprema = $conn->prepare($sql);
            $priprema->bindParam(':id', $_GET['id']);
            $rezultat = $priprema->execute();
    
            header("Location: ../adminkategorije.php");
        }
        catch(PDOException $e){
            header("Location: ../adminkategorije.php");
        }
     } else {
            header("Location: ../adminkategorije.php");
     }
     
 
?>