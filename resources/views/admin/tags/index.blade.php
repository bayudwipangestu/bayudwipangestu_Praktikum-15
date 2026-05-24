@extends('layouts.admin')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Tag</h3>

        <a href="{{ route('tags.create') }}" class="btn btn-primary">
            Tambah Tag
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="10%">No</th>
                <th>Nama Tag</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($tags as $key => $tag)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $tag->name }}</td>

                    <td>
                        <a href="{{ route('tags.edit', $tag->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('tags.destroy', $tag->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data?')">
                                Hapus
                            </button>

                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Data tag belum tersedia
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection