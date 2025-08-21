<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.site.faqs.index');
        } catch (\Exception $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to load faqs. Please try again later.']);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.site.faqs.create');
        } catch (\Exception $e) {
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
            $faq = Faq::findOrFail($id);

            return view('pages.admin.site.faqs.edit', compact('faq'));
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
