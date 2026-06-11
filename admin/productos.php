<?php

//permiso de coexion a la base de datos
require '../config/db.php';
session_start();

//el control de acceso 
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location:../index.php');
    exit();
}

//procesamiento del guardado

if(isset($_POST['Agregar'])) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    //Procesamiento de la imagen 
    $nombre_imagen = $_FILES['imagen']['name'];
    $ruta_temporal = $_FILES['imagen']['tmp_name'];
    $carpeta_destino = "../uploads/" . $nombre_imagen;

     //mover la imagen a la carpeta destino y guardar
     if(move_uploaded_file($ruta_temporal, $carpeta_destino)) {
         //insercion en la BD del registro
         $stmt = $pdo->prepare("INSERT INTO `productos`(`nombre`, `precio`, `stock`, `imagen`) VALUES (?,  ?,  ?,  ?)");
         $stmt->execute([$nombre, $precio, $stock, $nombre_imagen]);
         header('Location: productos.php');
     }

}

//procesamiento de eliminacion 
if(isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    //buscar la imagen en la BD
    $stmt = $pdo->prepare("SELECT imagen FROM productos WHERE id = ?"); 
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if($producto) {
        unlink("../uploads/" . $producto['imagen']);
        //eliminar el registro de la BD
        $stmt = $pdo->prepare("DELETE FROM `productos` WHERE id = ?");
        $stmt->execute([$id]); 
    }
        header('Location: productos.php');
}

//consulta de registros
$stmt = $pdo->query("SELECT * FROM `productos`");
$productos = $stmt->fetchAll();


include '../templates/header.php';
?>

<h2 class="mt-4 mb-4 text-center">Gestion de inventario de ropa </h2>

<div class="card">
    <div class="card-header"><strong>Agregar nueva prenda</strong></div>
    <div class="card-body">
       <form action="" method="post" enctype="multipart/form-data">
    <div class="row"> 
          <div class="col-md-3 mb-3">
                <label for="" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" id="" aria-describedby="helpId"
                placeholder="Digite el nombre de la prenda" autocomplete="off" required/>
            </div>

            <div class="col-md-3 mb-3">
                <label for="" class="form-label">Precio</label>
                <input
                    type="number"
                    class="form-control"
                    name="precio"
                    id=""
                    aria-describedby="helpId"
                    placeholder="Digite el precio de la prenda" autocomplete="off" required/>
               
            </div>

            <div class="col-md-3 mb-3">
                <label for="" class="form-label">Stock</label>
                <input
                    type="number"
                    class="form-control"
                    name="stock"
                    id=""
                    aria-describedby="helpId"
                    placeholder="Digite la cantidad de stock inicial" autocomplete="off" required/>
               
            </div>
            <div class="col-md-3 mb-3">
                <label for="" class="form-label">Imagen:</label>
                <input
                    type="file"
                    class="form-control form-control-sm"
                    name="imagen"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
                
            </div>
            <div class="text center">
                <button type="submit" class="btn btn-primary" name="Agregar">Guardar en el almacen</button>
            </div>
            

       </form>
    </div>
    <div class="card-footer text-body-secondary"></div>
</div>
<br>

<hr>


<h3 class="text-center mt-5 mb-5">Lista de productos</h3>
<div
    class="table-responsive"
>
    <table
        class="table table-bordered table-hover align-middle display"  style="text-align: center;" id="myTable">
    
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
            <tr>
                <td><img src="../uploads/<?php echo $p['imagen']; ?>" width="50"></td> 
                <td><?php echo $p['nombre']; ?></td>   
                <td>$ <?php echo number_format($p['precio'], 0,',', '.'); ?></td>   
                <td><?php echo $p['stock']; ?></td>      
                <td>
                   <a
                    name=""
                    id=""
                    class="btn btn-success btn-sm" 
                    href="editar_productos.php?id=<?php echo $p['id']; ?>" role="buttom"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
  <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
</svg> Editar</a>
                   
        
                   
                    <a
                        name=""
                        id="" 
                        class="btn btn-danger btn-sm" 
                        href="?eliminar=<?php echo $p['id']; ?>"
                        role="button"
                        > <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
  <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
</svg> Eliminar</a
                    >
                    
                </td> 
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>



<?php
include '../templates/footer.php';
?>
