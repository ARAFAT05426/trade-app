<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PackagePhase;
use Illuminate\Http\Request;

class PackagePhasesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.packages.phases.index');
        } catch (\Exception $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to load package phases. Please try again later.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.packages.phases.create');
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
            $phase = PackagePhase::findOrFail($id);
            return view('pages.admin.packages.phases.edit', compact('phase'));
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
