@extends('layouts.gymove')

@section('title', 'Data Penduduk')
@section('page-title', 'Data Penduduk')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Daftar Data Penduduk</h4>
                    <div>
                        <a href="{{ route('penduduk.import.form') }}" class="btn btn-success btn-sm me-2">
                            Import Excel
                        </a>
                        <a href="{{ route('penduduk.create') }}" class="btn btn-primary btn-sm">
                            + Tambah Penduduk
                        </a>
                    </div>
                </div>
                <div class="card-body">

                    

                    {{-- Notifikasi sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Tempat, Tgl Lahir</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Alamat</th>
                                    <th>Status Kawin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penduduk as $index => $p)
                                    <tr>
                                        <td>{{ $penduduk->firstItem() + $index }}</td>
                                        <td>{{ $p->nik }}</td>
                                        <td>{{ $p->nama }}</td>
                                        <td>{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir->format('d/m/Y') }}</td>
                                        <td>{{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                        <td>{{ $p->alamat }}</td>
                                        <td>{{ $p->status_kawin }}</td>
                                        <td>
                                            <a href="{{ route('penduduk.edit', $p->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('penduduk.destroy', $p->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Belum ada data penduduk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-3">
                        {{ $penduduk->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
