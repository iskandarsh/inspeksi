<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Daerah;
use App\Models\Kategori;

class DaerahController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('auth.daerah.index', [
            'daerah' => Daerah::with('kategori')->orderBy('id', 'asc')->get(),
            'kategori' => Kategori::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kategori_id' => 'required',
            'nama_daerah' => 'required|min:5|max:255',
        ]);

        Daerah::create($validatedData);

        return redirect('daerah')->with('success', 'success');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Daerah  $daerah
     * @return \Illuminate\Http\Response
     */
    public function edit(Daerah $daerah)
    {
        return view('auth.daerah.edit', [
            'daerah' => $daerah
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Daerah  $daerah
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Daerah $daerah)
    {
        $rules = [
            'nama_daerah' => 'required|min:5|max:255',
        ];

        if ($request->kategori_id != $daerah->kategori_id) {
            $rules['kategori_id'] = 'required';
        }

        $validatedData = $request->validate($rules);

        Daerah::where('id', $daerah->id)->update($validatedData);
        return redirect('daerah')->with('success', 'success');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Daerah  $daerah
     * @return \Illuminate\Http\Response
     */
    public function destroy(Daerah $daerah)
    {
        Daerah::destroy($daerah->id);

        return redirect('daerah')->with('delete', 'delete');
    }
}
