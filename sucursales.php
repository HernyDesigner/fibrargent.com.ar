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
		<div class="sucursales-table-head">
			<table cellspacing="0" cellpadding="0" align="center" width="100%">
				<tr><td><b>RAZÓN SOCIAL</b></td><td><b>DOMICILIO</b></td><td><b>TELÉFONO</b></td></tr>
			</table>
			<hr>
		</div>		
		<div class="sucursales-table">
		<table cellspacing="0" cellpadding="0" align="center" width="100%">
			<tr><td>Berlinsky Jagai</td><td>	Av. Patricios 554 <!--<a href="https://goo.gl/maps/nMDTrmKphC32" target="
				_blank" class="ver-mapa-boton">mapa</a>--></td><td>4302-3939 4302-4164</td></tr>
			<tr><td>Musacchio L y Vaccaro S</td><td> Av. Gral. Mosconi 2891</td><td>4571-1922</td></tr>
			<tr><td>Galante María Elena</td><td>	Ramón L. Falcón 7068</td><td>4642-9680</td></tr>
			<tr><td>Gallotti, Facundo Nicolas</td><td> Belgrano 2919</td><td>&nbsp</td></tr>
			<tr><td>Serebrenik Liliana Delia </<td><td>Av. Fco. Beiró 5240</td><td>4568-2023</td></tr>
			<tr><td>Oundjian Martín</td><td>	Av. Alvarez Jonte 4800</td><td>4566-7928</td></tr>
			<tr><td>Prats, Eduardo</td><td>	Av. Belgrano 2933</td><td>4956-1595 / 4931-1103</td></tr>
			<tr><td>Tietz Rodolfo Emilio</td><td>	Av. Belgrano 3078</td><td>4956-1119</td></tr>
			<tr><td>Schvatzman Ana Maria</td><td> Pte Peron 2336</td><td>49517007</td></tr>
			<tr><td>Belvis Jorge Geronimo</td><td> Av. Fco. Lacroze 2483</td><td>4771-2655/4778-7158</td></tr>
			<tr><td>Scaramal Jorge y Omar S.H.</td><td>	Av. Belgrano 2890</td><td>4931-4548</td></tr>
			<tr><td>Crudo Alejandro</td><td>	Piedrabuena 4883						</td><td>4638.3151</td></tr>
			<tr><td>Peiser Diseños Exclusivos SRL</td><td>	Costas 253				</td><td>4953-0869</td></tr>
			<tr><td>Cuesta, Alejandro Esteban</td><td>	Av. Beiro 3218				</td><td>011-445047912/1550530200</td></tr>
			<tr><td>Garibaldi Marcelo</td><td>	J. B. Alberdi 2300					</td><td>011-46128064</td></tr>
			<tr><td>Chenlo L. y Santoyanni G. S.H.</td><td>	Tucuman 1766			</td><td>43725606</td></tr>
			<tr><td>La llama perfecta S.A.</td><td>	Lope de Vega 1580				</td><td>4567-2025</td></tr>
			<tr><td>Onirico S.R.L.</td><td>	Belgrano 2080							</td><td>49424905</td></tr>
			<tr><td>Vijnovsky, Marcelo</td><td>	San Juan 3123						</td><td>011-49576611</td></tr>
			<tr><td>Biman,Bernardo Luis</td><td>	Av. Beiro 3331						</td><td>011-45028799</td></tr>
			<tr><td>Meles, Roberto Daniel</td><td>	Almafuerte 856					</td><td>49115479</td></tr>
			<tr><td>Faratti S.R.L.</td><td>	Guamini 2359							</td><td>&nbsp</td></tr>
			<tr><td>Meles, Ezequiel Francisco</td><td>	AV. Garay 2601 esq Jujuy	</td><td>49413725</td></tr>
			<tr><td>Barraza, Silvio Ernan</td><td>	Beiro 5370						</td><td>45682023</td></tr>
			<tr><td>Prats, María Sol</td><td>	Av. San Juan 2899					</td><td>011 43083563</td></tr>
			<tr><td>Olivera, Guillermo Javier</td><td>	Alfredo Colmo 3970			</td><td>01140815279</td></tr>
			<tr><td>Perez Serbo, Andrés Damián</td><td>	Boedo 912					</td><td>011-49325185</td></tr>
			<tr><td>Dulces Sueños SRL</td><td>	Paraguay 2502						</td><td>011-66135062</td></tr>
		</table>
		<br>
		<h2>La Plata y alrededores</h2>
		<hr>
		<table cellspacing="0" cellpadding="0" align="center" width="100%">
