@extends('layouts.admin')

@section('title', 'Buat Resep')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dokter.antrian') }}">Antrian</a></li>
    <li class="breadcrumb-item active">Buat Resep</li>
@endsection

@section('content')

<x-page-header 
    title="Buat Resep"
    subtitle="Pasien: {{ $record->patient->nama_lengkap }} ({{ $record->patient->no_rm }})" />

<form action="{{ route('dokter.prescriptions.store', $record) }}" method="POST" id="resepForm">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Daftar Obat</h6>

                    <div id="itemsContainer">
                        {{-- Row template (hidden) --}}
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahObat">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Obat
                    </button>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Catatan Resep</h6>
                    <textarea name="catatan" rows="2" class="form-control" 
                              placeholder="Catatan untuk apoteker...">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Total Resep</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total</span>
                        <h4 class="fw-bold mb-0" id="totalResep">Rp 0</h4>
                    </div>
                    <hr>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Resep
                        </button>
                        <a href="{{ route('dokter.medical-records.edit', $record->registration_id) }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- TEMPLATE ROW OBAT --}}
<template id="itemTemplate">
    <div class="item-row border rounded p-2 mb-2 bg-light">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="small">Obat</label>
                <select class="form-select form-select-sm" name="items[__INDEX__][medicine_id]" required>
                    <option value="">-- Pilih Obat --</option>
                    @foreach($medicines as $m)
                        <option value="{{ $m->id }}" data-harga="{{ $m->harga_jual }}" data-stok="{{ $m->stok }}">
                            {{ $m->nama }} — Rp {{ number_format($m->harga_jual, 0, ',', '.') }} (stok: {{ $m->stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">Jumlah</label>
                <input type="number" name="items[__INDEX__][jumlah]" min="1" value="1" class="form-control form-control-sm input-jumlah" required>
            </div>
            <div class="col-md-4">
                <label class="small">Aturan Pakai</label>
                <input type="text" name="items[__INDEX__][aturan_pakai]" class="form-control form-control-sm" 
                       placeholder="3x1 sesudah makan" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-row">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
        <div class="small text-end text-muted mt-1 subtotal-text">Subtotal: Rp 0</div>
    </div>
</template>

@endsection

@push('scripts')
<script>
let index = 0;

function addRow() {
    const template = document.getElementById('itemTemplate').innerHTML;
    const html = template.replace(/__INDEX__/g, index);
    $('#itemsContainer').append(html);
    index++;
    updateTotal();
}

function updateTotal() {
    let total = 0;
    $('.item-row').each(function() {
        const row = $(this);
        const select = row.find('select[name*="[medicine_id]"]');
        const harga = parseFloat(select.find(':selected').data('harga')) || 0;
        const jumlah = parseInt(row.find('.input-jumlah').val()) || 0;
        const subtotal = harga * jumlah;
        row.find('.subtotal-text').text('Subtotal: Rp ' + subtotal.toLocaleString('id-ID'));
        total += subtotal;
    });
    $('#totalResep').text('Rp ' + total.toLocaleString('id-ID'));
}

$(document).ready(() => {
    // Tambah 1 row default
    addRow();

    $('#btnTambahObat').on('click', addRow);

    $(document).on('click', '.btn-hapus-row', function() {
        if ($('.item-row').length > 1) {
            $(this).closest('.item-row').remove();
            updateTotal();
        } else {
            Swal.fire('Minimal 1 obat', 'Resep harus berisi minimal 1 obat', 'warning');
        }
    });

    $(document).on('change', 'select[name*="[medicine_id]"], .input-jumlah', updateTotal);
});
</script>
@endpush