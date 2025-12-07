<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Vendor;
use App\Models\Purchase;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Purchase_Edit extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase, $id)
    {
        $data = $purchase->find($id);
        return view('Purchase_Edit',[
                "purchase" => Purchase::all(),
                "vendor" => Vendor::all(),
                "item" => Item::all()
            ]            
            )->with([
            'textid' => $data->id,
            'textdate' => $data->date,
            'textno' => $data->no,
            'textvendorid' => $data->vendor_id,
            'textitemid' => $data->item_id,
            'textqty' => $data->qty,
            'textprice' => $data->price,
            'texttotal' => $data->total
        ]);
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

        $data = $purchase->find($id);
        $data->date = $request->date;
        $data->vendor_id = $request->vendor_id;
        $data->item_id = $request->item_id;
        $data->qty = $request->qty;
        $data->price = $request->price;
        $data->total = $request->total;
        $data->save();

        return redirect('/purchase')->with('success','Purchase telah diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        //
    }
}
