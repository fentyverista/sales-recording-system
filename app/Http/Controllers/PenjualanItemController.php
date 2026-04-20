<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Penjualan;
use App\Models\PenjualanItems;
use Illuminate\Http\Request;

class PenjualanItemController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index($penjualanId)
    {
        $penjualanItem = PenjualanItems::where('flag', 1)->where('penjualan_id', $penjualanId)->with([
            'penjualan:id',
            'item:id,kode as kodeItem,nama as namaItem,harga as hargaItem'
            ])
            ->get();

        $penjualan = $this->penjualan($penjualanId); 

        return inertia('Penjualan/Item', [
            'penjualanItem' => $penjualanItem,
            'penjualan' => $penjualan
        ]);
        //return $penjualan;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($penjualanId)
    {
        $items = Item::where('flag', 1)->get();
        return inertia('Penjualan/AddItem',[
             'items' => $items,
             'penjualanId'=>$penjualanId,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $penjualanId)
    {
        $request->validate([
            'penjualan_id' => 'required|integer',
            'item_id' => 'required|integer',
            'qty' => 'required|integer',
        ]);
        
        //create a new item in the database
        PenjualanItems::create([
            'penjualan_id' => $request->penjualan_id,
            'item_id' => $request->item_id,
            'qty' => $request->qty,
            'flag' => 1
        ]);

        //Redirect to the Penjualan Items index page
        return redirect()->route('penjualanItem.index', ['penjualanId' => $penjualanId])->with('success', 'Data Added Successfully.');

        //return $id;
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
    public function edit(string $id, string $penjualanId)
    {
        $items = Item::where('flag', 1)->get();
        $penjualanItem = PenjualanItems::findOrFail($id);

        return inertia('Penjualan/EditItem',[
            'penjualanItem' =>$penjualanItem,
            'items' => $items,
            'penjualanId'   =>$penjualanId
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id, string $penjualanId)
    {
        $request->validate([
            'item_id' => 'required|integer',
            'qty' => 'required|integer',
        ]);

        $penjualanItem = PenjualanItems::findOrFail($id);

        //update data in the database
          $penjualanItem->update([
            'item_id' => $request->item_id,
            'qty' => $request->qty,
        ]);

        //Redirect to the Penjualan Items index page
        return redirect()->route('penjualanItem.index', ['penjualanId' => $penjualanId])->with('success', 'Data Updated Successfully.');

        //return $id;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, string $penjualanId)
    {
        $penjualanItem = PenjualanItems::findOrFail($id);
         $penjualanItem->update([
            'flag' => 0
        ]);
        
        return redirect()->route('penjualanItem.index', ['penjualanId' => $penjualanId])->with('success', 'Data Deleted Successfully.');
    }

      public function penjualan($penjualanId)
    {
        return Penjualan::where('id', $penjualanId)->where('flag', 1)->firstOrFail();
        

    }

     public function detail($penjualanId)
    {
        $penjualanItem = PenjualanItems::where('flag', 1)->where('penjualan_id', $penjualanId)->with([
            'penjualan:id',
            'item:id,kode as kodeItem,nama as namaItem,harga as hargaItem'
            ])
            ->get();

        $totalHarga = $penjualanItem->sum(fn($pi) => ($pi->item?->hargaItem ?? 0) * $pi->qty);
        $penjualan = $this->penjualan($penjualanId); 

        return inertia('Penjualan/DetailItem', [
            'penjualanItem' => $penjualanItem,
            'penjualan'=>$penjualan,
            'totalHarga' => $totalHarga
        ]);
        //return $totalHarga;
    }
}
