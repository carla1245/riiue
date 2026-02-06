<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .menu-vertical{

    width: 250px; /* Define uma largura fixa para o menu */
    position: absolute; /* Define o posicionamento absoluto */
    left: 0; /* Alinha o menu à esquerda */
    top: 0; /* Fixa no topo da página */
    list-style: none; /* Remove as bolinhas */
    padding: 0; /* Remove o espaçamento padrão */

}

.dropdown-vertical a {
text-decoration: none;
}
.dropdown-vertical [data-toggle="dropdown"] {

position: 
relative;
display:block;
color:#ffffff;
background-color: #00BAC1;
transition:0.6s; 
margin-bottom:3px; 
border-radius:6px; 
padding: 10px;

}

.dropdown-vertical [data-toggle="dropdown"]:hover {

background: #4C4C4C;

}

.dropdown-vertical .icon-arrow {

position: absolute;
display: block;
font-size: 1.2em;
color: #10797d;
top: 7px;
right: 10px;

}

.dropdown-vertical .icon-arrow.open {

color:#fff; 
-moz-transform: rotate(-90deg);
-ms-transform: rotate(-90deg);
-webkit-transform: rotate(-90deg);
transform: rotate(-90deg);
-moz-transition: -moz-transform 0.3s;
-o-transition: -o-transform 0.3s;
-webkit-transition: -webkit-transform 0.3s;
transition: transform 0.3s;

}

.dropdown-vertical .icon-arrow.close {

color: #10797d;
-moz-transform: rotate(0deg);
-ms-transform: rotate(0deg);
-webkit-transform: rotate(0deg);
transform: rotate(0deg);
-moz-transition: -moz-transform 0.6s;
-o-transition: -o-transform 0.6s;
-webkit-transition: -webkit-transform 0.6s;
transition: transform 0.6s;

}

.dropdown-vertical .icon-arrow:before {

content: '+';

}

.dropdown-vertical .sub-menu {

max-height: 0;
overflow: hidden;
list-style: none;
padding: 0;
margin: 0;

}

.dropdown-vertical .sub-menu li {

padding: 0;

}

.dropdown-vertical .sub-menu li a {

display: block;
color: #6f6f6f;
background: #EEE;
transition:0.6s; 
border-radius:6px;
margin-bottom:3px; 
padding: 10px 10px;

}

.dropdown-vertical .sub-menu li a:hover {

background: #DFDFDF;
color:#000000; 

}

.dropdown-vertical .show, .dropdown .hide {

-moz-transform-origin: 50% 0%;
-ms-transform-origin: 50% 0%;
-webkit-transform-origin: 50% 0%;
transform-origin: 50% 0%;

}

.dropdown-vertical .show {

display: block;
max-height: 9999px;
-moz-transform: scaleY(1);
-ms-transform: scaleY(1);
-webkit-transform: scaleY(1);
transform: scaleY(1);
animation: showAnimation 0.5s ease-in-out;
-moz-animation: showAnimation 0.5s ease-in-out;
-webkit-animation: showAnimation 0.5s ease-in-out;
-moz-transition: max-height 1s ease-in-out;
-o-transition: max-height 1s ease-in-out;
-webkit-transition: max-height 1s ease-in-out;
transition: max-height 1s ease-in-out;

}

.dropdown-vertical .hide {

max-height: 0;
-moz-transform: scaleY(0);
-ms-transform: scaleY(0);
-webkit-transform: scaleY(0);
transform: scaleY(0);
animation: hideAnimation 0.4s ease-out;
-moz-animation: hideAnimation 0.4s ease-out;
-webkit-animation: hideAnimation 0.4s ease-out;
-moz-transition: max-height 0.6s ease-out;
-o-transition: max-height 0.6s ease-out;
-webkit-transition: max-height 0.6s ease-out;
transition: max-height 0.6s ease-out;

}

