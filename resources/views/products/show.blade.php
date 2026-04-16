@extends('layouts.app')
@section('title', 'Detail Produk - ' . $product->name)
@section('page-title', 'Detail Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-box me-2 text-primary"></i>{{ $product->name }}</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    {{-- Gambar Produk --}}
                    <div class="col-md-5">
                        @if($product->image)
                            <img src="{{ asset('storage/products/' . $product->image) }}"
                                 class="img-fluid rounded-3 w-100" style="max-height:300px;object-fit:cover;"
                                 alt="{{ $product->name }}">
                        @else
                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                 style="height:250px">
                                <div class="text-center text-muted">
                                    <i class="bi bi-image fs-1 d-block mb-2"></i>
                                    <span class="small">Tidak ada gambar</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Info Produk --}}
                    <div class="col-md-7">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-semibold text-muted ps-0" width="130">Nama Produk</td>
                                <td class="fw-bold fs-5">{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted ps-0">Harga</td>
                                <td>
                                    <span class="fs-4 fw-bold text-primary">{{ $product->formatted_price }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted ps-0">Kategori</td>
                                <td>
                                    <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted ps-0">Ditambahkan</td>
                                <td class="text-muted">{{ $product->created_at->format('d F Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted ps-0">Diperbarui</td>
                                <td class="text-muted">{{ $product->updated_at->format('d F Y, H:i') }}</td>
                            </tr>
                        </table>

                        @if($product->description)
                            <div class="mt-2">
                                <p class="fw-semibold text-muted mb-1">Keterangan:</p>
                                <p class="mb-0" style="white-space:pre-wrap">{{ $product->description }}</p>
                            </div>
                        @else
                            <p class="text-muted fst-italic small">Tidak ada keterangan.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
