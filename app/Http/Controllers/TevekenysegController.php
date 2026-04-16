<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTevekenysegRequest;
use App\Http\Requests\UpdateTevekenysegRequest;
use App\Models\Tevekenyseg;

class TevekenysegController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Tevekenyseg::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTevekenysegRequest $request)
    {
        $tevekenyseg = new Tevekenyseg();
        $tevekenyseg->fill(request->all());
        $tevekenyseg->save();
        return response()->json($tevekenyseg, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        return Tevekenyseg::find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTevekenysegRequest $request, Tevekenyseg $tevekenyseg)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tevekenyseg $tevekenyseg)
    {
        //
    }
}
