<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */

    // HALAMAN LIST BERITA CUSTOMER
    public function customerIndex()
    {
        $news = News::latest()->get();

        return view('customer.news.index', compact('news'));
    }


    // HALAMAN DETAIL BERITA CUSTOMER
    public function show($slug)
    {
        $news = News::where('slug', $slug)->firstOrFail();

        return view('customer.news.detail', compact('news'));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    // HALAMAN DATA BERITA ADMIN
    public function adminIndex()
    {
        $news = News::latest()->get();

        return view('admin.news.index', compact('news'));
    }


    // HALAMAN TAMBAH BERITA
    public function create()
    {
        return view('admin.news.create');
    }


    // SIMPAN BERITA
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $image = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image')
                ->store('news', 'public');
        }

        News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'type' => $request->type,
            'image' => $image,
            'content' => $request->content,
        ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan');
    }


    // HALAMAN EDIT BERITA
    public function edit($id)
    {
        $news = News::findOrFail($id);

        return view('admin.news.edit', compact('news'));
    }


    // UPDATE BERITA
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $newsItem = News::findOrFail($id);

        $image = $newsItem->image;

        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($newsItem->image && Storage::disk('public')->exists($newsItem->image)) {

                Storage::disk('public')->delete($newsItem->image);
            }

            // upload gambar baru
            $image = $request->file('image')
                ->store('news', 'public');
        }

        $newsItem->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'type' => $request->type,
            'image' => $image,
            'content' => $request->content,
        ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diupdate');
    }


    // HAPUS BERITA
    public function destroy($id)
    {
        $newsItem = News::findOrFail($id);

        // hapus gambar
        if ($newsItem->image && Storage::disk('public')->exists($newsItem->image)) {

            Storage::disk('public')->delete($newsItem->image);
        }

        $newsItem->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus');
    }
}