<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Vendor;
use App\Http\Requests\StorePurchaseRequest;
use App\Http\Requests\UpdatePurchaseRequest;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Purchase',[
            "title"=>"Purchase",
            "purchase"=>Purchase::all(),
            "vendor"=>Vendor::all()
        ]);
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
    public function store(StorePurchaseRequest $request)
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

        Purchase::create($validatedData);
//        return redirect('/purchase')->with('success','Purchase telah ditambahkan');

        // $validatedData = $request->validate([
        //     'date' => 'required',
        //     'no' => 'required',
        //     'vendor' => 'required',
        //     'total' => 'required'
        // ]);
        // $purchase = new Purchase;
        // $purchase->no = $request->no;
        // $purchase->no = $request->no;
        // $purchase->no = $request->no; 
        // $purchase->save();
 
        // return redirect('/flights');

    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        return view('purchase',[
                "title" => "Purchase",
                "purchase" => Purchase::all()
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
    public function update(UpdatePurchaseRequest $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        //
    }
}
