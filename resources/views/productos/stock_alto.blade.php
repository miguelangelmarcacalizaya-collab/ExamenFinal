<h1>Productos con Stock Alto (> 5)</h1>

<table border="1">
    <tr>
        <th>Nombre</th>
        <th>Stock</th>
        <th>Precio</th>
        <th>Categoría</th>
    </tr>

@foreach ($productos as $p)
<tr>
    <td>{{ $p->nombre }}</td>
    <td>{{ $p->stock }}</td>
    <td>{{ $p->precio }}</td>
    <td>{{ $p->categoria }}</td>
</tr>
@endforeach
</table>

<br>
<a href="/productos">Volver</a>
