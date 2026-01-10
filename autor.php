<?php 
session_start();
include_once "header.php";
?>
<!--- Autor -->
    <div class="container padding">
        <div class="row text-center">
            <div class="col-md-6">
                <img src="img/autor.jpg" alt="autor" id="autorSlika"/>
            </div>
            <div class="col-md-6">
                <p>Ja sam Milica Pavlović (broj indeksa 73/17). Dolazim iz Beograda, studentkinja sam druge godine Visoke ICT škole koju sam upisala nakon završene Trinaeste beogradske gimnazije.Dinamički sajt Comi Makeup predstavlja moju realizaciju jedne od predispitnih obaveza na fakultetu iz predmeta Web programiranje PHP 1.
                    </p>
                <p id="dodatno">
                        Nameravam da ovim sajtom napravim korak napred u karijeri programera i ujedno prikažem drugima moju ljubav prema šminci i iskustvo u šminkanju svih onih koje sam privukla svojim talentom. 
                </p>
                <div class="container">
                        <div class="row text-center padding">
                            <div class="col-md-12">
                                <input type="button" value="Pogledajte više" id="taster" class="btn btn-outline-secondary btn-lg"/>
                            </div>
                        </div>
                    </div>
                <div class="row text-center padding">
                <div class="col-md-4 social padding"><a href="https://www.instagram.com"><i class="fab fa-instagram"></i></a></div>
                <div class="col-md-4 social padding"><a href="https://www.facebook.com"><i class="fab fa-facebook"></i></a></div>
                <div class="col-md-4 social padding"><a href="https://www.tumblr.com"><i class="fab fa-tumblr"></i></a></div>
                </div>
            </div>
        </div>
    </div>
    <?php include_once "footer.php";
?>