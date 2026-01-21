<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTiket;
use App\Http\Requests\Admin\StoreTipeTiketRequest;

class TipeTiketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipeTikets = TipeTiket::all();
        return view('pages.admin.tipe-tikets.index', compact('tipeTikets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.tipe-tikets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTipeTiketRequest $request)
    {
        TipeTiket::create($request->validated());
        return redirect()->route('admin.tipe-tikets.index')->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TipeTiket $tipeTiket)
    {
        return view('pages.admin.tipe-tikets.show', compact('tipeTiket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TipeTiket $tipeTiket)
    {
        return view('pages.admin.tipe-tikets.edit', compact('tipeTiket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTipeTiketRequest $request, TipeTiket $tipeTiket)
    {
        $tipeTiket->update($request->validated());
        return redirect()->route('admin.tipe-tikets.index')->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipeTiket $tipeTiket)
    {
        $tipeTiket->delete();
        return redirect()->route('admin.tipe-tikets.index')->with('success', 'Tipe tiket berhasil dihapus.');
    }
}
