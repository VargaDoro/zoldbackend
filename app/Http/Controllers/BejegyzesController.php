<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBejegyzesRequest;
use App\Http\Requests\UpdateBejegyzesRequest;
use App\Models\Bejegyzes;

class BejegyzesController extends Controller
{
    public function index()
    {
        return Bejegyzes::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBejegyzesRequest $request)
    {
        $bejegyzes = new Bejegyzes();
        $bejegyzes->fill(request->all());
        $bejegyzes->save();
        return response()->json($bejegyzes, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        return Bejegyzes::find($id);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Bejegyzes $bejegyzes)
    {
        $bejegyzes->update([
            'tevekenyseg_id' => $request->tevekenyseg_id,
            'osztaly_nev' => $request->osztaly_nev,
            'allapot' => $request->allapot,
        ]);

        return response()->json([
            'message' => 'Sikeres módosítás',
            'data' => $bejegyzes
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bejegyzes $bejegyzes)
    {
        //
    }
}
