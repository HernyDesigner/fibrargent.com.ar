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
	
/*----------------------------------------------------*/
/*----------------------------------------------------*/
	


/*------------------------------------------------------------*/
/*------------------------------------------------------------*/

#esencia {
	width:417px;
	height:225px;
	list-style:none;
	margin:0;
	padding-top:48px;
	float:left;
	margin-top: 0px;
	margin-left: 0px;
}

#esencia a {
background:url(imagenes/suamir-esencia.jpg) no-repeat scroll top left;
display:block;
height:225px;
position:relative;
}

#esencia a.home {
width:417px;
}

#esencia a span {
background:url(imagenes/suamir-esencia.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#esencia a.home span {
background-position:0px -225px;
}

#esencia a span:hover {
cursor:pointer;
}

/*------------------------------------------------------------*/
/*------------------------------------------------------------*/

#dubella {
	width:417px;
	height:225px;
	list-style:none;
	margin:0;
	padding-top:48px;
	float:left;
}

#dubella a {
background:url(imagenes/dubella.jpg) no-repeat scroll top left;
display:block;
height:225px;
position:relative;
}

#dubella a.home {
width:417px;
}

#dubella a span {
background:url(imagenes/dubella.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#dubella a.home span {
background-position:0px -225px;
}

#dubella a span:hover {
cursor:pointer;
}

/*------------------------------------------------------------*/
/*------------------------------------------------------------*/

#duvetina {
	width:235px;
	height:225px;
	list-style:none;
	margin:0;
	padding:0;
	float:left;
}

#duvetina a {
background:url(imagenes/duvetina.jpg) no-repeat scroll top left;
display:block;
height:225px;
position:relative;
}

#duvetina a.home {
width:235px;
}

#duvetina a span {
background:url(imagenes/duvetina.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#duvetina a.home span {
background-position:0px -225px;
}

#duvetina a span:hover {
cursor:pointer;
}

/*------------------------------------------------------------*/
/*------------------------------------------------------------*/

#cherie {
	width:392px;
	height:225px;
	list-style:none;
	margin:0;
	padding:0;
	float:left;
}

#cherie a {
background:url(imagenes/cherie.jpg) no-repeat scroll top left;
display:block;
height:225px;
position:relative;
}

#cherie a.home {
width:392px;
}

#cherie a span {
background:url(imagenes/cherie.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#cherie a.home span {
background-position:0px -225px;
}

#cherie a span:hover {
cursor:pointer;
}

/*------------------------------------------------------------*/
/*------------------------------------------------------------*/

#prot_suamir {
	width:207px;
	height:225px;
	list-style:none;
	margin:0;
	padding:0;
	float:left;
}

#prot_suamir a {
background:url(imagenes/prot.suamir.jpg) no-repeat scroll top left;
display:block;
height:225px;
position:relative;
}

#prot_suamir a.home {
width:207px;
}

#prot_suamir a span {
background:url(imagenes/prot.suamir.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#prot_suamir a.home span {
background-position:0px -225px;
}

#prot_suamir a span:hover {
cursor:pointer;
}
</style>

</head>


<body>
<?php include_once("analyticstracking.php") ?>
<div id="cuerpo_principal_inicio">



<?php
include("head_menu.php");
?>


<div id="contenedor_inicio">
<div id="esencia">
		<a href="suamir.php" title="Esencia" class="home"><span></span></a>
	</div>

<div id="dubella">
	  <a href="dubella.php" title="Dubella" class="home"><span></span></a>
	</div>
    
<div id="duvetina">
	  <a href="duvetina.php" title="Duvetina" class="home"><span></span></a>
	</div>
    
<div id="cherie">
	  <a href="cherie.php" title="Cherie" class="home"><span></span></a>
	</div>
    
<div id="prot_suamir">
	  <a href="prot_suamir.php" title="Protector Suamir" class="home"><span></span></a>
	</div>

</div><!--termina contenedor_inicio -->

</div><!--termina cuerpo principal -->
<?php
    include("pie.php");
?>