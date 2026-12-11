<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        return view('buku.index', [
            'bukuList' => Buku::latest()->get(),
        ]);
    }
    public function create()
    {
        return view("buku.create", [
            'genreList' => Genre::orderBy('name')->get(),

        ]);     
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'max::255'],
            'gambar_cover' => ['nullable','image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        if ($request->hasFile('gambar_cover')) {
            $data['gambar_cover'] = $request->file('gambar_cover')->store('covers', 'public');
        }

        Buku::create($data);
        return redirect()->route('buku');
        
    }
    public function edit(Buku $buku)    
    {
        return view("buku.edit",[
            'buku'=> $buku,
            'genreList'=> Genre::orderBy('name')->get()
        ]);
        
    }

    public function show(string $id)
    {
        return 'Detail buku '.$id;
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([    
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'max::255'],
            'gambar_cover' => ['nullable','image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);
        if ($request->hasFile('gambar_cover')) {
            Storage::disk('public')->delete(($buku->gambar_cover));
        }
        $data['gambar_cover'] = $request->file('gambar_cover')->store('covers','public');
        $buku->update($data);
        return redirect()->route('buku');
        
    }

    public function destroy(Buku $buku)
    {
        if($buku->gambar_cover) {
            Storage::disk('public')->delete($buku->gambar_cover);
        }
        $buku->delete();
        return redirect()->route('buku');
    }
}
