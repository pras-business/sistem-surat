@extends('layouts.gymove')

@section('title', 'Edit Jenis Surat')
@section('page-title', 'Edit Jenis Surat')

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Form Edit Jenis Surat</h4>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('jenis-surat.update', $jenisSurat->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Surat <span class="text-danger">*</span></label>
                                <input type="text" name="nama_surat" class="form-control"
                                    value="{{ old('nama_surat', $jenisSurat->nama_surat) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_surat_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id }}"
                                            {{ old('kategori_surat_id', $jenisSurat->kategori_surat_id) == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kategori }} ({{ $k->timeout_menit }} menit)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control"
                                    value="{{ old('keterangan', $jenisSurat->keterangan) }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Template Surat</label>
                                <textarea name="template_surat" class="form-control" rows="10">{{ old('template_surat', $jenisSurat->template_surat) }}</textarea>
                                <small class="text-muted">Variabel: [NAMA], [NIK], [ALAMAT], [TEMPAT_LAHIR],
                                    [TANGGAL_LAHIR], [JENIS_KELAMIN], [AGAMA], [PEKERJAAN], [STATUS_KAWIN], [NOMOR_SURAT],
                                    [TANGGAL]</small>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" class="form-check-input" id="is_active"
                                        {{ old('is_active', $jenisSurat->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Aktif (dapat dipilih user)</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('jenis-surat.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
