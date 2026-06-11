<?php

//permiso de conexion a la base de datos
require '../config/db.php';

session_start();

$mensaje = "";

//el control de acceso 
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location:../index.php');
    exit();
}

//procesamiento de creacion de usuarios 
if(isset($_POST['registrar'])){
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $password_inicial = $_POST['password'];
    $rol = $_POST['rol'];

    $password_hasheada = password_hash($password_inicial, PASSWORD_DEFAULT);

    try{
        $stmt = $pdo->prepare("INSERT INTO `usuarios`( `nombre`, `usuario`, `password`, `rol`) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre,$usuario,$password_hasheada, $rol]);
        $mensaje = "Usuario creado exitosamente";
    }catch (PDOException $e){
        $mensaje= "Error al crear el usuario";
    }
}

//consulta a la tabla de usuarios 
$stmt = $pdo->query("SELECT `id`, `nombre`, `usuario`, `rol` FROM `usuarios`");
$lista_usuarios = $stmt->fetchAll();

//procesamiento de eliminar
if(isset($_GET['eliminar'])){
    $id_a_eliminar = $_GET['eliminar'];
    if($id_a_eliminar == $_SESSION['user_id']){
        $mensaje = "No puedes eliminarte a ti mismo";
    }else{
        $stmt = $pdo->prepare("DELETE FROM `usuarios` WHERE id = ?");
        $stmt->execute([$id_a_eliminar]);
        header('Location: usuarios.php');
    }
}

include '../templates/header.php';
?>

<h2 class="mt-4 mb-4 text-center">Gestion de usuarios </h2>

<div class="card mb-4">
    <div class="card-header">Registro de nuevo usuario</div>
    <div class="card-body">
       <form action="" method="post">
            <div class="row">

                <div class="col-md-3 mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="nombre"
                        id=""
                        aria-describedby="helpId"
                        placeholder="Digite el nombre completo del usuario" required autocomplete="off"
                    />
                </div>

                <div class="col-md-3 mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="usuario"
                        id=""
                        aria-describedby="helpId"
                        placeholder="Digite el nick del usuario" required autocomplete="off"
                    />
                </div>

                <div class="col-md-3 mb-3">
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        id=""
                        aria-describedby="helpId"
                        placeholder="Digite el password inicial del usuario" required autocomplete="off"
                    />
                </div>
                
                <div class="col-md-3 mb-3">
                    <select
                        class="form-select"
                        name="rol"
                        id="" required >
                        <option value="" selected disabled>Tipo de rol</option>
                        <option value="admin">Administrador</option>
                        <option value="empleado">Empleado</option>
                    </select>
                </div>

                <div class="text-center col-12 mt-2">
                    <button
                        type="submit"
                        class="btn btn-primary" name="registrar"
                    >
                       Crear usuario
                    </button>
                </div>

            </div> </form>
    </div>
    <div class="card-footer text-body-secondary"></div>
</div>

<?php if($mensaje): ?>
<div class="alert alert-info text-center"><?php echo $mensaje; ?></div>
<?php endif; ?>
<br>

<hr>
<h3 class="text-center mt-3">Usuarios registrados en el sistema</h3>

<div class="table-responsive">
    <table class="table table-bordered table-hover display" style="text-align: center; "id="myTable">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($lista_usuarios as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo $u['nombre']; ?></td>
                <td><?php echo $u['usuario']; ?></td>
                <td><strong><?php echo strtoupper($u['rol']); ?></strong></td>
                <td>
                     <a
                        name=""
                        id=""
                        class="btn btn-danger"
                        href="?eliminar=<?php echo $u['id']; ?>"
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