@extends('layouts.app')
@section('title', 'Daftar Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-tags me-2 text-success"></i>Daftar Kategori
            <span class="badge bg-secondary ms-1">{{ $categories->total() }}</span>
        </h6>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        @if($categories->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-tags fs-1 d-block mb-2"></i>
                Belum ada kategori. <a href="{{ route('categories.create') }}">Buat kategori</a>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th>Dibuat</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $i => $category)
                    <tr>
                        <td class="text-muted">{{ $categories->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $category->slug }}</span></td>
                        <td>
                            <span class="badge bg-primary rounded-pill">{{ $category->products_count }} produk</span>
                        </td>
                        <td class="text-muted small">{{ $category->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('categories.edit', $category) }}"
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        title="Hapus"
                                        onclick="confirmDelete({{ $category->id }}, '{{ addslashes($category->name) }}', {{ $category->products_count }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $category->id }}"
                                      action="{{ route('categories.destroy', $category) }}"
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3 d-flex justify-content-between align-items-center border-top">
            <div class="text-muted small">
                Menampilkan {{ $categories->firstItem() }}-{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
            </div>
            {{ $categories->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="deleteModalBody">
                Apakah Anda yakin ingin menghapus kategori <strong id="deleteCategoryName"></strong>?
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="bi bi-trash me-1"></i>Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let deleteId = null;
function confirmDelete(id, name, productCount) {
    deleteId = id;
    document.getElementById('deleteCategoryName').textContent = name;
    const body = document.getElementById('deleteModalBody');
    if (productCount > 0) {
        body.innerHTML = `Kategori <strong>${name}</strong> memiliki <strong>${productCount} produk</strong>. Tidak bisa dihapus!`;
        document.getElementById('confirmDeleteBtn').disabled = true;
    } else {
        body.innerHTML = `Apakah Anda yakin ingin menghapus kategori <strong>${name}</strong>? Tindakan ini tidak dapat dibatalkan.`;
        document.getElementById('confirmDeleteBtn').disabled = false;
    }
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
    if (deleteId) document.getElementById('delete-form-' + deleteId).submit();
});
</script>
@endpush
