@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Tambah Artikel</h2>

    <form action="{{ route('artikel.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <!-- JUDUL -->
        <div class="mb-3">

            <label>Judul</label>

            <input type="text"
                name="judul"
                class="form-control">

        </div>

        <!-- KATEGORI -->
        <div class="mb-3">

            <label>Kategori</label>

            <select name="kategori"
                class="form-control">

                <option>Stunting</option>
                <option>Gizi Anak</option>
                <option>Imunisasi</option>
                <option>Ibu Hamil</option>

            </select>

        </div>

        <!-- ISI -->
        <div class="mb-3">

            <label>Isi Artikel</label>

            <textarea name="isi"
                class="form-control"
                rows="5"></textarea>

        </div>

        <!-- GAMBAR -->
        <div class="mb-3">

            <label>Gambar</label>

            <input type="file"
                name="gambar"
                class="form-control">

        </div>

        <button class="btn btn-success">
            Simpan
        </button>

    </form>

</div>

@endsection