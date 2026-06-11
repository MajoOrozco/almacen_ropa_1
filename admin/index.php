<?php
session_start();

//el control de acceso 
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location:../index.php');
    exit();
}




include '../templates/header.php';
?>

<h1 class="mt-5">Interfaz de administrador</h1>
<h3 class="mt-3">Bienvenido al sistema Doc <strong><?php echo $_SESSION['nombre']; ?></strong>. </h3>

<?php
include '../templates/footer.php';
?>
