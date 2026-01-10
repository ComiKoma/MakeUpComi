<?php 

session_start();
$pogresnaSifra = false;
$nijeRegistrovan = false;

if(isset($_POST['prijava'])) {
    include_once "./php/korisnici.php";
    $korisnik = dohvatiKorisnikaByEmail($_POST['email']);

    if(is_string ( $korisnik ) == -1){
        $nijeRegistrovan = true;
    } else {
        if($korisnik->pass == md5($_POST['password'])){
            $_SESSION["korisnik"] = $korisnik;
            header("Location: index.php");
            exit;
        } else {
            $pogresnaSifra = true;
        }
    }
    
}
include_once "header.php";

?>
<!--- Log in -->
    <div class="container fluid padding okoTabela">
        <div class="row text-center login col-12 padding d-flex justify-content-center">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                            <table class="tabele">
                                <tr>
                                    <td colspan="2">E-MAIL ADRESA:</td>
                                    <td></td>
                                </tr>
                                <tr>
                                        <td colspan="2">
                                            <input type="text" name="email" id="mail" class="inputText form-control"/>
                                        </td>
                                        <td></td>
                                        
                                </tr>


                                <tr>
                                    <td colspan="2">PASSWORD:</td>
                                    <td></td>
                                </tr>
                                <tr>
                                        <td colspan="2">
                                            <input type="password" name="password" id="password" class="inputText form-control"/>
                                        </td>
                                        <td></td>
                                </tr>
                                

                                <tr>
                                    <td>
                                        <input type="submit" name="prijava" value="Ulogujte se" id="posalji" class="btn btn-outline-secondary"/>
                                    </td>
                                </tr>

                                <tr id="mailGreska">
                                <?php if($nijeRegistrovan): ?>
                                         <td>Nepostojeci mejl</td>
                                <?php endif; ?></tr>
                                <tr id="mailGreska">
                                <?php if($pogresnaSifra): ?>
                                         <td>Pogrešna šifra</td>
                                <?php endif; ?></tr>


                                <tr>
                                    <td>
                                        Nemate nalog?
                                        <a href="registracija.php"><input type="button" value="Registrujte se" id="registracija" class="btn btn-outline-secondary"/></a>
                                    </td>        
                                </tr>
                            </table>
                        </form>
                    </div>
             </div>
        </div>
    </div>
<?php include_once "footer.php";
?>