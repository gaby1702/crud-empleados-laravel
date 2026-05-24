<h2>Lista de Empleados</h2>

<a href="/empleados/create">Nuevo Empleado</a>

<table border="1">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Cargo</th>
<th>Salario</th>
<th>Fecha</th>
<th>Acciones</th>
</tr>

@foreach($empleados as $e)
<tr>
<td>{{ $e->id }}</td>
<td>{{ $e->nombre }}</td>
<td>{{ $e->cargo }}</td>
<td>{{ $e->salario }}</td>
<td>{{ $e->fecha_contratacion }}</td>
<td>
<a href="/empleados/{{ $e->id }}/edit">Editar</a>
</td>
</tr>
@endforeach
</table>
