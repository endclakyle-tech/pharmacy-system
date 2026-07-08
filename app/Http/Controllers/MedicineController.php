<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::orderBy('name')->get();
        return view('medicines.index', compact('medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:medicines',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);

        Medicine::create($request->all());
        return redirect()->back()->with('success', 'Medicine added successfully!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->back()->with('success', 'Medicine deleted successfully!');
    }
}
