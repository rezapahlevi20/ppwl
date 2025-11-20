@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">Produk / <span class="text-muted">Daftar Produk</span></h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Daftar Produk</h5>

            <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                    value="{{ $search ?? '' }}">
                <button class="btn btn-primary ms-2">
                    <i class="bx bx-search"></i>
                </button>
            </form>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $i => $product)
                    <tr>
                        <td>{{ $products->firstItem() + $i }}</td>

                        <td>
                            <img src="{{ asset('storage/' . $product->photo) }}"
                                 width="40"
                                 height="40"
                                 class="rounded"
                                 style="object-fit: cover;">
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>{{ Str::limit($product->description, 50) }}</td>

                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                        <td>{{ $product->stock }}</td>

                        <td>
                            <a href="#" class="btn btn-sm btn-primary">
                                <i class="bx bx-edit"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-danger">
                                <i class="bx bx-trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $products->links() }}
        </div>
    </div>

</div>
@endsection
