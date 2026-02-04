<?php
  include("head.php");
?> 
		
    <style>
    <!--

body {
	background-color: #020241;
	background-image: url(imagenes/fondo4.jpg);
	background-repeat: no-repeat;
	background-position: center top;
	}	

#cuerpo_principal_inicio {
	height: 528px;
	width: 951px;
	background-repeat: no-repeat;
	margin: 0 auto;
	}
#contenedor_inicio{
	position: relative;
	width: 834px;
	height: 475px;
	z-index: 1;
	margin: 0 auto;
	}
	
/*---------------------------------------------------------*/
/*---------------------------------------------------------*/
#cherie_logo {
	height: 169px;
	width: 100%;
	background-image: url(imagenes/cherie_logo.jpg);
	background-repeat: no-repeat;
	background-position: center bottom;
	padding-top: 60px;
	clear: both;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 18px;
	margin-left: 0px;
}
/*---------------------------------------------------------*/
#cherie_eternelle {
	background-image: url(imagenes/cherie_eternelle.jpg);
	float: left;
	height: 250px;
	width: 276px;
}

#cherie_eternelle a {
background:url(imagenes/cherie_eternelle.jpg) no-repeat scroll top left;
display:block;
height:250px;
position:relative;
}

#cherie_eternelle a.home {
width:276px;
}

#cherie_eternelle a span {
background:url(imagenes/cherie_eternelle.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#cherie_eternelle a.home span {
background-position:0px -250px;
}

#cherie_eternelle a span:hover {
cursor:pointer;
}

/*---------------------------------------------------------*/
#cherie_naturelle {
	background-image: url(imagenes/cherie_naturelle.jpg);
	float: left;
	height: 250px;
	width: 276px;
}

#cherie_naturelle a {
background:url(imagenes/cherie_naturelle.jpg) no-repeat scroll top left;
display:block;
height:250px;
position:relative;
}

#cherie_naturelle a.home {
width:276px;
}

#cherie_naturelle a span {
background:url(imagenes/cherie_naturelle.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#cherie_naturelle a.home span {
background-position:0px -250px;
}

#cherie_naturelle a span:hover {
cursor:pointer;
}

/*-----------------------------------------------------*/
/*-----------------------------------------------------*/

#cherie_capullos {
	float: left;
	height: 250px;
	width: 276px;
	background-image: url(imagenes/cherie_capullos.jpg);
}

#cherie_capullos a {
background:url(imagenes/cherie_capullos.jpg) no-repeat scroll top left;
display:block;
height:250px;
position:relative;
}

#cherie_capullos a.home {
width:276px;
}

#cherie_capullos a span {
background:url(imagenes/cherie_capullos.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#cherie_capullos a.home span {
background-position:0px -250px;
}

#cherie_capullos a span:hover {
cursor:pointer;
}

-->
	</style>

</head>


<body>
<?php include_once("analyticstracking.php") ?>
<div id="cuerpo_principal_inicio">



<?php
include("head_menu.php");
?>


<div id="contenedor_inicio">

<div id="cherie_logo"></div>
<div id="cherie_eternelle"><a href="eternelle.php" title="Eternelle" class="home"><span></span></a></div>
<div id="cherie_naturelle"><a href="naturelle.php" title="Naturelle" class="home"><span></span></a></div>
<div id="cherie_capullos"><a href="capullos.php" title="Capullos" class="home"><span></span></a></div>
</div><!--termina contenedor_inicio -->

</div><!--termina cuerpo principal -->
<?php
    include("pie.php");
?>