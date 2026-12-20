@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 shadow-sm mb-3" role="alert" style="font-size: 0.84rem; border: 1px solid #b8ebd0; background: #e6f8ef; color: #065f46;">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 shadow-sm mb-3" role="alert" style="font-size: 0.84rem; border: 1px solid #fecaca; background: #fef2f2; color: #991b1b;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert" style="font-size: 0.82rem; border: 1px solid #fecaca; background: #fef2f2; color: #991b1b;">
        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>Mohon periksa kembali data berikut:</span>
        </div>
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
