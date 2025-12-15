@extends('maintemp')
@section('title', 'Riwayat Booking')
@section('content')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="container py-5">
        <br>
        <h3 class="mb-4">Riwayat Booking</h3>

        <!-- WRAPPER RESPONSIF -->
        <div class="table-responsive shadow-sm rounded" style="overflow-x: auto;">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center">Kode</th>
                            <th>Pasien</th>
                            <th>Layanan</th>
                            <th>Bidan</th>
                            <th class="text-center">Tanggal & Jam</th>
                            <th class="text-center">Status</th>
                            <th>Catatan</th>
                            <th class="text-center" width="120px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($booking as $b)
                            @php
                                // Tentukan warna badge berdasarkan status
                                $statusColors = [
                                    'menunggu' => 'warning',
                                    'disetujui' => 'success',
                                    'batal' => 'danger',
                                    'selesai' => 'info',
                                    'ditolak' => 'dark',
                                ];

                                $statusColor = $statusColors[$b->status] ?? 'secondary';

                                // Format tanggal jika perlu
                                $tanggal = \Carbon\Carbon::parse($b->tanggal_booking)->translatedFormat('d M Y');
                                $jam = \Carbon\Carbon::parse($b->jam_booking)->format('H:i');

                                // Fallback untuk data yang mungkin null
                                $namaPasien = $b->pasien->nama ?? ($b->nama_pasien ?? '-');
                                $namaLayanan = $b->layanan->nama_layanan ?? '-';
                                $namaBidan = $b->bidan->nama_bidan ?? '-';
                            @endphp

                            <tr>
                                <td class="text-center fw-bold">#{{ str_pad($b->id, 4, '0', STR_PAD_LEFT) }}</td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-person-circle fs-5 text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            <div class="fw-medium">{{ $namaPasien }}</div>
                                            @if (isset($b->pasien->no_hp))
                                                <small class="text-muted">{{ $b->pasien->no_hp }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-clipboard-check fs-6 text-success"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            {{ $namaLayanan }}
                                            @if (isset($b->layanan->harga))
                                                <br><small class="text-muted">Rp
                                                    {{ number_format($b->layanan->harga, 0, ',', '.') }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-person-badge fs-6 text-info"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            {{ $namaBidan }}
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium">{{ $tanggal }}</span>
                                        <span class="text-muted small">{{ $jam }}</span>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-{{ $statusColor }} px-3 py-2">
                                        <i
                                            class="bi 
                                @if ($b->status == 'menunggu') bi-clock 
                                @elseif($b->status == 'disetujui') bi-check-circle 
                                @elseif($b->status == 'batal') bi-x-circle 
                                @elseif($b->status == 'selesai') bi-check-all 
                                @else bi-question-circle @endif
                                me-1">
                                        </i>
                                        {{ ucfirst($b->status) }}
                                    </span>

                                    @if ($b->catatan && in_array($b->status, ['batal', 'ditolak']))
                                        <br>
                                    @endif
                                </td>

                                <td>
                                    <small class="text-muted" title="{{ $b->catatan }}">
                                        {{ Str::limit($b->catatan, 20) }}
                                    </small>
                                </td>

                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <!-- Tombol Lihat Kartu -->
                                        <button class="btn btn-outline-info" data-bs-toggle="modal"
                                            data-bs-target="#kartuModal{{ $b->id }}" title="Lihat Kartu">
                                            <i class="bi bi-ticket-detailed"></i>
                                        </button>


                                        <!-- Tombol Batalkan -->
                                        @if ($b->status == 'menunggu')
                                            <button type="button" class="btn btn-outline-danger btn-batal"
                                                data-id="{{ $b->id }}" title="Batalkan">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        @endif

                                        @if ($b->status == 'disetujui')
                                            <button type="button" class="btn btn-outline-success btn-selesai"
                                                data-id="{{ $b->id }}" title="Tandai Selesai">
                                                <i class="bi bi-check-all"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- MODAL KARTU BOOKING -->
                            <div class="modal fade" id="kartuModal{{ $b->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info text-white">
                                            <h5 class="modal-title">
                                                <i class="bi bi-ticket-detailed me-2"></i>
                                                Kartu Booking #{{ str_pad($b->id, 4, '0', STR_PAD_LEFT) }}
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <div class="card border-primary">
                                                        <div class="card-header bg-primary text-white py-2">
                                                            <small><i class="bi bi-person me-1"></i> Informasi
                                                                Pasien</small>
                                                        </div>
                                                        <div class="card-body">
                                                            <p class="mb-1"><strong>Nama:</strong> {{ $namaPasien }}
                                                            </p>
                                                            @if (isset($b->pasien->no_hp))
                                                                <p class="mb-0"><strong>No. HP:</strong>
                                                                    {{ $b->pasien->no_hp }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="card border-success">
                                                        <div class="card-header bg-success text-white py-2">
                                                            <small><i class="bi bi-clipboard-check me-1"></i>
                                                                Layanan</small>
                                                        </div>
                                                        <div class="card-body">
                                                            <p class="mb-1"><strong>Jenis:</strong> {{ $namaLayanan }}
                                                            </p>
                                                            @if (isset($b->layanan->harga))
                                                                <p class="mb-1"><strong>Biaya:</strong> Rp
                                                                    {{ number_format($b->layanan->harga, 0, ',', '.') }}
                                                                </p>
                                                            @endif
                                                            @if (isset($b->layanan->deskripsi))
                                                                <p class="mb-0"><strong>Deskripsi:</strong>
                                                                    {{ $b->layanan->deskripsi }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="card border-info">
                                                        <div class="card-header bg-info text-white py-2">
                                                            <small><i class="bi bi-person-badge me-1"></i> Bidan</small>
                                                        </div>
                                                        <div class="card-body">
                                                            <p class="mb-0"><strong>Nama:</strong> {{ $namaBidan }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="card border-warning">
                                                        <div class="card-header bg-warning text-white py-2">
                                                            <small><i class="bi bi-calendar-event me-1"></i> Jadwal</small>
                                                        </div>
                                                        <div class="card-body">
                                                            <p class="mb-1"><strong>Tanggal:</strong>
                                                                {{ $tanggal }}</p>
                                                            <p class="mb-0"><strong>Jam:</strong> {{ $jam }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="card border-{{ $statusColor }}">
                                                        <div class="card-header bg-{{ $statusColor }} text-white py-2">
                                                            <small><i class="bi bi-info-circle me-1"></i> Status &
                                                                Catatan</small>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <p class="mb-2"><strong>Status:</strong>
                                                                        <span class="badge bg-{{ $statusColor }} ms-2">
                                                                            {{ ucfirst($b->status) }}
                                                                        </span>
                                                                    </p>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <p class="mb-0"><strong>Dibuat:</strong>
                                                                        {{ \Carbon\Carbon::parse($b->created_at)->translatedFormat('d M Y H:i') }}
                                                                    </p>
                                                                </div>
                                                                @if ($b->catatan)
                                                                    <div class="col-12 mt-2">
                                                                        <p class="mb-0"><strong>Catatan:</strong><br>
                                                                            <span
                                                                                class="text-muted">{{ $b->catatan }}</span>
                                                                        </p>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="bi bi-x-circle me-1"></i> Tutup
                                            </button>
                                            @if (in_array($b->status, ['menunggu', 'disetujui']))
                                                <a href="{{ url('/booking/print/' . $b->id) }}" class="btn btn-primary"
                                                    target="_blank">
                                                    <i class="bi bi-printer me-1"></i> Cetak
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END MODAL -->

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="bi bi-calendar-x display-4 text-muted"></i>
                                        <h5 class="mt-3">Tidak ada riwayat booking</h5>
                                        <p class="text-muted">Anda belum memiliki booking layanan.</p>
                                        <a href="{{ route('booking.index') }}" class="btn btn-primary mt-2">
                                            <i class="bi bi-plus-circle me-1"></i> Buat Booking Baru
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Responsive CSS untuk mobile -->
            <style>
                /* Untuk layar kecil */
                @media (max-width: 768px) {
                    .table-responsive {
                        border: 0;
                    }

                    .table thead {
                        display: none;
                    }

                    .table tbody tr {
                        display: block;
                        margin-bottom: 1rem;
                        border: 1px solid #dee2e6;
                        border-radius: 0.375rem;
                    }

                    .table tbody td {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        border: none;
                        border-bottom: 1px solid #dee2e6;
                        padding: 0.75rem;
                    }

                    .table tbody td:last-child {
                        border-bottom: none;
                    }

                    .table tbody td::before {
                        content: attr(data-label);
                        font-weight: bold;
                        margin-right: 1rem;
                        flex-shrink: 0;
                    }

                    /* Tambahkan data-label untuk responsif */
                    td[data-label]::before {
                        content: attr(data-label);
                    }
                }

                /* Empty state styling */
                .empty-state {
                    padding: 3rem 1rem;
                    text-align: center;
                }

                /* Badge styling */
                .badge {
                    font-size: 0.85em;
                }

                /* Modal responsif */
                @media (max-width: 576px) {
                    .modal-dialog {
                        margin: 0.5rem;
                    }
                }
            </style>

            <!-- Tambahkan data-label untuk mobile -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const labels = ['Kode', 'Pasien', 'Layanan', 'Bidan', 'Tanggal', 'Jam', 'Status', 'Aksi'];

                    // Loop per baris, bukan semua td sekaligus
                    document.querySelectorAll('tbody tr').forEach(row => {
                        row.querySelectorAll('td').forEach((td, i) => {
                            td.setAttribute('data-label', labels[i]);
                        });
                    });
                });
            </script>

        </div>

    </div>


    {{-- Alart Batalkan --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const token = "{{ csrf_token() }}";

            document.querySelectorAll(".btn-batal").forEach(btn => {
                btn.addEventListener("click", function() {
                    let id = this.getAttribute("data-id");

                    Swal.fire({
                        title: "Batalkan Booking?",
                        text: "Apakah Anda yakin ingin membatalkan booking ini?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Ya, Batalkan",
                        cancelButtonText: "Tidak",
                    }).then((result) => {
                        if (result.isConfirmed) {

                            fetch(`/booking/batal/${id}`, {
                                    method: "PUT",
                                    headers: {
                                        "X-CSRF-TOKEN": token,
                                        "Content-Type": "application/json"
                                    }
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        Swal.fire({
                                            title: "Berhasil!",
                                            text: data.message,
                                            icon: "success",
                                            timer: 1500,
                                            showConfirmButton: false
                                        }).then(() => {
                                            // Reload halaman yang sama
                                            location.reload();
                                        });
                                    }
                                });

                        }
                    });
                });
            });
        });
    </script>
@endsection
