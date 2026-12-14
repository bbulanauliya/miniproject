@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Barang</h1>
<form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
    @csrf
    @method('PUT')
    @include('barang._form')
</form>
@endsection