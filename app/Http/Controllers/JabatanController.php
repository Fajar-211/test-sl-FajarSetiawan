<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Validator;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jabatans = Jabatan::query()->paginate(10)->withQueryString();
        return view('jabatan', ['jabatans' => $jabatans]);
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
        Validator::make($request->all(),[
            'jabatan' => 'required|unique:jabatans',
            'gaji' => 'required|numeric'
        ],[
            'required' => ':attribute wajib diisi',
            'unique' => 'jabatan :attribute sudah ada'
        ])->validate();
        Jabatan::create([
            'jabatan' => $request->jabatan,
            'gaji' => $request->gaji
        ]);
        return redirect('jabatan');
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
    public function edit(Jabatan $jabatan)
    {
        return view('jabatanEdit', ['jabatan' => $jabatan]);
;    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jabatan $jabatan)
    {
        Validator::make($request->all(),[
            'jabatan' => 'required|unique:jabatans,id',
            'gaji' => 'required|numeric'
        ],[
            'required' => ':attribute wajib diisi',
            'unique' => 'jabatan :attribute sudah ada'
        ])->validate();
        $jabatan->update([
            'jabatan' => $request->jabatan,
            'gaji' => $request->gaji
        ]);
        return redirect('jabatan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        return redirect('jabatan');
    }
}
