<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //esta funcion muestra los productos
        //se obtienen los datos de la base de datos y se envian a la vista
        $datos['productos'] = productos::paginate(5); //se paginan los productos,5 productos por pagina
        //se envia a la vista productos.index los datos de los productos
        return view('productos.index', $datos);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosProductos = request()->except('_token');
        //con esto almacenamos los datos del formulario
        //$datosProductos = $request->all();
        //se almacenan los datos en la base de datos, excepto el token
        // se almacena la imagen en la carpeta public/storage/uploads y se guarda la ruta en la base de datos
        if (request()->hasFile('foto')) {
            $datosProductos['foto'] = $request->file('foto')->store('uploads', 'public');
        };
        
        Productos::insert($datosProductos);

        //return response()->json($datosProductos);
        return redirect('productos')->with('mensaje', 'Producto agregado con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(Productos $productos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        //se obtiene el producto de la base de datos
        //se envia a la vista productos.edit los datos del producto
        //se envia el producto a la vista edit para editarlo
        $producto = Productos::findOrFail($id);
        //se envia a la vista productos.edit los datos del producto
        //compact es una funcion que crea un array con los datos que se le pasan
        return view('productos.edit', compact('producto'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $datosProductos = request()->except(['_token','_method']);

        if (request()->hasFile('foto')) {

            $producto = Productos::findOrFail($id);

            //se elimina la imagen anterior
            storage::delete('public/'.$producto->foto);

            //se almacena la nueva imagen
            //se almacena la imagen en la carpeta public/storage/uploads y se guarda la ruta en la base de datos
            $datosProductos['foto'] = $request->file('foto')->store('uploads', 'public');
        };

        Productos::where('id','=',$id)->update($datosProductos);

        ///$producto = Productos::findOrFail($id);
        //se envia a la vista productos.edit los datos del producto
        //compact es una funcion que crea un array con los datos que se le pasan
        ///return view('productos.edit', compact('producto'));
        return redirect('productos')->with('mensaje', 'Producto actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $producto = Productos::findOrFail($id);

            
        if(storage::delete('public/'.$producto->foto)) {
            //si se elimina la imagen, se elimina el producto de la base de datos
            //se elimina el producto de la base de datos
            Productos::destroy($id);
        }
        //se elimina el producto de la base de datos
        //se redirige a la vista index de productos
        return redirect('productos')->with('mensaje', 'Producto eliminado con éxito');
    }
}
