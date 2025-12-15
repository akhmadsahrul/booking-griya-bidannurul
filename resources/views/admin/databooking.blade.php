@extends('admin.main')

@section('title', 'Data Booking')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Data Booking</h6>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="bookingTable" class="table table-bordered table-striped" width="100%"
                                cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Booking ID</th>
                                        <th>Nama Pasien</th>
                                        <th>Hubungan</th>
                                        <th>Layanan</th>
                                        <th>Bidan</th>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($booking as $key => $b)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>

                                            {{-- Booking ID otomatis BK-YYYYMMDD-ID --}}
                                            <td>{{ str_pad($b->id, 3, '0', STR_PAD_LEFT) }}
                                            </td>

                                            <td>{{ $b->pasien->nama ?? '-' }}</td>

                                            {{-- Hubungan pasien (jika ada relasi keluarga) --}}
                                            <td>{{ $b->pasien->hubungan ?? 'Sendiri' }}</td>

                                            <td>{{ $b->layanan->nama_layanan ?? '-' }}</td>
                                            <td>{{ $b->bidan->nama_bidan ?? '-' }}</td>

                                            <td>{{ $b->tanggal_booking }}</td>
                                            <td>{{ $b->jam_booking }}</td>

                                            <td>
                                                @if ($b->status == 'menunggu')
                                                    <span
                                                        class="badge bg-warning bg-opacity-75 text-white border border-warning">
                                                        <i class="bi bi-clock me-1"></i> Menunggu
                                                    </span>
                                                @elseif ($b->status == 'disetujui')
                                                    <span
                                                        class="badge bg-success bg-opacity-75 text-white border border-success">
                                                        <i class="bi bi-check-circle me-1"></i> Disetujui
                                                    </span>
                                                @elseif ($b->status == 'selesai')
                                                    <span
                                                        class="badge bg-primary bg-opacity-75 text-white border border-primary">
                                                        <i class="bi bi-check-all me-1"></i> Selesai
                                                    </span>
                                                @elseif ($b->status == 'batal')
                                                    <span
                                                        class="badge bg-danger bg-opacity-75 text-white border border-danger">
                                                        <i class="bi bi-x-circle me-1"></i> Batal
                                                    </span>
                                                @elseif ($b->status == 'ditolak')
                                                    <span class="badge bg-dark bg-opacity-75 text-white border border-dark">
                                                        <i class="bi bi-slash-circle me-1"></i> Ditolak
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                {{-- Tombol Setujui --}}
                                                @if ($b->status == 'menunggu')
                                                    <a href="{{ url('/admin/booking/approve/' . $b->id) }}"
                                                        class="btn btn-sm btn-success">
                                                        Setujui
                                                    </a>
                                                @else
                                                    <button class="btn btn-sm btn-secondary" disabled>Setujui</button>
                                                @endif

                                                {{-- Tombol Selesai jika sudah disetujui --}}
                                                @if ($b->status == 'disetujui')
                                                    <a href="{{ url('/admin/booking/done/' . $b->id) }}"
                                                        class="btn btn-sm btn-primary">
                                                        Selesai
                                                    </a>
                                                @endif

                                                {{-- Tombol Batal → Hanya muncul jika belum selesai & belum batal --}}
                                                @if ($b->status != 'selesai' && $b->status != 'batal')
                                                    <a href="{{ url('/admin/booking/cancel/' . $b->id) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                                                        Batal
                                                    </a>
                                                @endif
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>




                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
