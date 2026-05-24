<h2>Editar Empleado</h2>

<form action="/empleados/{{ $empleado->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nombre" value="{{ $empleado->nombre }}"><br><br>
<input type="text" name="cargo" value="{{ $empleado->cargo }}"><br><br>
<input type="number" step="0.01" name="salario" value="{{ $empleado->salario }}"><br><br>
<input type="date" name="fecha_contratacion" value="{{ $empleado->fecha_contratacion }}"><br><br>

<button type="submit">Actualizar</button>
</form>
