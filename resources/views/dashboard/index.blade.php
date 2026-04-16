@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:#e8f4fd">
                    <i class="bi bi-box-seam fs-3 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Produk</div>
                    <div class="fs-2 fw-bold">{{ $totalProducts }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:#e8fdf0">
                    <i class="bi bi-tags fs-3 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Kategori</div>
                    <div class="fs-2 fw-bold">{{ $totalCategories }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:#fff3cd">
                    <i class="bi bi-person-circle fs-3 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Login sebagai</div>
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <div class="text-muted small">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Produk Terbaru</h6>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if($latestProducts->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada produk. <a href="{{ route('products.create') }}">Tambah sekarang</a>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Tanggal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestProducts as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/products/' . $product->image) }}"
                                     class="product-img" alt="{{ $product->name }}">
                            @else
                                <div class="product-img bg-light d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td><span class="badge bg-primary rounded-pill">{{ $product->category->name }}</span></td>
                        <td class="fw-semibold text-success">{{ $product->formatted_price }}</td>
                        <td class="text-muted small">{{ $product->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
