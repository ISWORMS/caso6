<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Responsible;
use App\Http\Requests\InventoryRequest;
use App\Exports\Inventories;
use Maatwebsite\Excel\Facades\Excel;
class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventories = Inventory::with('raw_material', 'product', 'supplier', 'responsible')->paginate(10);
        return view('inventories.index', compact('inventories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $inventories = new Inventory();
        $raw_materials = RawMaterial::all();
        $products = Product::all();
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('inventories.create', compact('inventories', 'raw_materials', 'products', 'suppliers', 'responsibles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InventoryRequest $request)
    {
        Inventory::create($request->all());
        return redirect()->route('inventories.index')->with('success', 'Inventario creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $inventories = Inventory::find($id);
        $raw_materials = RawMaterial::all();
        $products = Product::all();
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('inventories.show', compact('inventories', 'raw_materials', 'products', 'suppliers', 'responsibles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $inventories = Inventory::find($id);
        $raw_materials = RawMaterial::all();
        $products = Product::all();
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('inventories.edit', compact('inventories', 'raw_materials', 'products', 'suppliers', 'responsibles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InventoryRequest $request, string $id)
    {
        $inventories = Inventory::find($id);
        $inventories->update($request->all());
        return redirect()->route('inventories.index')->with('updated', 'Inventario actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $inventories = Inventory::find($id);
        $inventories->delete();
        return redirect()->route('inventories.index')->with('deleted', 'Inventario eliminado con éxito.');
    }
    public function export()
    {
        return Excel::download(new Inventories, 'inventories.xlsx');
    }   
    
}
