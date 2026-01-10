<?php
session_start();
include_once "header.php";
$neispravanMejl= false;
$nijeOk = false;

    if(isset($_POST['reg'])) {
        include_once "./php/korisnici.php";
        $korisnik = kreirajKorisnika($_POST['mail'], $_POST['password'], 0, $_POST['ime'], $_POST['prezime']);
        
        if($korisnik['success']) {
            echo "Uspesno ste se registrovali.";
        } else {
            echo $korisnik['message'];
        }
    }
?>
<!--- Registration -->
    <div class="container padding okoTabela">
        <div class="row text-center login col-12 padding d-flex justify-content-center">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                            <table class="tabele">
                                <tr>
                                    <td colspan="2">IME:</td>
                                    <td>
                                    </td>
                                </tr>
                                <tr>
                                        <td colspan="2">
                                            <input type="text" id="imePrezime" name="ime" class="inputText form-control"/>
                                        </td>
                                        <td>
                                            </td>
                                        <tr id="imePrezimeGreska"></tr>
                                </tr>


                                <tr>
                                    <td colspan="2">PREZIME:</td>
                                    <td>
                                    </td>
                                </tr>
                                <tr>
                                        <td colspan="2">
                                            <input type="text" id="imePrezime" name="prezime" class="inputText form-control"/>
                                        </td>
                                        <td>
                                            </td>
                                        <tr id="imePrezimeGreska"></tr>
                                </tr>


                                <tr>
                                    <td colspan="2">E-MAIL ADRESA:</td>
                                    <td></td>
                                </tr>
                                <tr>
                                        <td colspan="2">
                                            <input type="text" id="mailInput" name="mail" class="inputText form-control"/>
                                        </td>
                                        <td></td>
                                </tr>
                                <tr><td id="mailGreska"></td></tr>
                                

                                <tr>
                                    <td colspan="2">PASSWORD:</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <input type="password" id="passwordInput" name="password" class="inputText form-control"/>
                                    </td>
                                    <td></td>
                                </tr>
                                <tr><td id="passwordGreska"></td></tr>


                                <tr>
                                    <td>
                                        <input type="submit" value="Registrujte se" id="posalji" name="reg" class="btn btn-outline-secondary"/>
                                    </td>
                                    <tr>
                                        <td>
                                            <hr>
                                            Već imate nalog?
                                            <a href="prijava.php"><input type="button" value="Prijavite se" id="registracija" class="btn btn-outline-secondary"/></a>
                                        </td>        
                                    </tr>
                                </tr>
                            </table>
                        </form>
                        </div>
                </div>
        </div>
    </div>
<?php include_once "footer.php";
?>