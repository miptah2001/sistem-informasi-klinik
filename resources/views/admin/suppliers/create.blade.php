@extends('layouts.admin')
@section('title', 'Tambah Supplier')

@section('content')
<x-page-header title="Tambah Supplier" />

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.suppliers.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Nama Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Contact Person</label>
                    <input type="text" name="contact_person" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Telepon</label>
                    <input type="text" name="telepon" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-12">
                    <label class="fw-bold mb-2">Alamat</label>
                    <textarea name="alamat" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">Simpan</button>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection