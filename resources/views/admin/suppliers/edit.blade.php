@extends('layouts.admin')
@section('title', 'Edit Supplier')

@section('content')
<x-page-header title="Edit Supplier: {{ $supplier->nama }}" />

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.suppliers.update', $supplier) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Nama Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ $supplier->nama }}" required>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" value="{{ $supplier->contact_person }}">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ $supplier->telepon }}">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $supplier->email }}">
                </div>
                <div class="col-12">
                    <label class="fw-bold mb-2">Alamat</label>
                    <textarea name="alamat" rows="3" class="form-control">{{ $supplier->alamat }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">Simpan Perubahan</button>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection