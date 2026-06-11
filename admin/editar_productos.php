<?php

//permiso de coexion a la base de datos
require '../config/db.php';
session_start();

//el control de acceso 
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location:../index.php');
    exit();
}

//obtener el id del producto actual 
if(!isset($_GET['id'])) {
    header('Location: productos.php');
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM `productos` WHERE id = ?"); 
$stmt->execute([$id]);
$producto = $stmt->fetch();

//procesamiento de la actualizacion
if(isset($_POST['Actualizar'])){ 

    $nombre = $_POST['Nombre'];
    $precio = $_POST['Precio'];
    $stock = $_POST['Stock'];
    $imagen_nombre = $_POST['imagen_actual'];

    //si se ha seleccionado otra imagen
    if(!empty($_FILES['imagen']['name'])) {
       if(file_exists("../uploads/" . $_POST['imagen_actual'])) {
           unlink("../uploads/" . $_POST['imagen_actual']);
       }
        $imagen_nombre = $_FILES['imagen']['name'];
        $ruta_temporal = $_FILES['imagen']['tmp_name']; 
        move_uploaded_file($ruta_temporal, "../uploads/" . $imagen_nombre);
    }

    $sql = "UPDATE `productos` SET nombre = ?, precio = ?, stock = ?, imagen = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $precio, $stock, $imagen_nombre , $id]);

    

    //redireccionar a la pagina de productos
    header('Location: productos.php');
    exit();
}

    

include '../templates/header.php';
?>

<H2 class="mt-3 text-center">Editar Producto</H2>
<div class="card">
    <div class="card-header"></div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            <input
                    type="hidden"
                    name="imagen_actual"
                    value="<?php echo $producto['imagen']; ?>"
                    
                />
    



        <div class="mb-3">
            <label for="" class="form-label">Nombre</label>
            <input
                type="text"
                class="form-control"
                name="Nombre"
                id=""
                aria-describedby="helpId" value="<?php echo $producto['nombre']; ?>" required autocomplete="off"/>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Precio</label>
            <input
                type="text"
                class="form-control"
                name="Precio"
                id=""
                aria-describedby="helpId" value="<?php echo $producto['precio']; ?>" required autocomplete="off"/>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Cantidad</label>
            <input
                type="text"
                class="form-control"
                name="Stock"
                id=""
                aria-describedby="helpId" value="<?php echo $producto['stock']; ?>" required autocomplete="off" />
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Imagen actual</label><br>
               <img src="../uploads/<?php echo $producto['imagen']; ?>" alt="" width="100" style="bordered-radius: 10px;">
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Seleccionar la nueva imagen(Dejar vacio para mantener la actual)</label>
                <input
                    type="file"
                    class="form-control"
                    name="imagen"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>

            <div class="text-center">
            <button type="submit" class="btn btn-warning" name="Actualizar">Guardar cambios</button>
            
            <a
                name=""
                id=""
                class="btn btn-info"
                href="productos.php"
                role="button"
                >Volver</a
            >
            
            </div>
        
        </form>
    </div>
    <div class="card-footer text-body-secondary"></div>
</div>


 
<?php
include '../templates/footer.php';
?>


