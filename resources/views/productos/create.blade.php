
{{--multipart/form es para poder enviar una foto o imagen --}}
<form action="{{ url('/productos') }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    @include('productos.form',['Modo'=>'crear'])
    
    {{-- csrf_field() es una funcion de blade que genera un token de seguridad para evitar ataques CSRF --}}
    {{-- Puedes agregar más campos según sea necesario --}}
    {{-- Por ejemplo, un campo para el nombre del producto --}}
    {{-- lo que está entre llaves es una instruccion de blade --}}
    {{-- csrf_field() es una funcion de blade que genera un token de seguridad para evitar ataques CSRF --}}
    {{-- Puedes agregar más campos según sea necesario --}}
    {{-- Por ejemplo, un campo para el nombre del producto --}}
    {{-- lo que está entre llaves es una instruccion de blade --}}

    {{-- Puedes agregar más campos según sea necesario --}}
    {{-- Por ejemplo, un campo para la descripción del producto --}}
    {{-- <textarea name="descripcion" placeholder="Descripción del producto"></textarea> --}}
</form>
{{-- Fin del formulario --}}
{{-- Puedes agregar más campos según sea necesario --}}
{{-- Por ejemplo, un campo para el nombre del producto --}}
{{-- <input type="text" name="nombre" placeholder="Nombre del producto"> --}}
{{-- Y un botón para enviar el formulario --}}
{{-- <button type="submit">Crear Producto</button> --}}
