var btnMenu = document.getElementById("btn_menu");
var nav = document.getElementById("nav");
const menu_link = document.querySelectorAll(".menu_link");

//Modal Imagen
var close = document.getElementsByClassName("close")[0];
var modal = document.getElementById("myModal");
var modalImg = document.getElementById("img01");
const img_ofertas = document.querySelectorAll(".img_card_round");

//const subMenuBtn = document.querySelectorAll('.submenu');
//var menu_list = document.getElementsByClassName('menu_list')

btnMenu.addEventListener("click", function () {
  nav.classList.toggle("mostrar");
});

$(document).on("click", function (e) {
  var container = $(".menu_list");

  if (!container.is(e.target) && container.has(e.target).length === 0) {
    //Se ha pulsado en cualquier lado fuera de los elementos contenidos en la variable container
    $(".menu_list").slideUp();
    // $(".menu_list").hide();
  }
});

$(".submenu").click(function () {
  // if (window.innerWidth < 900){
  $(this).children("ul").slideToggle();

  // }
});

$(".list_link").click(function () {
  $(".menu_list").slideUp();
});

$("ul").click(function (p) {
  p.stopPropagation();
});

//const slider = document.querySelector('#slider');
//let sliderSection = document.querySelectorAll('.slider_section');
//let sliderSectionLast = sliderSection[sliderSection.length -1];

//const btn_right = document.querySelector('#slider_btn_right');
//const btn_left = document.querySelector('#slider_btn_left');

var slider = $("#slider");
var siguiente = $("#slider_btn_right");
var anterior = $("#slider_btn_left");

//Mover ultima imagen al primer lugar
$("#slider .slider_section:last").insertBefore("#slider .slider_section:first");

//Mover la primera imagen con un margen de -100%
slider.css("margin-left", "-" + 100 + "%");

function moverD() {
  slider.animate(
    {
      marginLeft: "-" + 200 + "%",
    },
    700,
    function () {
      $("#slider .slider_section:first").insertAfter(
        "#slider .slider_section:last"
      );
      slider.css("margin-left", "-" + 100 + "%");
    }
  );
}

function moverI() {
  slider.animate(
    {
      marginLeft: 0,
    },
    700,
    function () {
      $("#slider .slider_section:last").insertBefore(
        "#slider .slider_section:first"
      );
      slider.css("margin-left", "-" + 100 + "%");
    }
  );
}

siguiente.on("click", function () {
  moverD();
});

anterior.on("click", function () {
  moverI();
});

// close.onclick = function() {
//   modal.style.display = "none";
// }

// const cuandoSeHaceClick = function (evento) {
//     // Recuerda, this es el elemento
//     modal.style.display = "block";
//     modalImg.src = this.src;
// }

// modal.onclick = function() {
//   modal.style.display = "none";
// }

// modalImg.onclick = function() {
//   modal.style.display = "none";
// }

// img_ofertas.forEach(boton => {
//     boton.addEventListener("click", cuandoSeHaceClick);
// });

function autoPlay() {
  interval = setInterval(function () {
    moverD();
  }, 8000);
}

autoPlay();
