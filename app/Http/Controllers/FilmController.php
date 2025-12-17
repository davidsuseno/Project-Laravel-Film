<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;

class FilmController extends Controller
{
  public function index(): View
  {
    $film = Film::latest()->paginate(5);
    return view('admin.film', compact('film'));
  }

  public function create(): View
  {
    return view('admin.filmcreate');
  }

  public function store(Request $request): RedirectResponse
  {
    $request->validate([
      'poster'     => 'required|image|mimes:jpeg,jpg,png|max:2048',
      'judul'      => 'required|min:1',
      'sutradara'  => 'required|min:5',
      'durasi'     => 'required|date_format:H:i',
      'sinopsis'   => 'required|min:10',
    ]);

    $poster = $request->file('poster');
    $poster->storeAs('film', $poster->hashName());

    Film::create([
      'poster'     => $poster->hashName(),
      'judul'      => $request->judul,
      'sutradara'  => $request->sutradara,
      'durasi'     => $request->durasi,
      'sinopsis'   => $request->sinopsis,
    ]);

    return redirect()->route('film.index')->with(['success' => 'Data Berhasil Ditambahkan']);
  }

  public function show($id): View
  {
    $film = Film::findOrFail($id);
    return view('admin.filmShow', compact('film'));
  }

  public function edit($id): View
  {
    $film = Film::findOrFail($id);
    return view('admin.filmEdit', compact('film'));
  }

  public function update(Request $request, $id): RedirectResponse
  {
    $request->validate([
      'judul'      => 'required|min:1',
      'sutradara'  => 'required|min:5',
      'durasi'     => 'required|date_format:H:i',
      'sinopsis'   => 'required|min:10',
      'poster'     => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
    ]);

    $film = Film::findOrFail($id);

    // Jika user upload poster baru
    if ($request->hasFile('poster')) {

      // Hapus poster lama
      Storage::delete('film/' . $film->poster);

      $poster = $request->file('poster');
      $poster->storeAs('film', $poster->hashName());

      $film->update([
        'poster'     => $poster->hashName(),
        'judul'      => $request->judul,
        'sutradara'  => $request->sutradara,
        'durasi'     => $request->durasi,
        'sinopsis'   => $request->sinopsis,
      ]);
    } else {
      // Update tanpa poster
      $film->update([
        'judul'      => $request->judul,
        'sutradara'  => $request->sutradara,
        'durasi'     => $request->durasi,
        'sinopsis'   => $request->sinopsis,
      ]);
    }

    return redirect()->route('film.index')->with(['success' => 'Data Berhasil Diupdate']);
  }

  public function destroy($id): RedirectResponse
  {
    $film = Film::findOrFail($id);
    storage::delete('film/' . $film->poster);
    $film->delete();
    return redirect()->route('film.index')->with(['success' => 'Data Dihapus']);
  }
}
