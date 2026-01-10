$(document).ready(function(){
    //Taster dodatno
    $("#dodatno").hide();
    $("#taster").click(function(){
        if($("#dodatno").is(":visible")){
        $("#dodatno").slideUp();
        $(this).val("Pogledajte više");
        }
        else {$("#dodatno").slideDown();
        $(this).val("Pogledajte manje");
        }
    })
    
    //Dinamicko ispisivanje sadrzaja pocetne strane
    $('#uvod p').text('Ukoliko želite da se osećate i izgledate prelepo - na pravom ste mestu! Online prodavnica MAKE UP COMI ima sve što vam je za to potrebno. ');
    $("#oProizvodima p").html
    ('<p>Za svoje mušterije biram samo najbolje, od takozvane high-end (skuplje i profesionalne) do drogerijske šminke. Tu su Huda beauty poznata po zaslepljujuće blistavim shimmerastim senkama, Too faced - senke neprikoslovene teksture i postojanosti, Urban Decay sa svojim ultra mat tečni puder sa perfektnom pokrivnom moći kao i nyx, pristupačnija verzija profesionalne šminke sa svojim širokim dijapazonom boja - od pudera, preko senki, glitera, baza za senku i pigmenata, do ajlajnera. Od drogerijske šminke tu su moji all-time favoriti - Golden rose kao zaštitno lice tečnog ajlajnera (odobren i od strane naših najpoznatijih šminkera i blogera), essence cosmetics-ovi full-coverage tečni korektor, rumenilo i maskara i nezamenljiva catrice cosmetics baza za puder, ali i mnogo, mnogo drugih.</p>');

    //Jezicak koji vodi na vrh pocetne stranice

    if(document.getElementById("skrolGore")){
    window.onscroll = function() {idiNaVrh()};

    function idiNaVrh() {
    if (document.documentElement.scrollTop > 100)
        document.getElementById("skrolGore").style.display = "block";
    else 
        document.getElementById("skrolGore").style.display = "none";


    $("#skrolGore").click(function(){
        document.documentElement.scrollTop = 0; 
        });
    }}

    $("#mailInput").change(function(){
        proveriMail($("#mailInput").val())
    });

    $("#passwordInput").change(function() {
        let validate = validatePassword($("#passwordInput").val())
        if(!validate) {
            $("#passwordGreska").html("Neispravna lozinka!")
        } else {
            $("#passwordGreska").html("")

        }
    })
    
    function proveriMail(email) {
        $.ajax({
            url: 'php/checkEmail.php?email='+email,
            method: 'GET',
            success: function () {
                console.log("SUCCESS")
                $("#mailGreska").html('Email je zauzet!');
            },
            error: function (err) {
                let validation = validateEmail(email);
                if(!validation) {
                $("#mailGreska").html('Neispravan email!');
                } else {
                $("#mailGreska").html('');
                }
            }
          })
    }

    function validateEmail(email) {
        var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(String(email).toLowerCase());
    }

    function validatePassword(password) {
        var re = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{4,}$/;
        return re.test(password);
    }
});