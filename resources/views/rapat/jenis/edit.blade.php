@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Rapat</li>
            <li class="breadcrumb-item"><a href="{{ route('rapat.jenis') }}">Jenis Rapat</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <h4>Edit Jenis Rapat</h4>
    <form action="{{ route('rapat.jenis.update', $jenis->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('rapat.jenis._form')
    </form>
</div>
@endsection
