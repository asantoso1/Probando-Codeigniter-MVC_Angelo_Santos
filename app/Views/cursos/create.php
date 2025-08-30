<!DOCTYPE html>
<html>
<head>
    <title>Crear Curso</title>
</head>
<body>

<h1>Crear un nuevo curso</h1>

<form method="post" action="<?= base_url('public/cursos/store') ?>">
    <label for="nombre">Nombre del Curso:</label><br>
    <input type="text" id="nombre" name="nombre"><br><br>

    <label for="profesor">Nombre del Profesor:</label><br>
    <input type="text" id="profesor" name="profesor"><br><br>

    <input type="submit" value="Guardar Curso">
</form>

</body>
</html>