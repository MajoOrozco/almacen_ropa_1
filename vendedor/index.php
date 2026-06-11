<?php
session_start();
//el control de acceso 
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'empleado') {
    header('Location:../index.php');
    exit();
}

include '../templates/header.php';
?>


<h1 class="mt-5">Interfaz de vendedor</h1>
<h3 class="mt-3">Bienvenido a DentalCloud  <strong><?php echo $_SESSION['nombre']; ?></strong>. </h3>

<?php
include '../templates/footer.php';
?>
