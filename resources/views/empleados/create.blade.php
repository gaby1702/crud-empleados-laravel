<h2>Nuevo Empleado</h2>

<form action="/empleados" method="POST">
@csrf

<input type="text" name="nombre" placeholder="Nombre"><br><br>
<input type="text" name="cargo" placeholder="Cargo"><br><br>
<input type="number" step="0.01" name="salario" placeholder="Salario"><br><br>
<input type="date" name="fecha_contratacion"><br><br>

<button type="submit">Guardar</button>
</form>
