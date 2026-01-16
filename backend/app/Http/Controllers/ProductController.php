<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Obtener todos los productos
    public function index()
    {
        return Product::all();
    }


    // Crear un producto
    public function store(Request $request)
    {
        try {
            $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);
            $product = Product::create($request->all());
            return response()->json($product, 201);

        } catch (\Exception $e) {
                return response()->json([
            'error' => 'Error al crear el producto',
            'details' => $e->getMessage()
        ], 500);
        }
    }



    // Mostrar un producto por ID
    public function show($id)
    {   try {
            return Product::findOrFail($id);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al mostrar el producto',
            ], 404);
        }
    }

    // Actualizar un producto
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
            ]);

            $product = Product::findOrFail($id);
            $product->update($request->all());

            return response()->json($product, 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el producto',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    // Eliminar un producto
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();

        return response()->json(null, 204);

        } catch (\Exception $e) {
        return response()->json([
            'error' => 'No se pudo eliminar el producto'
        ], 404);
        }   
    }
}