@keyframes showAnimation {
0% {
 -moz-transform: scaleY(0.1);
 -ms-transform: scaleY(0.1);
 -webkit-transform: scaleY(0.1);
 transform: scaleY(0.1);
}
40% {
 -moz-transform: scaleY(1.04);
 -ms-transform: scaleY(1.04);
 -webkit-transform: scaleY(1.04);
 transform: scaleY(1.04);
}
60% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.04);
 -ms-transform: scaleY(1.04);
 -webkit-transform: scaleY(1.04);
 transform: scaleY(1.04);
}
100% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.02);
 -ms-transform: scaleY(1.02);
 -webkit-transform: scaleY(1.02);
 transform: scaleY(1.02);
}
100% {
 -moz-transform: scaleY(1);
 -ms-transform: scaleY(1);
 -webkit-transform: scaleY(1);
 transform: scaleY(1);
}
}
@-moz-keyframes showAnimation {
0% {
 -moz-transform: scaleY(0.1);
 -ms-transform: scaleY(0.1);
 -webkit-transform: scaleY(0.1);
 transform: scaleY(0.1);
}
40% {
 -moz-transform: scaleY(1.04);
 -ms-transform: scaleY(1.04);
 -webkit-transform: scaleY(1.04);
 transform: scaleY(1.04);
}
60% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.04);
 -ms-transform: scaleY(1.04);
 -webkit-transform: scaleY(1.04);
 transform: scaleY(1.04);
}
100% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.02);
 -ms-transform: scaleY(1.02);
 -webkit-transform: scaleY(1.02);
 transform: scaleY(1.02);
}
100% {
 -moz-transform: scaleY(1);
 -ms-transform: scaleY(1);
 -webkit-transform: scaleY(1);
 transform: scaleY(1);
}
}
@-webkit-keyframes showAnimation {
0% {
 -moz-transform: scaleY(0.1);
 -ms-transform: scaleY(0.1);
 -webkit-transform: scaleY(0.1);
 transform: scaleY(0.1);
}
40% {
 -moz-transform: scaleY(1.04);
 -ms-transform: scaleY(1.04);
 -webkit-transform: scaleY(1.04);
 transform: scaleY(1.04);
}
60% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.04);
 -ms-transform: scaleY(1.04);
 -webkit-transform: scaleY(1.04);
 transform: scaleY(1.04);
}
100% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.02);
 -ms-transform: scaleY(1.02);
 -webkit-transform: scaleY(1.02);
 transform: scaleY(1.02);
}
100% {
 -moz-transform: scaleY(1);
 -ms-transform: scaleY(1);
 -webkit-transform: scaleY(1);
 transform: scaleY(1);
}
}
@keyframes hideAnimation {
0% {
 -moz-transform: scaleY(1);
 -ms-transform: scaleY(1);
 -webkit-transform: scaleY(1);
 transform: scaleY(1);
}
60% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.02);
 -ms-transform: scaleY(1.02);
 -webkit-transform: scaleY(1.02);
 transform: scaleY(1.02);
}
100% {
 -moz-transform: scaleY(0);
 -ms-transform: scaleY(0);
 -webkit-transform: scaleY(0);
 transform: scaleY(0);
}
}
@-moz-keyframes hideAnimation {
0% {
 -moz-transform: scaleY(1);
 -ms-transform: scaleY(1);
 -webkit-transform: scaleY(1);
 transform: scaleY(1);
}
60% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.02);
 -ms-transform: scaleY(1.02);
 -webkit-transform: scaleY(1.02);
 transform: scaleY(1.02);
}
100% {
 -moz-transform: scaleY(0);
 -ms-transform: scaleY(0);
 -webkit-transform: scaleY(0);
 transform: scaleY(0);
}
}
@-webkit-keyframes hideAnimation {
0% {
 -moz-transform: scaleY(1);
 -ms-transform: scaleY(1);
 -webkit-transform: scaleY(1);
 transform: scaleY(1);
}
60% {
 -moz-transform: scaleY(0.98);
 -ms-transform: scaleY(0.98);
 -webkit-transform: scaleY(0.98);
 transform: scaleY(0.98);
}
80% {
 -moz-transform: scaleY(1.02);
 -ms-transform: scaleY(1.02);
 -webkit-transform: scaleY(1.02);
 transform: scaleY(1.02);
}
100% {
 -moz-transform: scaleY(0);
 -ms-transform: scaleY(0);
 -webkit-transform: scaleY(0);
 transform: scaleY(0);
}
}

/*Responsivo*/
/*960PX BREAKPOINT*/
@media (min-width:60em){

 .menu-vertical{ width:30%; }

}
    </style>
</head>
<body>
    


    <ul class="menu-vertical">

        <li class="dropdown-vertical">
          
          <a href="#" data-toggle="dropdown">Teste1 <i class="icon-arrow"></i></a>
          <ul class="sub-menu">
            
            <li><a href="#" title="Html5">A</a></li>
            <li><a href="#" title="Css3">B</a></li>
           
          
          </ul>
    
        </li>
        
        <li class="dropdown-vertical">
          
          <a href="#" data-toggle="dropdown">Teste2<i class="icon-arrow"></i></a>
          <ul class="sub-menu">
            <li><a href="#">A</a></li>
            <li><a href="#">B</a></li>
            
          </ul>
    
        </li>
    
    </ul><!--Fecha Menu-->
    <script src="js/jquery.js"></script>
<script>

//Menu Dropdown Vertical
 var dropdown = document.querySelectorAll('.dropdown-vertical');
 var dropdownArray = Array.prototype.slice.call(dropdown,0);
 dropdownArray.forEach(function(el){
  var button = el.querySelector('a[data-toggle="dropdown"]'),
    menu = el.querySelector('.sub-menu'),
    arrow = button.querySelector('i.icon-arrow');

  button.onclick = function(event) {
   if(!menu.hasClass('show')) {
    menu.classList.add('show');
    menu.classList.remove('hide');
    arrow.classList.add('open');
    arrow.classList.remove('close');
    event.preventDefault();
   }
   else {
    menu.classList.remove('show');
    menu.classList.add('hide');
    arrow.classList.remove('open');
    arrow.classList.add('close');
    event.preventDefault();
   }
  };
 })

 Element.prototype.hasClass = function(className) {
     return this.className && new RegExp("(^|\\s)" + className + "(\\s|$)").test(this.className);
 };

</script>
</body>
</html>
