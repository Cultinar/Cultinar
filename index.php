<?php


if(isset($_REQUEST['contenido']))
	$contenidoSolicitado = 'contenidos/'.$_REQUEST['contenido'].'.html';
else
	$contenidoSolicitado = 'contenidos/contenido.html';
print'
<!DOCTYPE html>
<meta charset="utf-8">
<html lang="es">
<head>
<meta charset="iso-8859-1">
<meta name="description" content="Ejemplo de HTML5">
<meta name="keywords" content="HTML5, CSS3, JavaScript">
<title>Rutas de Málaga </title>
<link rel="stylesheet" href="estilos-plantilla.css">
</head>
<body>
';

print file_get_contents("cabecera.html");
print file_get_contents("menu.html");
//print '<section id="seccion"><article id="ar">';
print file_get_contents($contenidoSolicitado);
print file_get_contents("pie.html");

print'</body>
</html>';
?>