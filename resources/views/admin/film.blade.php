@extends('admin/layouts/app')

<main class="page-content">

    <h6 class="mb-0 text-uppercase">DataTable Example</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            <a href="{{ route('film.create') }}" class="btn btn-md btn-success mb-3">Tambah data</a>

            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Poster</th>
                            <th>Judul</th>
                            <th>Sutradara</th>
                            <th>Durasi</th>
                            <th>Pilihan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($film as $item)
                            <tr>
                                <td class="text-center">
                                    <img src="{{ asset('/storage/film/' . $item->poster) }}" 
                                         class="rounded" style="width:150px">
                                </td>

                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->sutradara }}</td>
                                <td>{{ $item->durasi }}</td>

                                <td class="text-center">
                                    <form id="delete-form-{{ $item->id }}"
                                          action="{{ route('film.destroy', $item->id) }}"
                                          method="POST">

                                        <a href="{{ route('film.show', $item->id) }}" 
                                           class="btn btn-sm btn-dark">SHOW</a>

                                        <a href="{{ route('film.edit', $item->id) }}" 
                                           class="btn btn-sm btn-info">EDIT</a>

                                        @csrf
                                        @method('DELETE')

                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="confirmDelete({{ $item->id }})">
                                            DELETE
                                        </button>

                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="alert alert-danger text-center">
                                        Data Film Masih Kosong
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</main>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Data yang dihapus tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>


