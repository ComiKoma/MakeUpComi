<?php
     include_once "conn.php";
     if(isset($_GET['id'])) {
        try{
            $sql = "DELETE FROM slike WHERE id = :id";
            $priprema = $conn->prepare($sql);
            $priprema->bindParam(':id', $_GET['id']);
            $rezultat = $priprema->execute();
    
            header("Location: ../adminslike.php");
        }
        catch(PDOException $e){
            header("Location: ../adminslike.php");
        }
     } else {
            header("Location: ../adminslike.php");
     }
     
 
?>