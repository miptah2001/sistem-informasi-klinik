@extends('layouts.admin')

@section('title', 'Edit Resep')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dokter.antrian') }}">Antrian</a></li>
    <li class="breadcrumb-item active">Edit Resep</li>
@endsection

@section('content')

<x-page-header 
    title="Edit Resep"
    subtitle="{{ $prescription->kode_resep }} — {{ $prescription->medicalRecord->patient->nama_lengkap }}" />

<form action="{{ route('dokter.prescriptions.update', $prescription) }}" method="POST" id="resepForm">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Daftar Obat</h6>
                    <div id="itemsContainer"></div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahObat">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Obat
                    </button>
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Catatan</h6>
                    <textarea name="catatan" rows="2" class="form-control">{{ $prescription->catatan }}</textarea>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Total</h6>
                    <h4 class="fw-bold" id="totalResep">Rp 0</h4>
                    <hr>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('dokter.medical-records.edit', $prescription->medical_record_id) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<template id="itemTemplate">
    <div class="item-row border rounded p-2 mb-2 bg-light">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="small">Obat</label>
                <select class="form-select form-select-sm" name="items[__INDEX__][medicine_id]" required>
                    <option value="">-- Pilih Obat --</option>
                    @foreach($medicines as $m)
                        <option value="{{ $m->id }}" data-harga="{{ $m->harga_jual }}">
                            {{ $m->nama }} — Rp {{ number_format($m->harga_jual, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">Jumlah</label>
                <input type="number" name="items[__INDEX__][jumlah]" min="1" class="form-control form-control-sm input-jumlah" required>
            </div>
            <div class="col-md-4">
                <label class="small">Aturan Pakai</label>
                <input type="text" name="items[__INDEX__][aturan_pakai]" class="form-control form-control-sm" required>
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

function addRow(data = null) {
    const template = document.getElementById('itemTemplate').innerHTML;
    const html = template.replace(/__INDEX__/g, index);
    $('#itemsContainer').append(html);

    if (data) {
        const row = $('.item-row').last();
        row.find('select').val(data.medicine_id);
        row.find('.input-jumlah').val(data.jumlah);
        row.find('input[name*="[aturan_pakai]"]').val(data.aturan_pakai);
    }
    index++;
    updateTotal();
}

function updateTotal() {
    let total = 0;
    $('.item-row').each(function() {
        const row = $(this);
        const harga = parseFloat(row.find('select :selected').data('harga')) || 0;
        const jumlah = parseInt(row.find('.input-jumlah').val()) || 0;
        const subtotal = harga * jumlah;
        row.find('.subtotal-text').text('Subtotal: Rp ' + subtotal.toLocaleString('id-ID'));
        total += subtotal;
    });
    $('#totalResep').text('Rp ' + total.toLocaleString('id-ID'));
}

$(document).ready(() => {
    // Load existing items
    @foreach($prescription->items as $item)
        addRow({
            medicine_id: {{ $item->medicine_id }},
            jumlah: {{ $item->jumlah }},
            aturan_pakai: @json($item->aturan_pakai),
        });
    @endforeach

    if ($('.item-row').length === 0) addRow();

    $('#btnTambahObat').on('click', () => addRow());
    $(document).on('click', '.btn-hapus-row', function() {
        if ($('.item-row').length > 1) {
            $(this).closest('.item-row').remove();
            updateTotal();
        }
    });
    $(document).on('change', 'select[name*="[medicine_id]"], .input-jumlah', updateTotal);
});
</script>
@endpush