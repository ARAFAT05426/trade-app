<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            return view('pages.admin.site.pages.index');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to load pages. Please try again later.']);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.site.pages.create');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to creation form. Please try again later.']);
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
    public function show(Page $page)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $page = Page::findOrFail($id);
            return view('pages.admin.site.pages.edit', compact('page'));
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to edit form. Please try again later.']);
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
