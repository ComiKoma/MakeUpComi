window.onload = function(){
    
    /************************************** ONLOAD F-JE PO STRANI ****************************************/
        url=window.location.href;
    
        if(url.indexOf("proizvodi.php")!= -1){    
            $("body").on("click", ".post-pagination", paginacijaDohvatanjePodataka);

            document.getElementById("ddlSort").addEventListener("change", filtrirajKategorije);

            bindCartEvents();
        }
        if(url.indexOf("prijava.php")!= -1){
            document.getElementById("mail").focus();
            //document.getElementById("posalji").addEventListener("click", provera);
         }
        if(url.indexOf("registracija.php")!= -1){
            document.getElementById("imePrezime").focus();
            //document.getElementById("posalji").addEventListener("click", provera);
        }
        if(url.indexOf("korpa.php")!= -1){
                let proizvodi = proizvodiIzKorpe();
    
                if(!proizvodi)
                    praznaKorpa();
                else
                    sadrzajKorpe();
    
        }
    
    
    }
        
    
    /********************************************* PROIZVODI ************************************************/  


    function ispisProizvoda(proizvodi){
        let html = "";
        
        for(let p of proizvodi){
            html+=`
            <div class="col-md-4 proizvod">
                <div class="men-pro-item simpleCart_shelfItem">
                    <div class="men-thumb-item text-center">
                        <img src="${p.href}" class='img-fluid slikaProizvod' alt="${p.alt}">
                    </div>
                    <div class="item-info-proizvod text-center mt-4">
                        <h4 class="pt-1">
                            <a href="#">${p.naziv}</a>
                        </h4>
                        <div class="info-proizvod-price my-2">
                            <span class="item_price">${p.cena}.00</span>
                        </div>
                        <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                            <input type="button" data-id="${p.id}" value="Dodaj u korpu" class="btn btn-outline-secondary dodajUKorpu" />
                        </div>
                    </div>
                </div>
            </div>
            `;
        }
        $("#proizvodi").html(html);

        bindCartEvents();
    }
    
    function printPagination(brojProizvoda){

        let html = "";
        for(i = 1; i <= brojProizvoda; i++){
            html += `<li class="page-item">
            <a class="page-link post-pagination" href="#" data-page="${i}">${i}</a>
          </li>`;
        }
        $("#pagination").html(html);
    }

    function paginacijaDohvatanjePodataka(e){
        
        e.preventDefault();
        //console.log("usao");

        let page = $(this).data("page");
        let izabranaKat = $(ddlSort).val();


        $.ajax({
            url: "php/dohvatiPaginaciju.php",
            method: "POST",
            dataType: "json",
            data: {
                strana: page-1,
                id: izabranaKat
            },
            success: function(data){
                ispisProizvoda(data.proizvodi);
                printPagination(data.brojProizvoda);
            },
            error: function(error){
                console.log(error);
            }
        })
        
    };
    

    function filtrirajKategorije(){

        let izabranaKat = $(this).val();

        $.ajax({
            url: "php/filterPoKategoriji.php",
            method: "GET",
            dataType: "json",
            data:{
                id : izabranaKat
            },
            success: function(data){
                ispisProizvoda(data.proizvodi);
                printPagination(data.brojProizvoda);
            },
            error: function(error){
                console.log(error);
            }
        })
        
    }
    

    
        /*funkcionalnosti slanja u localStorage*/
    
        function bindCartEvents() {
            $(".dodajUKorpu").click(dodajUKorpu);
        }
        
        function proizvodiIzKorpe() {
            return JSON.parse(localStorage.getItem("proizvodi"));
        }
        
        function dodajUKorpu() {
            let id = $(this).data("id");
        
            var proizvodi = proizvodiIzKorpe();
        
            if(proizvodi) {
                if(proizvodJeVecUKorpi()) {
                    obnoviKolicinu();
                } else {
                    dodajULocalStorage()
                }
            } else {
                prviPutULocalStorage();
            }
    
            function proizvodJeVecUKorpi() {
                return proizvodi.filter(p => p.id == id).length;
            }
        
            function dodajULocalStorage() {
                let proizvodi = proizvodiIzKorpe();
                proizvodi.push({
                    id : id,
                    quantity : 1
                });
                localStorage.setItem("proizvodi", JSON.stringify(proizvodi));
            }
        
            function obnoviKolicinu() {
                let proizvodi = proizvodiIzKorpe();
                for(let i in proizvodi)
                {
                    if(proizvodi[i].id == id) {
                        proizvodi[i].quantity++;
                        break;
                    }      
                }
        
                localStorage.setItem("proizvodi", JSON.stringify(proizvodi));
            }
        
            
        
            function prviPutULocalStorage() {
                let proizvodi = [];
                proizvodi[0] = {
                    id : id,
                    quantity : 1
                };
                localStorage.setItem("proizvodi", JSON.stringify(proizvodi));
            }
        }
        
        
        
        function isprazniKorpu() {
            localStorage.removeItem("proizvodi");
        }
    
        
    /********************************************* K O R P A **************************************************/
    function sadrzajKorpe() {
        let proizvodi = proizvodiIzKorpe();
    
        $.ajax({
            url : "php/sviProizvodiZaKorpu.php",
            dataType: "json",
            success : function(data) {
                //console.log(data);
                data = data.filter(p => {
                    for(let pro of proizvodi)
                    {
                        if(p.id == pro.id) {
                            p.quantity = pro.quantity;
                            return true;
                        }
                            
                    }
                    return false;
                });
                if(data.length){
                    korpa(data)
                }
                else{
                    praznaKorpa()
                }
                
            }
        });
    
        
    }
    
    function korpa(proizvodi) {
        let html = `
        <div class="col-12 padding d-flex justify-content-center">
                <table id="tabelaKorpa" border>
                    <thead>
                        <tr class="invert">
                            <th colspan="2">Proizvod</th>
                            <th>Količina</th>
                            <th>Ukupno</th>
                            <th>Ukloni</th>
                        </tr>
                    </thead>
                    <tbody>
                    <p class="ukupnaCena"></p>`;
                    
        for(let p of proizvodi) {
            html += `<tr class="">
            <td class="">
                <a href="#">
                    <img src="${p.href}"alt="${p.naziv}" class=" slikaKorpaP">
                </a>
            </td>
            <td class="invert">${p.naziv}</br>${p.cena} din.</td>
            <td class="invert kolicinaTr">${p.quantity}</td>
            <td class="invert">${p.cena * p.quantity} din.</td>
            <td class="invert">
                <div class="">
                    <div class="ukloni"><button onclick='izbaciIzKorpe(${p.id})' class="btn btn-outline-secondary smanjiBtn">x</button> </div>
                </div>
            </td>
        </tr>`;
        }
    
        html +=`    </tbody>
                </table></div>`;
    
        document.getElementById("sadrzajKorpe").innerHTML=html;
    }
    
    function praznaKorpa() {
        document.getElementById("sadrzajKorpe").innerHTML=`<div class="col-12 justify-content-center"><h1 id='emptyCartText'>Još uvek niste dodali nijedan proizvod u korpu.</h1></br><img id='emptyCart' src='img/empty_cart.png' alt='emptyCart'/>`;
    }
    
    function proizvodiIzKorpe() {
        return JSON.parse(localStorage.getItem("proizvodi"));
    }
    
    
    
    function izbaciIzKorpe(id) {
        let proizvodi = proizvodiIzKorpe();
        let filtered = proizvodi.filter(p => p.id != id);
    
        localStorage.setItem("proizvodi", JSON.stringify(filtered));
    
            sadrzajKorpe();
    }
    
    $("mailInput").change(function(){
        console.log("ALOO")
        proveriMail($("mailInput").val())
    });
    
    function proveriMail(email) {
        console.log("RADI")
        $.ajax({
            url: 'php/checkEmail.php?email='+email,
            method: 'GET',
            dataType: 'json',
            success: function () {
              $("mailGreska").innerHTML = 'Email je zauzet!';
            },
            error: function (err) {
              $("mailGreska").innerHTML = '';
            }
          });
    }

    function proveraKontaktForme(){
        console.log("usao u proveru");
        var name =  document.getElementById('name').value;
        var email =  document.getElementById('email').value;
        var subject =  document.getElementById('subject').value;
        var message =  document.getElementById('message').value;


        var isOk = [];

            if(name == "" && email == "" && subject == "" && message == ""){
                document.querySelector('.status').innerHTML = "Morate popuniti sva polja.";
                return false;
            }else{
                if (name == "") {
                    document.querySelector('.status').innerHTML = "Ime ne sme da bude prazno.";
                    return false;
                }
                if (email == "") {
                    document.querySelector('.status').innerHTML = "Morate upisati mejl.";
                    return false;
                } else {
                    var re = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
                    if(!re.test(email)){
                        document.querySelector('.status').innerHTML = "Pogrešan format za mejl.";
                        return false;
                    }
                }
                if (subject == "") {
                    document.querySelector('.status').innerHTML = "Morate upisati naslov.";
                    return false;
                }
                if (message == "") {
                    document.querySelector('.status').innerHTML = "Poruka ne sme biti prazna.";
                    return false;
                }
                
                document.querySelector('.status').innerHTML = "Šalje se...";
                console.log("proverena");
                return true;

                
        
            }
        }
        
    
    /******************************************* Provera forme ************************************************/
    
    
    /*function provera(){
        var imePrezime, mail, telefon, reImePrezime, reEmail, reTelefon, nizGreske, nizOK;
    
        imePrezime = document.getElementById("imePrezime");
        mail = document.getElementById("mail");
        telefon = document.getElementById("telefon");
    
        reImePrezime = /^[A-Z]{1}[a-z]+(\s[A-Z]{1}[a-z]+)+$/;
        reEmail = /^[a-z]+\.[a-z]+\.([1-9][0-9]{0,3})\.(1[0-8])\@gmail\.com$/;
        reTelefon = /^([+381]\0)6\d{8}$/;
    
        nizGreske = ["*Ime i prezime nisu u ispravnom formatu", "*Email nije u ispravnom formatu","*Broj telefona nije unet u ispravnom formatu"];
        nizOK = [];
        
        //provera imena i prezimena
    
        if(imePrezime.value==""){
            document.getElementById("imePrezime").setAttribute("class","greska");
            document.getElementById("imePrezimeGreska").innerHTML="<p class='ispisGreska'>*Morate popuniti ovo polje</p>";
        }
        else if(!reImePrezime.test(imePrezime.value)){
            document.getElementById("imePrezime").setAttribute("class","greska");
            document.getElementById("imePrezimeGreska").innerHTML="<p class='ispisGreska'>"+nizGreske[0]+"</p>";
        }
        else{
            nizOK.push(imePrezime.value);
        }
    
        //provera maila
    
        if(mail.value==""){
            document.getElementById("mail").setAttribute("class","greska");
            document.getElementById("mailGreska").innerHTML="<p class='ispisGreska'>*Morate popuniti ovo polje</p>";
        }
        else if(!reEmail.test(mail.value)){
            document.getElementById("mail").setAttribute("class","greska");
            document.getElementById("mailGreska").innerHTML="<p class='ispisGreska'>"+nizGreske[1]+"</p>";
        }
        else{
            nizOK.push(mail.value);
        }
    
    }
    
    
    var nekiObjekat = {
        ime: "Ime",
        prezime: "Prezime",
        godina: 123,
        gay: true,
        kakoSeZovem: function () {
            return `${this.ime} ${this.prezime}`;
        }
    }
    
    nekiObjekat.kakoSeZovem();

    */
    
    