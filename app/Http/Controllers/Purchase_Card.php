<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Vendor;
use App\Models\Item;
use Illuminate\Http\Request;

class Purchase_Card extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('purchase_card',[
                "title" => "Purchase Card",
                "purchase" => Purchase::all(),
                "vendor" => Vendor::all(),
                "item" => Item::all()
            ]
            );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $validatedData = $request -> validated();
        $validatedData = $request -> validate([
            'date' => 'required',
            'no' => 'required',
            'vendor_id' => 'required',
            'item_id' => 'required',
            'qty' => 'required',
            'price' => 'required',
            'total' => 'required'
        ]);

        Purchase::create($validatedData);
        return redirect('/purchase')->with('success','Purchase telah ditambahkan');

    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        return view('purchase_card',[
                "title" => "Purchase Card",
                "purchase" => Purchase::all(),
                "vendor" => Vendor::all(),
                "item" => Item::all()
            ]
            );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase,$id)
    {
        $validatedData = $request -> validate([
            'date' => 'required',
            'no' => 'required',
            'vendor_id' => 'required',
            'item_id' => 'required',
            'qty' => 'required',
            'price' => 'required',
            'total' => 'required'
        ]);

        Purchase::update($validatedData);
        return redirect('/purchase')->with('success','Purchase telah diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase, $id)
    {
        $no = $purchase->no;
        Purchase::destroy($id);
        return redirect('/purchase')->with('success','Purchase '. $no .' berhasil dihapus');
    }
}
