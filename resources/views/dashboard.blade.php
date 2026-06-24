@extends('layouts.gymove')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <p class="fs-14 mb-2">Pengajuan Hari Ini</p>
                    <span class="fs-24 font-w600 text-black">0</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <p class="fs-14 mb-2">Pengajuan Bulan Ini</p>
                    <span class="fs-24 font-w600 text-black">0</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <p class="fs-14 mb-2">Surat Keluar</p>
                    <span class="fs-24 font-w600 text-black">0</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <p class="fs-14 mb-2">Total Arsip Surat</p>
                    <span class="fs-24 font-w600 text-black">0</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-black fs-20">Selamat Datang di Sistem Surat Menyurat</h4>
                </div>
                <div class="card-body">
                    <p>Ini adalah halaman dashboard. Konten lain akan ditambahkan secara bertahap.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
