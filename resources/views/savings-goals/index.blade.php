@extends('layouts.app')

@section('title', 'Target Tabungan')
@section('body-class', 'crud-layout')

@section('content')
<div class="crud-page-header">
    <div>
        <h1>Target Tabungan</h1>
        <p>Kelola rencana dan progres target tabungan Anda</p>
    </div>

    <button type="button" class="btn btn-crud-add" id="btnTambahTarget">
        <i class="bi bi-plus-lg"></i> Tambah Target
    </button>
</div>

<section class="crud-card">
    <div class="table-responsive">
        <table class="table crud-table-clean">
            <thead>
                <tr>
                    <th style="width: 70px">No</th>
                    <th>Nama Target</th>
                    <th>Terkumpul</th>
                    <th>Target</th>
                    <th style="min-width: 150px">Progress</th>
                    <th>Tanggal Target</th>
                    <th class="text-end" style="width: 170px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($goals as $goal)
                    @php
                        $progress = min(100, $goal->target_amount > 0 ? ($goal->current_amount / $goal->target_amount) * 100 : 0);
                    @endphp
                    <tr>
                        <td>{{ $goals->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $goal->name }}</div>
                            @if($goal->description)
                                <small class="text-secondary">{{ $goal->description }}</small>
                            @endif
                        </td>
                        <td class="text-nowrap">Rp{{ number_format($goal->current_amount, 0, ',', '.') }}</td>
                        <td class="text-nowrap">Rp{{ number_format($goal->target_amount, 0, ',', '.') }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px; border-radius: 999px;">
                                    <div class="progress-bar bg-success" style="width: {{ $progress }}%"></div>
                                </div>
                                <span class="small fw-semibold">{{ number_format($progress, 0) }}%</span>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            {{ $goal->target_date ? $goal->target_date->format('d M Y') : '-' }}
                        </td>
                        <td class="text-end">
                            <div class="crud-action-group">
                                <button
                                    type="button"
                                    class="btn btn-crud-edit btn-edit-goal"
                                    data-action="{{ route('target.update', $goal) }}"
                                    data-name="{{ $goal->name }}"
                                    data-target-amount="{{ (float) $goal->target_amount }}"
                                    data-current-amount="{{ (float) $goal->current_amount }}"
                                    data-target-date="{{ $goal->target_date ? $goal->target_date->format('Y-m-d') : '' }}"
                                    data-description="{{ $goal->description }}"
                                >
                                    Edit
                                </button>

                                <form action="{{ route('target.destroy', $goal) }}" method="POST" data-confirm>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-crud-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            Belum ada target tabungan. Klik "Tambah Target" untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="crud-card-footer">
        <span>
            Menampilkan {{ $goals->firstItem() ?? 0 }} - {{ $goals->lastItem() ?? 0 }} dari {{ $goals->total() }} data
        </span>

        @if($goals->hasPages())
            <div class="crud-pagination-wrap">
                {{ $goals->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>

{{-- Modal Tambah & Edit Target Tabungan --}}
<div class="modal fade crud-modal" id="goalModal" tabindex="-1" aria-labelledby="goalModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="goalForm" method="POST" action="{{ route('target.store') }}">
                @csrf
                <input type="hidden" name="_method" id="goalMethod" value="POST">
                <input type="hidden" name="modal_mode" id="goalModalMode" value="{{ old('modal_mode', 'create') }}">
                <input type="hidden" name="edit_action" id="goalEditAction" value="{{ old('edit_action') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="goalModalTitle">Tambah Target Tabungan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="goalName" class="form-label">Nama Target</label>
                        <input
                            type="text"
                            id="goalName"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Dana Darurat"
                            value="{{ old('name') }}"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="goalTargetAmount" class="form-label">Target Nominal (Rp)</label>
                            <input
                                type="number"
                                id="goalTargetAmount"
                                name="target_amount"
                                min="1"
                                step="any"
                                class="form-control @error('target_amount') is-invalid @enderror"
                                value="{{ old('target_amount') }}"
                                required
                            >
                            @error('target_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label for="goalCurrentAmount" class="form-label">Sudah Terkumpul (Rp)</label>
                            <input
                                type="number"
                                id="goalCurrentAmount"
                                name="current_amount"
                                min="0"
                                step="any"
                                class="form-control @error('current_amount') is-invalid @enderror"
                                value="{{ old('current_amount', 0) }}"
                                required
                            >
                            @error('current_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="goalTargetDate" class="form-label">Tanggal Target</label>
                        <input
                            type="date"
                            id="goalTargetDate"
                            name="target_date"
                            class="form-control @error('target_date') is-invalid @enderror"
                            value="{{ old('target_date') }}"
                        >
                        @error('target_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="goalDescription" class="form-label">Deskripsi</label>
                        <textarea
                            id="goalDescription"
                            name="description"
                            rows="2"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Catatan singkat target tabungan"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-modal-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const goalModalEl = document.getElementById('goalModal');
    const goalModal = new bootstrap.Modal(goalModalEl);
    const goalForm = document.getElementById('goalForm');
    const goalMethod = document.getElementById('goalMethod');
    const goalModalMode = document.getElementById('goalModalMode');
    const goalEditAction = document.getElementById('goalEditAction');
    const goalModalTitle = document.getElementById('goalModalTitle');

    const inputGoalName = document.getElementById('goalName');
    const inputGoalTarget = document.getElementById('goalTargetAmount');
    const inputGoalCurrent = document.getElementById('goalCurrentAmount');
    const inputGoalDate = document.getElementById('goalTargetDate');
    const inputGoalDesc = document.getElementById('goalDescription');

    document.getElementById('btnTambahTarget').addEventListener('click', function () {
        goalForm.action = "{{ route('target.store') }}";
        goalMethod.value = 'POST';
        goalModalMode.value = 'create';
        goalEditAction.value = '';
        goalModalTitle.textContent = 'Tambah Target Tabungan';

        inputGoalName.value = '';
        inputGoalTarget.value = '';
        inputGoalCurrent.value = '0';
        inputGoalDate.value = '';
        inputGoalDesc.value = '';

        goalModal.show();
    });

    document.querySelectorAll('.btn-edit-goal').forEach(function (button) {
        button.addEventListener('click', function () {
            goalForm.action = this.dataset.action;
            goalMethod.value = 'PUT';
            goalModalMode.value = 'edit';
            goalEditAction.value = this.dataset.action;
            goalModalTitle.textContent = 'Edit Target Tabungan';

            inputGoalName.value = this.dataset.name;
            inputGoalTarget.value = this.dataset.targetAmount;
            inputGoalCurrent.value = this.dataset.currentAmount;
            inputGoalDate.value = this.dataset.targetDate;
            inputGoalDesc.value = this.dataset.description || '';

            goalModal.show();
        });
    });

    @if($errors->any() && old('modal_mode'))
        if ("{{ old('modal_mode') }}" === 'edit' && "{{ old('edit_action') }}") {
            goalForm.action = "{{ old('edit_action') }}";
            goalMethod.value = 'PUT';
            goalModalTitle.textContent = 'Edit Target Tabungan';
        }
        goalModal.show();
    @endif
</script>
@endpush
