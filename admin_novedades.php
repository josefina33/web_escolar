
<?php include ('includes/header.php');?>
<h2>Cargar nueva novedad</h2>
<form action="procesar_novedad.php"method="post">
<label for="titulo">Tituloin:</label>
<input type="text" name="titulo" required><br><br>

<label for="contenido">contenido</label>
<textarea name="contenido" id="contenido" rows="4" cols="40" required></textarea><br><br>
<input type="submit" value="Guardar novedad">
</form>
<?php include('include/footer.php');?>



