@extends('admin/layouts/app')
<!--start content-->
<main class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Tables</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Table</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->
    <h6 class="mb-0 text-uppercase">Ubah Film</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            <form action="{{ route('film.update', $film->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group mb-3">
                    <label class="font-weight-bold">POSTER</label>
                    <input type="file" class="form-control" name="poster">

                    @error('poster')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">JUDUL</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" name="judul"
                        value="{{ old('judul', $film->judul) }}"placeholder="Masukan Judul Film">

                    @error('judul')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">SUTRADARA</label>
                    <input type="text" class="form-control @error('sutradara') is-invalid @enderror" name="sutradara"
                        value="{{ old('sutradara', $film->sutradara) }}"placeholder="Masukan Nama Sutradara">

                    @error('sutradara')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">DURASI</label>
                    <input type="time" class="form-control @error('durasi') is-invalid @enderror" name="durasi"
                        value="{{ old('durasi', $film->durasi) }}"placeholder="Masukan Durasi Film">

                    @error('durasi')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">SINOPSIS</label>
                    <textarea class="form-control @error('sinopsis') is-invalid @enderror" name="sinopsis"
                        placeholder="Masukan Sinopsis Film">{{ old('sinopsis', $film->sinopsis) }}</textarea>

                    @error('judul')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-md btn-primary">SAVE</button>
                <button type="reset" class="btn btn-md btn-warning">RESET</button>
            </form>
        </div>
    </div>
</main>
<!--end page main-->
