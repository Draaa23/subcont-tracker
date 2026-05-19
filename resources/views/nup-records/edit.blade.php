@extends('layouts.app')

@section('content')

<h1>EDIT DATA NUP</h1>

<div class="form-card">
    <form action="{{ route('nup-records.update', $nupRecord->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="nup" value="{{ $nupRecord->nup }}" required>

        <input type="text" name="part_no" value="{{ $nupRecord->part_no }}" required>

        <input type="number" name="ok_qty" value="{{ $nupRecord->ok_qty }}" required>

        <input type="date" name="tgl_masuk" value="{{ $nupRecord->tgl_masuk }}" required>

        <button type="submit">Update</button>

        <a href="{{ route('nup-records.index') }}">
            <button type="button">Kembali</button>
        </a>
    </form>
</div>

@endsection