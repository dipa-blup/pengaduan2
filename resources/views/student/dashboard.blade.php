@extends('layouts.student')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-4 text-gray-800">
                <i class="fas fa-tachometer-alt"></i> Dashboard Siswa
            </h1>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-user-graduate"></i> Selamat Datang, {{ $user->name }}!
                    </h5>
                    <p class="card-text">
                        Anda login sebagai siswa kelas {{ $user->kelas }}. 
                        Sampaikan aspirasimu untuk sekolah yang lebih baik!
                    </p>
                    <a href="{{ route('student.aspirations.create') }}" class="btn btn-light">
                        <i class="fas fa-plus-circle"></i> Buat Aspirasi Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Aspirasi Saya</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAspirations }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Aspirasi Selesai</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $completedAspirations }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Aspirasi Terbaru</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $aspirations->count() > 0 ? $aspirations->first()->created_at->format('d/m/Y') : '-' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Aspirations Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aspirasi Saya Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($aspirations as $aspiration)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $aspiration->judul }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $aspiration->kategori }}</span>
                                    </td>
                                    <td>
                                        @if($aspiration->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($aspiration->status == 'diproses')
                                            <span class="badge bg-primary">Diproses</span>
                                        @else
                                            <span class="badge bg-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td>{{ $aspiration->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('student.aspirations.show', $aspiration) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada aspirasi. 
                                        <a href="{{ route('student.aspirations.create') }}">Buat aspirasi pertama Anda!</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($aspirations->count() > 0)
                    <div class="mt-3">
                        <a href="{{ route('student.aspirations.index') }}" class="btn btn-primary">
                            Lihat Semua Aspirasi
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection