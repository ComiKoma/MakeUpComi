<?php

     include_once "conn.php";

     if(isset($_GET['id'])) {
        try{
            $sql = "DELETE FROM ankete WHERE id = :id";
            $priprema = $conn->prepare($sql);
            $priprema->bindParam(':id', $_GET['id']);
            $rezultat = $priprema->execute();
    
            header("Location: ../adminankete.php");
        }
        catch(PDOException $e){
            //header("Location: ../adminankete.php");
            echo "ne radi upit";
        }
     } else {
            header("Location: ../adminankete.php");
     }
     
 
?>