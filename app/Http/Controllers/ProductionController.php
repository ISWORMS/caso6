<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Http\Requests\ProductionRequest;
use App\Models\Responsible;
use App\Models\Product;
use App\Exports\Productions;
use Maatwebsite\Excel\Facades\Excel;
class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productions = Production::with('responsible', 'product')->paginate(10);
        return view ('productions.index', compact('productions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productions = new Production();
        $responsibles = Responsible::all();
        $products = Product::all();
        return view('productions.create', compact('productions', 'responsibles', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductionRequest $request)
    {
       Production::create($request->validated());
       return redirect()->route('productions.index')->with('success', 'produccion creada con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $productions = Production::find($id);
        $responsibles = Responsible::all();
        $products = Product::all();
        return view('productions.show', compact('productions', 'responsibles', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
       $productions = Production::find($id);
       $responsibles = Responsible::all();
       $products = Product::all();
       return view ('productions.edit', compact('productions', 'responsibles', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductionRequest $request, int $id)
    {
        $productions = Production::find($id);
        $productions->update($request->validated());
        return redirect()->route('productions.index')->with('updated', 'Produccion actualizada con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $productions = Production::find($id);
        $productions->delete();
        return redirect()->route('productions.index')->with('deleted', 'producccion eliminada con éxito.');
    }
    public function export()
    {
        return Excel::download(new Productions, 'productions.xlsx');
    }
}