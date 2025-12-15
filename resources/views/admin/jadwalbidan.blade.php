@extends('admin.main')

@section('title', 'Jadwal Bidan')

@section('content')

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS Bundle (WAJIB, termasuk Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Jadwal Bidan</h1>

        <!-- Alert -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Form Tambah Jadwal -->
        <div class="card mb-4">
            <div class="card-header">Tambah Jadwal Baru</div>
            <div class="card-body">
                <form action="{{ route('jadwal.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label>Bidan</label>
                            <select name="bidan_id" class="form-control" required>
                                <option value="">Pilih Bidan</option>
                                @foreach ($bidan as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_bidan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Layanan</label>
                            <select name="layanan_id" class="form-control" required>
                                <option value="">Pilih Layanan</option>
                                @foreach ($layanan as $l)
                                    <option value="{{ $l->id }}">{{ $l->nama_layanan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control" required>
                        </div>

                        <div class="col-md-2">
                            <label>Hari</label>
                            <input type="text" id="hari" name="hari" class="form-control" readonly
                                placeholder="Otomatis dari Tanggal" required>
                        </div>


                        <div class="col-md-2">
                            <label>Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" required>
                        </div>

                        <div class="col-md-2">
                            <label>Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" required>
                        </div>

                        <div class="col-md-2">
                            <label>Kuota</label>
                            <input type="number" name="kuota" class="form-control" value="10" min="1"
                                required>
                        </div>

                        <div class="col-md-1 align-self-end">
                            <button type="submit" class="btn btn-success">Tambah</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Jadwal -->
        <div class="card">
            <div class="card-header">Daftar Jadwal</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Bidan</th>
                            <th>Layanan</th>
                            <th>Hari</th>
                            <th>Tanggal</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Kuota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwal as $j)
                            <tr>
                                <td>{{ optional($j->bidan)->nama_bidan ?? '-' }}</td>
                                <td>{{ optional($j->layanan)->nama_layanan ?? '-' }}</td>
                                <td>{{ $j->hari }}</td>
                                <td>{{ $j->tanggal }}</td>
                                <td>{{ $j->jam_mulai }}</td>
                                <td>{{ $j->jam_selesai }}</td>
                                <td>{{ $j->kuota }}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm btn-edit" data-id="{{ $j->id }}"
                                        data-bidan="{{ $j->bidan_id }}" data-layanan="{{ $j->layanan_id }}"
                                        data-hari="{{ $j->hari }}" data-tanggal="{{ $j->tanggal }}"
                                        data-mulai="{{ $j->jam_mulai }}" data-selesai="{{ $j->jam_selesai }}"
                                        data-kuota="{{ $j->kuota }}" data-bs-toggle="modal"
                                        data-bs-target="#editModal">
                                        Edit
                                    </button>

                                    <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus jadwal ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>


    </div>
    {{-- Modal edit --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Jadwal Bidan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Bidan</label>
                            <select name="bidan_id" id="editBidan" class="form-select" required>
                                @foreach ($bidan as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_bidan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Layanan</label>
                            <select name="layanan_id" id="editLayanan" class="form-select" required>
                                @foreach ($layanan as $l)
                                    <option value="{{ $l->id }}">{{ $l->nama_layanan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Hari</label>
                            <input type="text" name="hari" id="editHari" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" id="editTanggal" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="editMulai" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="editSelesai" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Kuota</label>
                            <input type="number" name="kuota" id="editKuota" class="form-control" min="1"
                                required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- modal edit --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".btn-edit").forEach(btn => {
                btn.addEventListener("click", function() {

                    const id = this.dataset.id;

                    document.getElementById("editBidan").value = this.dataset.bidan;
                    document.getElementById("editLayanan").value = this.dataset.layanan;
                    document.getElementById("editHari").value = this.dataset.hari;
                    document.getElementById("editTanggal").value = this.dataset.tanggal;
                    document.getElementById("editMulai").value = this.dataset.mulai;
                    document.getElementById("editSelesai").value = this.dataset.selesai;
                    document.getElementById("editKuota").value = this.dataset.kuota;

                    document.getElementById("editForm").action =
                        "{{ url('/admin/jadwal') }}/" + id;
                });
            });
        });
    </script>

    {{-- otomatis hari --}}
    <script>
        document.getElementById('tanggal').addEventListener('change', function() {
            if (!this.value) return; // kalau kosong

            const date = new Date(this.value);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const dayName = days[date.getDay()]; // 0 = Minggu
            document.getElementById('hari').value = dayName;
        });
    </script>


@endsection
