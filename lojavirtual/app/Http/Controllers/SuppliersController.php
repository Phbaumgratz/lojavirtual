<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SuppliersController extends Controller
{
    public function index()
    {
        return view('suppliers.index', [
            'suppliers' => Supplier::all()
        ]);
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:suppliers,email',
            'phone' => 'nullable|min:8',
            'address' => 'nullable|max:255'
        ]);

        Supplier::create($request->all());

        return redirect('/suppliers')->with('success', 'Fornecedor cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:suppliers,id',
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:suppliers,email,' . $request->id,
            'phone' => 'nullable|min:8',
            'address' => 'nullable|max:255'
        ]);

        $supplier = Supplier::find($request->id);
        $supplier->update($request->all());

        return redirect('/suppliers')->with('success', 'Fornecedor atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect('/suppliers')->with('success', 'Fornecedor excluído com sucesso!');
    }
}
