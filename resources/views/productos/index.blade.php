<h1>Lista de Productos</h1>

<table border="1">
    <tr>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Categoría</th>
    </tr>

@foreach ($productos as $p)
<tr>
    <td>{{ $p->nombre }}</td>
    <td>{{ $p->precio }}</td>
    <td>{{ $p->stock }}</td>
    <td>{{ $p->categoria }}</td>
</tr>
@endforeach
</table>

<h2>Agregar Producto</h2>

<form method="POST" action="/productos">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="number" step="0.01" name="precio" placeholder="Precio">
    <input type="number" name="stock" placeholder="Stock">
    <input type="text" name="categoria" placeholder="Categoría">
    <button type="submit">Guardar</button>
</form>

<br>
<a href="/productos/stock-alto">Ver productos con stock > 5</a>