<tr><td>Antonutti, Guillermo Montevideo esq. 22 Nº 2001 				</td><td>Berisso 			</td><td>			0221-4614267</td></tr>
<tr><td>Artunian, Claudio Alberto 	Calle 12 Nº 1411 					</td><td>La Plata 		</td><td>				221 647 9519</td></tr>
<tr><td>Bed Collection S.A. 	Calle 44 Nº 650 esq 8 					</td><td>La Plata			</td><td>		 	0221-154634399</td></tr>
<tr><td>Bielsa Luis Alberto 	Diagonal 80 N° 900 esq. 4 				</td><td>La Plata 		</td><td>				0221-421-2104</td></tr>
<tr><td>Cecapolli Analía Verónica 	Diagonal 73 N°224/26 				</td><td>La Plata 		</td><td>				(0221)422-0729  221-483-9159</td></tr>
<tr><td>Don Juan SRL 	Calle 12 N° 1440 entre 61 y 62 					</td><td>La Plata 		</td><td>								</td></tr>
<tr><td>El Nogal de Lucas Nestor E. 	Calle 60 N° 2631 				</td><td>Los Hornos	</td><td>				 	0221-4504933</td></tr>
<tr><td>Espacio Horizontal S.A. 	Calle 12 N°1500 Esq.63 				</td><td>La Plata 		</td><td>				0221-451-9019</td></tr>
<tr><td>Farassi Ana 	42 entre 1y 2 Nº 323 							</td><td>La Plata 		</td><td>								</td></tr>
<tr><td>Franceschini Renato 	10 y 161							 	</td><td>Berisso 			</td><td>			0221.4611778</td></tr>
<tr><td>Garcia, Marisol Beatriz 	Montevideo esq. 36				 	</td><td>Berisso 			</td><td>			0221-4621530</td></tr>
<tr><td>Goncalves De Sousa Eduardo 	Cno. Gral. Belgrano Km. 15 			</td><td>Villa Elisa</td><td>					 	0221-871014</td></tr>
<tr><td>Ledesma Mario 	Ortiz y Rosas 84							 	</td><td>Ensenada 		</td><td>				0221-461315</td></tr>
<tr><td>Lucas Alberto 	Calle 80 Nº 562  e/ 6 y 7 						</td><td>La Plata 		</td><td>							</td></tr>
<tr><td>Lucas Sergio Daniel 	Calle 137 Nº 1777 e/68 y 69 			</td><td>La Plata			</td><td>		 	0221 - 450-4961</td></tr>
<tr><td>Mari, Juan Ignacio 	Calle 66 nº 2295 e/140 y 141 				</td><td>La Plata			</td><td>		 	0221-4561513/5653784</td></tr>
<tr><td>Marin, Miguel Angel 	12 Nº 1421 e/61 y 62 					</td><td>La Plata			</td><td>		 	0221-4532121</td></tr>
<tr><td>Mastorakis, Jorge 	12 Nº 1402 esq. 61 							</td><td>La Plata 		</td><td>				0221-4519061</td></tr>
<tr><td>Neuendorf, Claudia 	Av. 72 Nº 813 e/11 y 12 					</td><td>La Plata			</td><td>		 	0221-4538271</td></tr>
<tr><td>Novoa Hnos. 	Calle 12 n°1436 								</td><td>La Plata 		</td><td>				0221-4520844</td></tr>
<tr><td>Olivetti Maria Fernanda 	44 Esq. 199 Nº 51				 	</td><td>Olmos 					</td><td>		0221-4961240</td></tr>
<tr><td>Orbe Adrian Oscar 	19 Nº 13 e/32 y 33 							</td><td>La Plata			</td><td>	 		0221-155951694 / 4861462</td></tr>
<tr><td>Pacchialat Ximena y Paula S.H. 	Mejico 285 						</td><td>Ensenada 		</td><td>				0221-4691715</td></tr>
<tr><td>Padron Juan Carlos 	Diag. 79 n° 59  ent.119 y 120			 	</td><td>La Plata 		</td><td>				0221-4827213</td></tr>
<tr><td>Padron Juan Carlos 	Diag. 79 n° 59  ent.119 y 120 				</td><td>La Plata			</td><td>		 	0221-4827213</td></tr>
<tr><td>Raposo, Leandro Gastón 	C Centenario N 156E/473 bis y 			</td><td>La Plata 		</td><td>								</td></tr>
<tr><td>Rojo, Olga Mabel 	Av. 13 Nª 58 entre 33 y 34 					</td><td>La Plata			</td><td>		 	0221 - 4233970</td></tr>
<tr><td>Rota Maria Antonia 	Calle 65 N° 1679 entre 28/29 				</td><td>La Plata			</td><td>		 	0221 - 4525574</td></tr>
<tr><td>Sarasola, Carlos Ignacio 	Calle 12 N° 1451 esq 62 			</td><td>La Plata			</td><td>		 	0221 - 4511116</td></tr>
<tr><td>Semacendi Jorge 	Av. 12 esq.60 								</td><td>La Plata			</td><td>		 	0221-4524184</td></tr>
<tr><td>Semacendi, Facundo 	Calle 57 Nº 870 E/12 y 13 					</td><td>La Plata			</td><td>		 	0221-4275130</td></tr>
<tr><td>Tomas y Compania 	Calle 8 N°707 								</td><td>La Plata			</td><td>		 	0221-4241118</td></tr>
<tr><td>Tomas y Compania 	Calle 12 N° 1308 entre 59/60 				</td><td>La Plata			</td><td>		 	0221-4241118</td></tr>
</table>
</div>
	</div><!--termina contenedor_inicio -->
</div><!--termina cuerpo principal -->
<?php
    include("pie.php");
?>