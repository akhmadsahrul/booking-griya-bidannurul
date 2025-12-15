@extends('maintemp')
@section('title', 'Profile Pasien')

@section('content')

    <style>
        .page-wrapper {
            padding-top: 90px;
            /* Supaya tidak ketutup navbar */
            padding-bottom: 40px;
        }
    </style>

    <div class="container page-wrapper">

        <h3 class="mb-4">Profil Pasien</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- CARD FORM PROFIL -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <strong>Data Profil Utama</strong>
            </div>

            <div class="card-body">

                <form action="{{ route('profile.pasien.update') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="{{ $pasien->nama ?? '' }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>NIK</label>
                            <input type="text" name="nik" class="form-control" value="{{ $pasien->nik ?? '' }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ $pasien->tanggal_lahir ?? '' }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ ($pasien->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>
                                    Laki-laki</option>
                                <option value="P" {{ ($pasien->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ $pasien->no_hp ?? '' }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Hubungan (Diri sendiri/Ibu/Ayah/Anak/Kakak/Adik)</label>
                            <input type="text" name="hubungan" class="form-control"
                                value="{{ $pasien->hubungan ?? 'Diri sendiri' }}">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ $pasien->alamat ?? '' }}</textarea>
                        </div>

                    </div>

                    <button class="btn btn-primary mt-2">Simpan Perubahan</button>
                </form>

            </div>
        </div>


        <!-- DATA ANGGOTA KELUARGA -->
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between">
                <strong>Anggota Keluarga</strong>

                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addKeluargaModal">
                    + Tambah Anggota
                </button>
            </div>

            <div class="card-body">

                @if (isset($keluarga) && $keluarga->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Hubungan</th>
                                    <th>No HP</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Jenis Kelamin</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($keluarga as $k)
                                    <tr>
                                        <td>{{ $k->nama }}</td>
                                        <td>{{ $k->hubungan }}</td>
                                        <td>{{ $k->no_hp ?? '-' }}</td>
                                        <td>{{ $k->tanggal_lahir ?? '-' }}</td>
                                        <td>{{ $k->jenis_kelamin }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#editKeluargaModal" data-id="{{ $k->id }}"
                                                data-nama="{{ $k->nama }}" data-hubungan="{{ $k->hubungan }}"
                                                data-nohp="{{ $k->no_hp }}" data-tgllahir="{{ $k->tanggal_lahir }}"
                                                data-jk="{{ $k->jenis_kelamin }}">
                                                 <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $k->id }}">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>

                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Belum ada anggota keluarga.</p>
                @endif

            </div>

        </div>

        <!-- Modal Tambah Anggota Keluarga -->
        <div class="modal fade" id="addKeluargaModal" tabindex="-1" aria-labelledby="addKeluargaLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="addKeluargaLabel">Tambah Anggota Keluarga</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('keluarga.store') }}" method="POST">
                        @csrf

                        <div class="modal-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Hubungan</label>
                                    <select name="hubungan" class="form-control" required>
                                        <option value="">-- Pilih Hubungan --</option>
                                        <option value="Ayah">Ayah</option>
                                        <option value="Ibu">Ibu</option>
                                        <option value="Suami">Suami</option>
                                        <option value="Istri">Istri</option>
                                        <option value="Anak">Anak</option>
                                        <option value="Saudara">Saudara</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No HP</label>
                                    <input type="text" name="no_hp" class="form-control">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>

                                    </select>
                                </div>

                                <!-- Jika anggota keluarga terkait dengan pasien -->
                                @if (isset($pasien))
                                    <input type="hidden" name="pasien_id" value="{{ $pasien->id }}">
                                @endif

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>


        <!-- Modal Edit Anggota Keluarga -->
        <div class="modal fade" id="editKeluargaModal" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" id="editForm">
                    @csrf

                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title">Edit Anggota Keluarga</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="form-group mb-2">
                                <label>Nama</label>
                                <input type="text" name="nama" id="edit_nama" class="form-control" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>Hubungan</label>
                                <input type="text" name="hubungan" id="edit_hubungan" class="form-control" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>No HP</label>
                                <input type="text" name="no_hp" id="edit_nohp" class="form-control">
                            </div>

                            <div class="form-group mb-2">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="edit_tgllahir" class="form-control">
                            </div>

                            <div class="form-group mb-2">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="edit_jk" class="form-control">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>



    </div>

    {{-- Modal Edit --}}
    <script>
        const editModal = document.getElementById('editKeluargaModal');

        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const hubungan = button.getAttribute('data-hubungan');
            const nohp = button.getAttribute('data-nohp');
            const tgllahir = button.getAttribute('data-tgllahir');
            const jk = button.getAttribute('data-jk');

            // Set action URL
            document.getElementById('editForm').action = "/keluarga/update/" + id;

            // Proses input modal
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_hubungan').value = hubungan;
            document.getElementById('edit_nohp').value = nohp;
            document.getElementById('edit_tgllahir').value = tgllahir;
            document.getElementById('edit_jk').value = jk;
        });
    </script>


{{-- Sweet alert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const buttons = document.querySelectorAll(".btn-delete");

        buttons.forEach(btn => {
            btn.addEventListener("click", function() {

                let id = this.dataset.id;

                Swal.fire({
                    title: "Yakin ingin menghapus?",
                    text: "Data anggota keluarga akan hilang permanen.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#e3342f",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Ya, hapus",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "/keluarga/delete/" + id;
                    }
                });

            });
        });
    });
</script>

@endsection
