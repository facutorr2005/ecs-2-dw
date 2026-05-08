<?php

date_default_timezone_set('America/Argentina/Buenos_Aires');
$date = date("y-m-d H:i:s");

function aplicarDescuento($precio, $porcentaje){
    $descuento = $precio * ($porcentaje/100);
    $precioFinal = $precio - $descuento;
    return $precioFinal;
}

$nombreProducto = $_POST['nombreDelProducto'];

$nombreSinEspacio = trim($nombreProducto);

$nombreMinusculas = strtolower($nombreSinEspacio);

$descuento = aplicarDescuento($_POST['precio'], $_POST['descuento']);

$mensaje = $date . " - Producto: " . $nombreMinusculas . " - Total: " . $descuento . "\n";

$archivo = fopen("ofertas.txt", "a");

if($archivo){
    fwrite($archivo, $mensaje);
    fclose($archivo);
}
echo "Se Guardo el Producto " . '<br>';
echo '<a href="index.html"> Volver al Formulario </a>';

