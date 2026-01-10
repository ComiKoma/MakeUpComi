<?php
$sapi_type = php_sapi_name();
if(!isset($_GET['email'])) {
    if (substr($sapi_type, 0, 3) == 'cgi')
                header("Status: 404 Not Found");
            else
                header("HTTP/1.1 404 Not Found");
}
    $email = $_GET['email'];
    include "conn.php";
    $sql = "SELECT * FROM korisnici WHERE email = :email";
    $priprema = $conn->prepare($sql);
    $priprema->bindParam(':email', $email);
    $rezultat = $priprema->execute();

    if($rezultat) {
        if($priprema->rowCount() == 1) {
            if (substr($sapi_type, 0, 3) == 'cgi')
                header("Status: 200 OK");
            else
                header("HTTP/1.1 200 Not Found");
        } else {
            
            if (substr($sapi_type, 0, 3) == 'cgi')
                header("Status: 404 Not Found");
            else
                header("HTTP/1.1 404 Not Found");
        }
    } else {
        return "server error";
    }
?>