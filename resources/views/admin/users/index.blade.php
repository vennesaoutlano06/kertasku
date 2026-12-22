@extends('layouts.app')

@section('title', 'Kelola Pengguna - KertasKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Kelola Pengguna</h4>
        <small class="text-muted">Daftar akun admin dan nasabah KertasKu</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success btn-sm">+ Tambah Pengguna</a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger py-2">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td class="ps-3">{{ $index + 1 }}</td>
                            <td>
                                {{ $user->name }}
                                @if ($user->id === auth()->id())
                                    <span class="badge bg-info text-dark ms-1">Akun Anda</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->no_hp ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-success' : 'bg-secondary' }} text-uppercase">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>

                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline js-delete-form" data-user-name="{{ $user->name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pop-up Notifikasi Sukses --}}
@if (session('success'))
    <div id="kuSuccessPopup" class="ku-popup-overlay" role="dialog" aria-modal="true" aria-labelledby="kuSuccessTitle">
        <div class="ku-popup-card text-center shadow">
            <div class="ku-icon-wrap mx-auto mb-3">
                <svg class="ku-icon" viewBox="0 0 52 52" aria-hidden="true">
                    <circle class="ku-icon-circle ku-stroke-success" cx="26" cy="26" r="24" fill="none" />
                    <path class="ku-checkmark-check ku-stroke-success" fill="none" d="M14.5 27.5l7.5 7.5 15.5-16" />
                </svg>
            </div>
            <h5 id="kuSuccessTitle" class="fw-bold text-dark mb-2">Berhasil!</h5>
            <p class="text-muted mb-4">{{ session('success') }}</p>
            <button type="button" id="kuSuccessClose" class="btn btn-success px-4">OK</button>
        </div>
    </div>
@endif

{{-- Pop-up Konfirmasi Hapus --}}
<div id="kuDeletePopup" class="ku-popup-overlay" role="dialog" aria-modal="true" aria-labelledby="kuDeleteTitle" hidden>
    <div class="ku-popup-card text-center shadow">
        <div class="ku-icon-wrap mx-auto mb-3">
            <svg class="ku-icon" viewBox="0 0 52 52" aria-hidden="true">
                <circle class="ku-icon-circle ku-stroke-danger" cx="26" cy="26" r="24" fill="none" />
                <path class="ku-warning-line ku-stroke-danger" fill="none" d="M26 15v13" />
                <circle class="ku-warning-dot" cx="26" cy="35.5" r="2.2" fill="#dc3545" />
            </svg>
        </div>
        <h5 id="kuDeleteTitle" class="fw-bold text-dark mb-2">Hapus Pengguna?</h5>
        <p class="text-muted mb-4">
            Yakin ingin menghapus pengguna <strong id="kuDeleteUserName" class="text-dark"></strong>? Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" id="kuDeleteCancel" class="btn btn-outline-secondary px-4">Batal</button>
            <button type="button" id="kuDeleteConfirm" class="btn btn-danger px-4">Ya, Hapus</button>
        </div>
    </div>
</div>

<style>
    .ku-popup-overlay {
        position: fixed;
        inset: 0;
        z-index: 1055;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(2px);
        animation: kuFadeIn 0.2s ease-out forwards;
    }

    .ku-popup-overlay[hidden] {
        display: none;
    }

    .ku-popup-overlay.is-closing {
        animation: kuFadeOut 0.2s ease-in forwards;
    }

    .ku-popup-card {
        width: 100%;
        max-width: 370px;
        background: #ffffff;
        border-radius: 1rem;
        padding: 2rem 1.5rem 1.5rem;
        animation: kuPopIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    .ku-popup-overlay.is-closing .ku-popup-card {
        animation: kuPopOut 0.2s ease-in forwards;
    }

    .ku-icon-wrap,
    .ku-icon {
        width: 72px;
        height: 72px;
        display: block;
    }

    .ku-stroke-success {
        stroke: #198754;
    }

    .ku-stroke-danger {
        stroke: #dc3545;
    }

    .ku-icon-circle {
        stroke-width: 3;
        stroke-dasharray: 151;
        stroke-dashoffset: 151;
        animation: kuStroke 0.45s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }

    .ku-checkmark-check {
        stroke-width: 3.5;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 35;
        stroke-dashoffset: 35;
        animation: kuStroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.35s forwards;
    }

    .ku-warning-line {
        stroke-width: 3.5;
        stroke-linecap: round;
        stroke-dasharray: 15;
        stroke-dashoffset: 15;
        animation: kuStroke 0.25s cubic-bezier(0.65, 0, 0.45, 1) 0.3s forwards;
    }

    .ku-warning-dot {
        opacity: 0;
        transform-origin: 26px 35.5px;
        animation: kuDotPop 0.2s ease-out 0.5s forwards;
    }

    @keyframes kuFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes kuFadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    @keyframes kuPopIn {
        from {
            opacity: 0;
            transform: scale(0.7) translateY(12px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes kuPopOut {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(0.85);
        }
    }

    @keyframes kuStroke {
        to { stroke-dashoffset: 0; }
    }

    @keyframes kuDotPop {
        from {
            opacity: 0;
            transform: scale(0);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<script>
    (function () {
        // --- Pop-up Notifikasi Sukses ---
        const successOverlay = document.getElementById('kuSuccessPopup');
        const successCloseBtn = document.getElementById('kuSuccessClose');

        function closeSuccessPopup() {
            if (!successOverlay || successOverlay.classList.contains('is-closing')) return;
            successOverlay.classList.add('is-closing');
            setTimeout(() => successOverlay.remove(), 200);
        }

        if (successOverlay && successCloseBtn) {
            successCloseBtn.focus();
            successCloseBtn.addEventListener('click', closeSuccessPopup);
            successOverlay.addEventListener('click', (e) => {
                if (e.target === successOverlay) closeSuccessPopup();
            });
        }

        // --- Pop-up Konfirmasi Hapus ---
        const deleteOverlay = document.getElementById('kuDeletePopup');
        const deleteUserName = document.getElementById('kuDeleteUserName');
        const deleteCancelBtn = document.getElementById('kuDeleteCancel');
        const deleteConfirmBtn = document.getElementById('kuDeleteConfirm');

        let pendingForm = null;
        let deleteCloseTimer = null;

        function openDeletePopup(form) {
            clearTimeout(deleteCloseTimer);
            pendingForm = form;
            deleteUserName.textContent = form.dataset.userName || 'ini';
            deleteConfirmBtn.disabled = false;
            deleteConfirmBtn.textContent = 'Ya, Hapus';
            deleteOverlay.classList.remove('is-closing');
            deleteOverlay.hidden = false;
            deleteCancelBtn.focus();
        }

        function closeDeletePopup() {
            if (deleteOverlay.hidden || deleteOverlay.classList.contains('is-closing')) return;
            deleteOverlay.classList.add('is-closing');
            pendingForm = null;
            deleteCloseTimer = setTimeout(() => {
                deleteOverlay.hidden = true;
                deleteOverlay.classList.remove('is-closing');
            }, 200);
        }

        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                openDeletePopup(form);
            });
        });

        deleteCancelBtn.addEventListener('click', closeDeletePopup);
        deleteOverlay.addEventListener('click', (e) => {
            if (e.target === deleteOverlay) closeDeletePopup();
        });

        deleteConfirmBtn.addEventListener('click', () => {
            if (!pendingForm) return;
            const formToSubmit = pendingForm;
            pendingForm = null;
            deleteConfirmBtn.disabled = true;
            deleteConfirmBtn.textContent = 'Menghapus...';
            formToSubmit.submit();
        });

        // --- Tutup pop-up yang sedang terbuka dengan tombol Esc ---
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            if (!deleteOverlay.hidden) {
                closeDeletePopup();
            } else if (successOverlay && successOverlay.isConnected) {
                closeSuccessPopup();
            }
        });
    })();
</script>
@endsection