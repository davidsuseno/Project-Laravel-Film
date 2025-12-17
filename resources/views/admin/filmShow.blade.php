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
    <h6 class="mb-0 text-uppercase">Detail Film</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            <div class="container mt-5 mb-5">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded">
                            <div class="card-body">
                                <img src="{{ asset('/storage/film/' . $film->poster) }}" class="rounded"
                                    style="width: 100%">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm rounded">
                            <div class="card-body">
                                <h3>{{ strtoupper($film->judul) }}</h3>
                                <hr />
                                <p>{{ strtoupper($film->sutradara) }}</p>
                                <p>{{ $film->durasi }}</p>
                                <code>
                                    <p>{!! $film->sinopsis !!}</p>
                                </code>
                                <hr />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<!--end page main-->
