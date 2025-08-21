<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.packages.index');
        } catch (\Exception $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to load packages. Please try again later.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.packages.create');
        } catch (\Exception $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to load creation form. Please try again later.']);
        }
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $package = Package::findOrFail($id);
            return view('pages.admin.packages.edit', compact('package'));
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to load edit form. Please try again later.']);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
