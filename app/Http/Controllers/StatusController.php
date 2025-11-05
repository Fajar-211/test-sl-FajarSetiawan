<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statuses = Status::query()->paginate(10)->withQueryString();
        return view('status', ['statuses' => $statuses]);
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
            'status' => 'required|unique:statuses',
            'kontrak' => 'required'
        ],[
            'required' => ':attribute wajib diisi',
            'unique' => ':attribute sudah ada'
        ])->validate();
        Status::create([
            'status' => $request->status,
            'kontrak' => $request->kontrak
        ]);
        return redirect('status');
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
    public function edit(Status $status)
    {
        return view('statusEdit', ['status' => $status]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Status $status)
    {
        Validator::make($request->all(),[
            'status' => 'required|unique:statuses,id',
            'kontrak' => 'required'
        ],[
            'required' => ':attribute wajib diisi',
            'unique' => ':attribute sudah ada'
        ])->validate();
        $status->update([
            'status' => $request->status,
            'kontrak' => $request->kontrak
        ]);
        return redirect('status');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Status $status)
    {
        $status->delete();
        return redirect('status');
    }
}
