<?php
// Esto es como CONECTARSE 
$conexion = new mysqli("localhost", "root", "", "seguros");

// Obtener los datos que escribiste en el formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$dni = $_POST['dni'];
$departamento = $_POST['departamento'];
$telefono = $_POST['telefono'];


// Así agregas registros a la base de datos, hazlo desde html
$sql = "INSERT INTO empleados (nombre, apellido, dni, departamento, telefono)
        VALUES ('$nombre', '$apellido', '$dni', '$departamento', '$telefono')";
// OPCIONAL verifica si se conecta
if ($conexion->query($sql) === TRUE) {
    echo " Usuario guardado correctamente";
} else {
    echo " Error: No se pudo guardar";
}
?>