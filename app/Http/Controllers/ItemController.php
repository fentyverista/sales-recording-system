<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage as FacadesStorage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::where('flag', 1)->get();
        return inertia('Items/Index', [
            'items' => $items,
        ]);

        //return $items;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Items/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate the request data
        $request->validate([
            'kode' => 'required|string',
            'nama' => 'required|string|max:100',
            'gambar' => 'nullable|mimes:jpg,png,jpeg',
            'harga' => 'required|integer',
        ]);

        $kode=$request['kode'];

        if($request->hasFile('gambar')){
            $file=$request->file('gambar');
            $fileName=$file->getClientOriginalName();
            $newName=Carbon::now()->timestamp.'-'.$kode.'_'.$fileName;

            FacadesStorage::disk('public')->putFileAs('items', $file, $newName);
            //return $file;
        }else{
            $newName=null;
        };
        //create a new item in the database
        Item::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => $newName,
            'flag' => 1
        ]);

        //Redirect to the items index page
        return redirect()->route('items.index')->with('success', 'Data Created Successfully.');
        //return $request['gambar'];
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
        $item = Item::findOrFail($id);

        return inertia('Items/Edit',[
            'item' =>$item,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //validate the request data
        $request->validate([
            'nama' => 'required|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png',
            'harga' => 'required|integer',
        ]);
        
        $item = Item::findOrFail($id);
        $kode=$request['kode'];

        if($request->hasFile('gambar')){
            $file=$request->file('gambar');
            $fileName=$file->getClientOriginalName();
            $newName=Carbon::now()->timestamp.'-'.$kode.'_'.$fileName;

            FacadesStorage::disk('public')->putFileAs('items', $file, $newName);
            //return $file;
        }else{
          $newName = $item->gambar;
        };

      
         $item->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => $newName,
        ]);

         //Redirect to the items index page
        return redirect()->route('items.index')->with('success', 'Data Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $item = Item::findOrFail($id);
         $item->update([
            'flag' => 0
        ]);
        
        return redirect()->route('items.index')->with('success', 'Data Deleted Successfully.');
    }
}
