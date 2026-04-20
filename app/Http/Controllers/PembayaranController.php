<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pembayaran = Pembayaran::where('flag', 1)->with([
            'penjualan' => function ($q) {
                $q->select(
                    'id', 'kode as kodePenjualan', 'status');
        }])->orderBy('created_at', 'desc');
        
        if ($request->filled('start')) {
            $pembayaran->whereDate('created_at', '>=', $request->start);
        }
        if ($request->filled('end')) {
            $pembayaran->whereDate('created_at', '<=', $request->end);
        }
        
        $pembayaran = $pembayaran->get();
        
        return inertia('Pembayaran/Index', [
            'pembayaran' => $pembayaran
        ]);

        //return $pembayaran;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penjualan = Penjualan::where('flag', 1)->get();
        $kode = $this->generateKode(); 
        return inertia('Pembayaran/Create',[
              'kode' => $kode,
              'penjualan' => $penjualan
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
            'tglBayar' => 'required|date',
            'nominal' => 'required|integer',
            'penjualan_id'=>'required|integer'
        ]);
        //create a new item in the database
        Pembayaran::create([
            'kode' => $request->kode,
            'tgl_bayar'=>$request->tglBayar,
            'nominal'=>$request->nominal,
            'penjualan_id'=>$request->penjualan_id,
            'flag' => 1
        ]);

        //Redirect to the items index page
        return redirect()->route('pembayaran.index')->with('success', 'Data Created Successfully.');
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
        $penjualan = Penjualan::where('flag', 1)->get();
        $pembayaran = Pembayaran::findOrFail($id);

        return inertia('Pembayaran/Edit',[
            'pembayaran' =>$pembayaran,
            'penjualan' =>$penjualan
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tglBayar' => 'required|date',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        //create a new item in the database
        $pembayaran->update([
            'tgl_bayar'=>$request->tglBayar,
        ]);

        //Redirect to the items index page
        return redirect()->route('pembayaran.index')->with('success', 'Data Created Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $pembayaran = Pembayaran::findOrFail($id);
         $pembayaran->update([
            'flag' => 0
        ]);
        
        return redirect()->route('pembayaran.index')->with('success', 'Data Deleted Successfully.');
    }

    public function generateKode()
    {
        $last = Pembayaran::orderBy('id', 'desc')->first();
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
