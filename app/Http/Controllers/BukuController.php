<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class BukuController extends Controller
{
    private const COVER_DIRECTORY = 'buku/cover';

    public function index()
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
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
        $data = $request->validate(
            $this->rules(coverIsRequired: true),
            $this->messages(),
        );

        $data['gambar_cover'] = $request->file('gambar_cover')->store(self::COVER_DIRECTORY, 'public');

        try {
            Buku::create($data);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($data['gambar_cover']);

            throw $exception;
        }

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
        $data = $request->validate(
            $this->rules(coverIsRequired: false),
            $this->messages(),
        );

        $previousCoverPath = $buku->gambar_cover;
        $newCoverPath = null;

        // Tanpa unggahan baru, kolom gambar_cover tidak disentuh sehingga cover lama dipertahankan.
        unset($data['gambar_cover']);

        if ($request->hasFile('gambar_cover')) {
            $newCoverPath = $request->file('gambar_cover')->store(self::COVER_DIRECTORY, 'public');
            $data['gambar_cover'] = $newCoverPath;
        }

        try {
            $buku->update($data);
        } catch (Throwable $exception) {
            if ($newCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $exception;
        }

        // File lama baru dihapus setelah data baru berhasil disimpan.
        if ($newCoverPath && filled($previousCoverPath)) {
            Storage::disk('public')->delete($previousCoverPath);
        }

        return redirect()->route('buku');
        
    }

    public function downloadCover(Buku $buku)
    {
        $coverPath = $buku->gambar_cover;

        abort_if(
            blank($coverPath) || ! Storage::disk('public')->exists($coverPath),
            404,
        );

        $extension = pathinfo($coverPath, PATHINFO_EXTENSION);
        $slug = Str::slug($buku->judul) ?: 'buku-'.$buku->id;

        return Storage::disk('public')->download($coverPath, 'cover-'.$slug.'.'.$extension);
    }

    public function destroy(Buku $buku)
    {
        if($buku->gambar_cover) {
            Storage::disk('public')->delete($buku->gambar_cover);
        }
        $buku->delete();
        return redirect()->route('buku');
    }

    private function rules(bool $coverIsRequired): array
    {
        return [
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => [
                $coverIsRequired ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'genre_id.required' => 'Genre wajib dipilih.',
            'genre_id.exists' => 'Genre yang dipilih tidak valid.',
            'gambar_cover.required' => 'Cover buku wajib diunggah.',
            'gambar_cover.file' => 'Cover buku harus berupa file.',
            'gambar_cover.uploaded' => 'Cover buku gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'gambar_cover.mimes' => 'Cover buku harus berformat JPG, JPEG, PNG, atau WebP.',
            'gambar_cover.max' => 'Ukuran cover buku maksimal 2 MB.',
        ];
    }
}
