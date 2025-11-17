<?php
session_start();
if (!isset($_SESSION['usuario'])){
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p>
        <!-- <button type="cerrar" onclick=cerrarcesion()>Cerrar Sesión</button>
        <a href="auth.php?action=logout">
        Cerrar Sesión ❌ </a> -->

        <button type="button" onclick="cerrarsesion()">Cerrar Sesión</button>
    </p>    

    <!-- Formulario para agregar o editar un usuario -->
    <form  id = "formulariousuario">
        <input type="hidden" id="id"> <!--Este campo esta oculto pero aqui se tendra el id-->
        <input type="text" name="nombre" id="nombre" placeholder="Nombre" required>
        <input type="email" name="email" id="email" placeholder = "Email" required>
        <button type="submit">Guardar</button>
    </form>

    <table>
        <thead>
            <th>ID</th> <!--Nos servira para mostrar el indice del registro-->
            <th>Nombre</th> <!--Para el campo nombre-->
            <th>Email</th><!--para llamar al email ingresado-->
            <th>Acciones</th><!--Para agregar los botones -->
        </thead>
        <tbody id="listarusuarios"></tbody>
    </table>

    <script src="script.js"></script>
</body>
</html>