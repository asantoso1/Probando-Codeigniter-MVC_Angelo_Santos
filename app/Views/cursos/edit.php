<!DOCTYPE html>
<html>
<head>
    <title>Editar Curso</title>
</head>
<body>

<h1>Editar Curso</h1>

<form method="post" action="<?= base_url('public/cursos/update/' . $curso['curso']) ?>">
    <label for="nombre">Nombre del Curso:</label><br>
    <input type="text" id="nombre" name="nombre" value="<?= esc($curso['nombre']) ?>"><br><br>

    <label for="profesor">Nombre del Profesor:</label><br>
    <input type="text" id="profesor" name="profesor" value="<?= esc($curso['profesor']) ?>"><br><br>

    <input type="submit" value="Guardar Cambios">
</form>

</body>
</html>