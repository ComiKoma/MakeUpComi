<?php 
session_start();
include_once "header.php";

    if(isset($_POST['login']))


?>
<!--- Image Slider -->
        <div id="slides" class="carousel slide" data-ride="carousel">
            <ul class="carousel-indicators">
                <li data-target="#slides" data-slide-to="0" class="active"></li>
                <li data-target="#slides" data-slide-to="1"></li>
                <li data-target="#slides" data-slide-to="2"></li>
                <li data-target="#slides" data-slide-to="3"></li>
            </ul>
            <div class="carousel-inner visina">
                <div class="carousel-item active">
                    <img src="img/1.jpg" alt="slajderSlika1"/>
                    <div class="carousel-caption">
                        <h1 class="display-2">Make up Comi</h1>
                        <h3>Šminka za svaku damu</h3>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="img/2.jpg" alt="slajderSlika2"/>
                </div>
                <div class="carousel-item">
                    <img src="img/3.jpg" alt="slajderSlika3"/>
                </div>
                <div class="carousel-item">
                    <img src="img/4.jpg" alt="slajderSlika4"/>
                </div>
            </div>
        </div>  


<!--- Welcome Section -->
        <div class="container-fluid padding">
            <div class="row welcome text-center">
                <div class="col-12">
                    <h1 class="display-4">Šminka za sve prilike</h1>
                </div>
                <hr/>
                <div class="col-12" id="uvod">
                    <p></p>    
                </div>
            </div>
        </div>

<!--- Link to ptoducts -->
    <div class="container-fluid">
        <div class="row text-center">
            <div class="col-md-12">
                <a href="proizvodi.php"><button type="button" class="btn btn-outline-secondary btn-lg">Pogledajte naše proizvode</button></a>
            </div>
        </div>
    </div>

<!--- Three Column Section -->
<div class="container-fluid padding">
        <div class="row welcome text-center">
            <hr/>
            <div class="col-12" id="oProizvodima">
                <p></p>
            </div>
        </div>
    </div>


<div class="container-fluid padding">
    <div class="row text-center padding">
        <div class="col-xs-12 col-sm-6 col-md-4">
           </div>
        <div class="col-xs-12 col-sm-6 col-md-4">
            </div>
        <div class="col-xs-12 col-md-4">
            </div>
    </div>
</div>

<div>
    <hr class="my-4"/>
</div>
<?php include_once "footer.php";
?>