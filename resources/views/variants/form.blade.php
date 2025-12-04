@extends('template')

@section('title', 'Tambah Variant')

@section('content')
<div class="container mt-5">
    <div class="col-md-6 mx-auto">
        <h4>Form Tambah Varian</h4>

        <form method="POST" action="{{ $route }}" class="border p-4">
            @csrf

            <div class="mb-3">
                <label>Product</label>
                <select name="product_id" class="form-control">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}"
                            {{ $selectedProduct == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Varian</label>
                <input type="text" name="name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Processor</label>
                <input type="text" name="processor" class="form-control">
            </div>

            <div class="mb-3">
                <label>RAM</label>
                <input type="text" name="memory" class="form-control">
            </div>

            <div class="mb-3">
                <label>Storage</label>
                <input type="text" name="storage" class="form-control">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <button class="btn btn-success w-100">Simpan</button>
        </form>
    </div>
</div>
@endsection
