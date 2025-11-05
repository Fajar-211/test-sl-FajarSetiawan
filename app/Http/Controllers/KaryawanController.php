<?php

namespace App\Http\Controllers;

use App\Models\Karywan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $karyawans = Karywan::query();
        if(request('cari')){
            $karyawans->where('nama', 'like', '%'.request('cari').'%');
        }
        return view('dashboard', ['karyawans' => $karyawans->paginate(10)->withQueryString()]);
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
            'nama' => 'required',
            'email' => 'required|unique:karywans',
            'usia' => 'required|numeric',
            'alamat' => 'required',
            'jabatan' => 'required',
            'status' => 'required',
            'profile' => 'required|min:50|max:500',
            'avatar' => 'image',
        ],[
            'required' => ':attribute wajib diisi',
            'status.required' => 'Status wajib dipilih',
            'jabatan.required' => 'Jabatan wajib dipilih',
            'numeric' => ':attribute harus angka',
            'unique' => ':attribute sudah ada',
            'min' => ':attribute minimal 50 kata',
            'max' => ':attribute maksimal 500 kata',
            'image' => 'harus file gambar'
        ])->validate();
        $path = null;
        if($request->hasFile('avatar')){
            $path = $request->file('avatar')->store('img', 'public');
        }
        Karywan::create([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'email' => $request->email,
            'usia' => $request->usia,
            'alamat' => $request->alamat,
            'profile' => $request->profile,
            'avatar' => $path,
            'status_id' => $request->status,
            'jabatan_id' => $request->jabatan
        ]);
        return redirect('dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(Karywan $karywan)
    {
        return view('dashboardView', ['karywan' => $karywan]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Karywan $karywan)
    {
        return view('dashboardEdit', ['karywan' => $karywan]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karywan $karywan)
    {
         Validator::make($request->all(),[
            'nama' => 'required',
            'email' => 'required|unique:karywans,id',
            'usia' => 'required|numeric',
            'alamat' => 'required',
            'jabatan' => 'required',
            'status' => 'required',
            'profile' => 'required|min:50|max:500',
            'avatar' => 'image',
        ],[
            'required' => ':attribute wajib diisi',
            'status.required' => 'Status wajib dipilih',
            'jabatan.required' => 'Jabatan wajib dipilih',
            'numeric' => ':attribute harus angka',
            'unique' => ':attribute sudah ada',
            'min' => ':attribute minimal 50 kata',
            'max' => ':attribute maksimal 500 kata',
            'image' => 'harus file gambar'
        ])->validate();
        $path = null;
        if($request->hasFile('avatar')){
            $path = $request->file('avatar')->store('img', 'public');
        }
        $karywan->update([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'email' => $request->email,
            'usia' => $request->usia,
            'alamat' => $request->alamat,
            'profile' => $request->profile,
            'avatar' => $path,
            'status_id' => $request->status,
            'jabatan_id' => $request->jabatan
        ]);
        return redirect('dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Karywan $karywan)
    {
        $karywan->delete();
        return redirect('dashboard');
    }
}
