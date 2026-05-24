@extends('layouts.admin')

@section('content')
<div class="container">

    <h3 class="mb-4">Tambah Tag</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tags.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Tag</label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('tags.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection