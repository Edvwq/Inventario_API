    {{-- el signo de pregunta significa "entonces", en este caso --}}
   


    <label for="nombre">{{'Nombre del producto'}}:</label>
    <input type="text" name="nombre" value="{{isset($producto->nombre)?$producto->nombre:""}}" id="nombre" placeholder="Nombre del producto" required>
    <br>

    <label for="precio">{{'precio'}}:</label>
    <input type="number" step="0.01" name="precio" id="precio" value="{{isset($producto->precio)?$producto->precio:""}}" placeholder="Precio del producto" required>
    <br>

    <label for="cantidad">{{'cantidad'}}:</label>
    <input type="number" name="cantidad" id="cantidad" value="{{isset($producto->cantidad)?$producto->cantidad:""}}" placeholder="Cantidad del producto" required>
    <br>

    <label for="foto">{{'foto'}}:</label>
    @if (isset($producto->foto))
    
        
    <br>
    <img src="{{ asset('storage').'/'.$producto->foto }}" width="100" alt="Foto del producto">
    <br>
    @endif
    <input type="file" name="foto" id="foto" value="" placeholder="Foto del producto">
    <br>


    <input type="submit" value="{{ $Modo=='crear' ? 'Agregar' : 'Modificar' }}">

    <a href="{{ url('productos') }}">Regresar</a>