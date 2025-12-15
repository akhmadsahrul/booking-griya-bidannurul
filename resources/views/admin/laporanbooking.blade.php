@extends('admin.main')

@section('title', 'Laporan Booking')

@section('content')

<div class="container-fluid">
<div class="card mb-3">
    <div class="card-body">

        <form method="GET" action="{{ route('laporan.booking') }}" class="row gy-2 gx-3">

            <div class="col-md-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control" 
                       value="{{ request('tanggal_awal') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" 
                       value="{{ request('tanggal_akhir') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="semua">Semua</option>
                    <option value="selesai" {{ request('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ request('status')=='batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Filter Cepat</label>
                <select name="filter_cepat" class="form-select">
                    <option value="">Tidak Ada</option>
                    <option value="1bulan" {{ request('filter_cepat')=='1bulan' ? 'selected' : '' }}>1 Bulan Terakhir</option>
                    <option value="3bulan" {{ request('filter_cepat')=='3bulan' ? 'selected' : '' }}>3 Bulan Terakhir</option>
                </select>
            </div>

            <div class="col-md-12 text-end mt-2">
                <button class="btn btn-primary">Filter</button>
                <a href="{{ route('laporan.booking') }}" class="btn btn-secondary">Reset</a>
            </div>

        </form>

    </div>
</div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Laporan Booking (Selesai & Batal)</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Nama Pasien</th>
                        <th>Layanan</th>
                        <th>Bidan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($booking as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $b->pasien->nama ?? '-' }}</td>
                            <td>{{ $b->layanan->nama_layanan ?? '-' }}</td>
                            <td>{{ $b->bidan->nama_bidan ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}</td>
                            <td>{{ $b->jam_booking ?? '-' }}</td>
                            <td>
                                <span class="badge text-white
                                    @if($b->status == 'selesai') bg-success 
                                    @elseif($b->status == 'batal') bg-danger 
                                    @endif">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Tidak ada data booking yang selesai atau batal.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
