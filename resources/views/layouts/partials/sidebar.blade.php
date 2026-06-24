<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">

            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            {{-- Khusus role Operator/Admin --}}
            <li>
                <a href="{{ route('penduduk.index') }}" class="ai-icon">
                    <i class="flaticon-381-television"></i>
                    <span class="nav-text">Data Penduduk</span>
                </a>
            </li>

            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-notepad"></i>
                    <span class="nav-text">Antrian Pengajuan Surat</span>
                </a>
            </li>

            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-controls-3"></i>
                    <span class="nav-text">Validasi &amp; Generate Surat</span>
                </a>
            </li>

            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-layer-1"></i>
                    <span class="nav-text">Template Surat</span>
                </a>
            </li>

            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-briefcase"></i>
                    <span class="nav-text">Arsip Digital Surat</span>
                </a>
            </li>

            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-internet"></i>
                    <span class="nav-text">Validasi QR Surat</span>
                </a>
            </li>

            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-settings-2"></i>
                    <span class="nav-text">Manajemen Role/User</span>
                </a>
            </li>

            {{-- Khusus role Kepala Desa --}}
            <li>
                <a href="#" class="ai-icon">
                    <i class="flaticon-381-heart"></i>
                    <span class="nav-text">Tanda Tangan Digital</span>
                </a>
            </li>

        </ul>

        <div class="copyright">
            <p><strong>Sistem Surat Menyurat</strong> © {{ date('Y') }}</p>
        </div>
    </div>
</div>
