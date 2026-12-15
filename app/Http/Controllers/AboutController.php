<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;

class AboutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CUSTOMER ABOUT PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $abouts = About::latest()->take(2)->get();

        return view('customer.about-full', compact('abouts'));
    }

    public function full()
    {
        $abouts = About::latest()->get();

        return view('customer.about-full', compact('abouts'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN ABOUT PAGE
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $abouts = About::latest()->get();

        return view('admin.about.index', compact('abouts'));
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.about.create');
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png',
        ]);

        $imageName = time() . '.' . $request->image->extension();

        $request->image->move(
            public_path('images/about'),
            $imageName
        );

        About::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()
            ->route('admin.about.index')
            ->with('success', 'About berhasil ditambahkan');
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $about = About::findOrFail($id);

        return view('admin.about.edit', compact('about'));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $about = About::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/about'),
                $imageName
            );

            $about->image = $imageName;
        }

        $about->title = $request->title;
        $about->description = $request->description;

        $about->save();

        return redirect()
            ->route('admin.about.index')
            ->with('success', 'About berhasil diupdate');
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $about = About::findOrFail($id);

        $about->delete();

        return redirect()
            ->route('admin.about.index')
            ->with('success', 'About berhasil dihapus');
    }
}