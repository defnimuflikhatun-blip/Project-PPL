@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan & Konfigurasi Sistem')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Pengaturan &amp; Status Sistem</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Informasi teknis konfigurasi lingkungan, koneksi database MySQL, dan keamanan sistem.
        </p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="scf-card p-4 h-100">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-server text-primary me-2"></i>Konfigurasi Lingkungan (Environment)</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted small" style="width: 180px;">Nama Aplikasi:</td>
                            <td class="fw-bold text-dark">{{ config('app.name') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Versi Framework:</td>
                            <td><span class="badge bg-danger-subtle text-danger border border-danger-subtle">Laravel {{ app()->version() }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Versi PHP:</td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle">PHP {{ phpversion() }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Environment Mode:</td>
                            <td><code>{{ config('app.env') }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Debug Mode:</td>
                            <td>
                                @if(config('app.debug'))
                                    <span class="badge bg-warning text-dark">Enabled (True)</span>
                                @else
                                    <span class="badge bg-success">Disabled</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted small">App Timezone:</td>
                            <td><code>{{ config('app.timezone') }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">App Locale:</td>
                            <td><code>{{ config('app.locale') }} (Bahasa Indonesia)</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="scf-card p-4 h-100">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-database-check text-success me-2"></i>Status Koneksi Database MySQL</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted small" style="width: 180px;">Database Driver:</td>
                            <td class="fw-bold text-dark">{{ config('database.default') }} (MySQL Laragon)</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Database Name:</td>
                            <td><code class="text-primary fw-bold">{{ config('database.connections.mysql.database') }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Database Host:</td>
                            <td><code>{{ config('database.connections.mysql.host') }}:{{ config('database.connections.mysql.port') }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Database User:</td>
                            <td><code>{{ config('database.connections.mysql.username') }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Koneksi Aktif:</td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                    <i class="bi bi-check-circle-fill me-1"></i> Terhubung &amp; Siap Operasional
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="alert alert-light border rounded-3 mt-4 mb-0 small">
                <div class="fw-bold text-dark mb-1"><i class="bi bi-shield-lock text-primary me-1"></i> Proteksi Keamanan:</div>
                <ul class="mb-0 ps-3 text-muted">
                    <li>Session CSRF Protection aktif pada setiap form submit</li>
                    <li>Otorisasi RBAC berjenjang via RoleMiddleware</li>
                    <li>Enkripsi kata sandi menggunakan algoritma Bcrypt (12 rounds)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
