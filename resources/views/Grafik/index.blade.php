@extends('layouts.app')
@section('title', 'Data Grafik Keuangan - BPKAD Garut')

@section('content')
<div class="container-fluid h-100 d-flex flex-column">

    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 header-card">
                <div class="card-body text-center py-4">
                    <h2 class="text-white fw-bold mb-0" style="font-size: 28px; letter-spacing: 1px;">
                        📊 DATA GRAFIK KEUANGAN
                    </h2>
                    <p class="text-white mb-0 opacity-90" style="font-size: 14px;">
                        Monitoring pemasukan & pengeluaran BPKAD Kabupaten Garut
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4 animated-fade" role="alert" style="border-radius: 8px;">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Control Panel --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 smooth-card">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-wallet me-2 text-primary"></i>
                                Total Data: <span class="badge bg-primary">{{ count($grafiks) }}</span>
                            </h5>
                        </div>
                        <div class="col-md-4 text-center">
                            <a href="{{ route('grafik.create') }}"
                               class="btn btn-success btn-sm shadow-sm btn-animated">
                                <i class="fas fa-plus"></i>
                                <span>Tambah Data</span>
                            </a>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="input-group search-box">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" 
                                       class="form-control border-start-0 bg-light" 
                                       placeholder="Cari data...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart --}} 
    <div class="card shadow-sm border-0 smooth-card mb-4">
        <div class="card-header border-0 py-2 chart-header">
            <h6 class="text-white fw-bold mb-0">
                <i class="fas fa-chart-pie me-2"></i> Grafik Keuangan
            </h6>
        </div>
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">📈 Pilih Jenis Grafik</small>
                <select id="chartType" class="form-select form-select-sm w-auto">
                    <option value="line">Line</option>
                    <option value="bar">Bar</option>
                    <option value="doughnut">Donut</option>
                    <option value="pie">Pie</option>
                </select>
            </div>
            <canvas id="grafikChart" style="max-height:280px;"></canvas>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-lg border-0 smooth-card">
        <div class="card-header border-0 py-3 table-header">
            <h5 class="text-white fw-bold mb-0"><i class="fas fa-table me-2"></i> Tabel Data Keuangan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Pemasukan</th>
                            <th>Pengeluaran</th>
                            <th>Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="dataTable">
                        @forelse($grafiks as $g)
                            <tr class="table-row-animated">
                                <td>{{ date('d M Y', strtotime($g->tanggal)) }}</td>
                                <td class="text-success fw-semibold">Rp {{ number_format($g->pemasukan) }}</td>
                                <td class="text-danger fw-semibold">Rp {{ number_format($g->pengeluaran) }}</td>
                                <td>{{ $g->keterangan }}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('grafik.show', $g->id) }}" 
                                           class="btn btn-outline-info btn-sm btn-icon" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('grafik.edit', $g->id) }}" 
                                           class="btn btn-outline-warning btn-sm btn-icon" title="Edit Data">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('grafik.destroy', $g->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('⚠️ Yakin ingin menghapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm btn-icon" title="Hapus Data">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    🚫 Belum ada data
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ChartJS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let ctx = document.getElementById('grafikChart');
let chartType = 'line';

let grafikChart = new Chart(ctx, {
    type: chartType,
    data: {
        labels: @json($labels),
        datasets: [
            {
                label: 'Pemasukan',
                data: @json($pemasukan),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.3)',
                fill: chartType === 'line',
                tension: 0.4,
            },
            {
                label: 'Pengeluaran',
                data: @json($pengeluaran),
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,0.3)',
                fill: chartType === 'line',
                tension: 0.4,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
            legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } } 
        },
        scales: { 
            y: { beginAtZero: true, ticks: { font: { size: 11 } } },
            x: { ticks: { font: { size: 11 } } }
        }
    }
});

// Switch chart type
document.getElementById('chartType').addEventListener('change', function() {
    let newType = this.value;
    grafikChart.destroy();
    grafikChart = new Chart(ctx, {
        type: newType,
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: @json($pemasukan),
                    borderColor: '#10b981',
                    backgroundColor: newType === 'line' ? 'rgba(16,185,129,0.3)' : '#10b981',
                    fill: newType === 'line',
                    tension: 0.4,
                },
                {
                    label: 'Pengeluaran',
                    data: @json($pengeluaran),
                    borderColor: '#ef4444',
                    backgroundColor: newType === 'line' ? 'rgba(239,68,68,0.3)' : '#ef4444',
                    fill: newType === 'line',
                    tension: 0.4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } } 
            },
            scales: (newType === 'pie' || newType === 'doughnut') ? {} : { 
                y: { beginAtZero: true, ticks: { font: { size: 11 } } },
                x: { ticks: { font: { size: 11 } } }
            }
        }
    });
});
</script>

{{-- Extra CSS Animations --}}
<style>
/* Header gradient */
.header-card {
    border-radius: 12px;
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
}

/* Chart & table headers */
.chart-header {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    border-radius: 12px 12px 0 0;
}
.table-header {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 12px 12px 0 0;
}

/* Smooth card hover */
.smooth-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.smooth-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
}

/* Buttons */
.btn-animated {
    border-radius: 20px;
    padding: 8px 20px;
    font-size: 13px;
    font-weight: 600;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    transition: all 0.3s ease;
}
.btn-animated:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    color: #fff;
}
.btn-icon {
    font-size: 12px;
    padding: 6px 10px;
    transition: all 0.3s ease;
}
.btn-icon:hover {
    transform: scale(1.1);
}

/* Table row hover */
.table-row-animated {
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.table-row-animated:hover {
    background-color: #f0f9ff !important;
    transform: scale(1.01);
}

/* Search box */
.search-box input {
    border-radius: 0 6px 6px 0;
    transition: box-shadow 0.3s ease;
}
.search-box input:focus {
    box-shadow: 0 0 0 3px rgba(59,130,246,0.3);
}

/* Fade-in animation */
.animated-fade {
    animation: fadeIn 0.6s ease forwards;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
@endsection
