<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $penjualan = Penjualan::where('flag', 1)->orderBy('created_at', 'desc')->with('items.item');

        if ($request->filled('start')) {
            $penjualan->whereDate('created_at', '>=', $request->start);
        }
        if ($request->filled('end')) {
            $penjualan->whereDate('created_at', '<=', $request->end);
        }
        $penjualan = $penjualan->get();
        return inertia('Penjualan/Index', [
            'penjualan' => $penjualan
        ]);

        //return $penjualan;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $kode = $this->generateKode(); 
        return inertia('Penjualan/Create',[
            'kode' => $kode,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
            'status' => 'required|integer',
        ]);
        //create a new item in the database
        Penjualan::create([
            'kode' => $request->kode,
            'status' => $request->status,
            'flag' => 1
        ]);

        //Redirect to the items index page
        return redirect()->route('penjualan.index')->with('success', 'Data Created Successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        return inertia('Penjualan/Edit',[
            'penjualan' =>$penjualan,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $penjualan = Penjualan::findOrFail($id);
         $penjualan->update([
            'flag' => 0
        ]);
        
        return redirect()->route('penjualan.index')->with('success', 'Data Deleted Successfully.');
    }

    public function generateKode()
    {
        $last = Penjualan::orderBy('id', 'desc')->first();
        if (!$last) {
            $number = 1;
        } else {
            $lastNumber = (int) substr($last->kode, 2);
            $number = $lastNumber + 1;
        }
        $kode = 'PJ' . str_pad($number, 4, '0', STR_PAD_LEFT);
        return $kode;
    }

}
