@if(session('mensaje'))
    <script>
        alert('{{ session('mensaje') }}');
    </script>
@endif

<a href="{{ url('productos/create') }}">Agregar Producto</a>
{{-- Enlace para crear un nuevo producto --}}
{{-- Puedes agregar más enlaces según sea necesario --}}
{{-- Por ejemplo, un enlace para ver los productos existentes --}}
{{-- <a href="{{ url('/productos') }}">Ver Productos</a> --}}

<div
    class="table-responsive"
>
    <table
        class="table table-primary"
    >
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Foto</th>
                <th scope="col">Nombre</th>
                <th scope="col">Precio</th>
                <th scope="col">Cantidad</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($productos as $producto)
            
            <tr class="">
                <td scope="row">{{$loop->iteration}}</td>
                <td>
                <img src="{{ asset('storage').'/'.$producto->foto }}" width="100" alt="Foto del producto">
                </td>
                <td scope="row">{{$producto->nombre}}</td>
                <td scope="row">{{$producto->precio}}</td>
                <td scope="row">{{$producto->cantidad}}</td>
                <td scope="row">
                    <a href="{{ url('/productos/'.$producto->id.'/edit') }}">Editar</a>
                    {{-- Enlace para editar el producto --}}
                    {{-- Puedes agregar más enlaces según sea necesario --}}
                    {{-- Por ejemplo, un enlace para ver los detalles del producto --}}
                    {{-- <a href="{{ url('/productos/'.$producto->id) }}">Ver Detalles</a> --}}  
                    |  

                    <form method="POST" action="{{ url('/productos/'.$producto->id) }}">
                        {{ csrf_field() }}
                        {{-- csrf_field() es una funcion de blade que genera un token de seguridad para evitar ataques CSRF --}}
                        {{-- Puedes agregar más campos según sea necesario --}}
                        {{-- Por ejemplo, un campo para el nombre del producto --}}
                        {{-- lo que está entre llaves es una instruccion de blade --}}
                        {{-- csrf_field() es una funcion de blade que genera un token de seguridad para evitar ataques CSRF --}}
                        {{-- Puedes agregar más campos según sea necesario --}}
                        {{-- Por ejemplo, un campo para el nombre del producto --}}
                        {{-- lo que está entre llaves es una instruccion de blade --}}
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿desea borrar el producto?');">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

