@extends('admin.main')

@section('title', 'Data Layanan')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Layanan</h6>

                <!-- Button Tambah -->
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                    + Tambah Layanan
                </button>
            </div>

            <div class="card-body">

                <!-- Search -->
                <div class="mb-3 d-flex justify-content-end">
                    <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari layanan...">
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered" id="layananTable">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th>#</th>
                                <th>Nama Layanan</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Foto Layanan</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($layanan as $i => $l)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $l->nama_layanan }}</td>
                                    <td>{{ $l->deskripsi }}</td>
                                    <td>Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if ($l->foto_layanan)
                                            <img src="{{ asset('storage/' . $l->foto_layanan) }}" width="70"
                                                height="70" class="rounded">
                                        @else
                                            <small class="text-muted">Tidak ada</small>
                                        @endif
                                    </td>

                                    <td class="text-center">

                                        <!-- EDIT -->
                                        <button class="btn btn-warning btn-sm btn-edit" data-id="{{ $l->id }}"
                                            data-nama="{{ $l->nama_layanan }}" data-deskripsi="{{ $l->deskripsi }}"
                                            data-harga="{{ $l->harga }}" data-foto="{{ $l->foto_layanan }}"
                                            data-bs-toggle="modal" data-bs-target="#editModal">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>


                                        <!-- DELETE -->
                                        <form action="{{ route('layanan.destroy', $l->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>


                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $layanan->links() }}

            </div>
        </div>



        {{-- modal tambah --}}
        <div class="modal fade" id="addModal">
            <div class="modal-dialog">
                <form action="{{ route('layanan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Layanan</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <label>Nama Layanan</label>
                            <input type="text" name="nama_layanan" class="form-control" required>

                            <label class="mt-2">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"></textarea>

                            <label class="mt-2">Harga</label>
                            <input type="number" name="harga" class="form-control" required>

                            <label class="mt-2">Foto Layanan</label>
                            <input type="file" name="foto_layanan" class="form-control">

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-primary">Simpan</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>


        {{-- modal edit --}}
        <div class="modal fade" id="editModal">
            <div class="modal-dialog">
                <form action="" method="POST" id="editForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- WAJIB -->
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Layanan</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <label>Nama Layanan</label>
                            <input type="text" name="nama_layanan" class="form-control" id="editNama">

                            <label class="mt-2">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" id="editDeskripsi"></textarea>

                            <label class="mt-2">Harga</label>
                            <input type="number" name="harga" class="form-control" id="editHarga">

                            <label class="mt-2">Foto Layanan</label>
                            <img id="previewFoto" src="" width="100" class="mb-2 d-block">
                            <input type="file" name="foto_layanan" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-warning">
                            Update
                        </button>


                    </div>
                </form>

            </div>
        </div>

    </div>

    {{-- Modal edit --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll(".btn-edit").forEach(btn => {

                btn.addEventListener("click", function() {

                    let id = this.dataset.id;
                    let nama = this.dataset.nama;
                    let deskripsi = this.dataset.deskripsi;
                    let harga = this.dataset.harga;
                    let foto = this.dataset.foto; // nama file saja

                    // Set input ke modal
                    document.getElementById("editNama").value = nama;
                    document.getElementById("editDeskripsi").value = deskripsi;
                    document.getElementById("editHarga").value = harga;

                    // Preview gambar
                    document.getElementById("previewFoto").src =
                        foto && foto !== "" ? "/storage/" + foto : "/img/noimage.png";

                    // Set route update
                 document.getElementById("editForm").action = "/admin/layanan/" + id;


                });

            });

        });
    </script>



    {{-- Sweet Alert Delate --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll(".btn-delete").forEach(btn => {
                btn.addEventListener("click", function(e) {
                    e.preventDefault();

                    let id = this.dataset.id;

                    Swal.fire({
                        title: "Hapus data ini?",
                        text: "Data yang dihapus tidak dapat dikembalikan.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Ya, hapus!",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "/layanan/delete/" + id;
                        }
                    });
                });
            });

        });
    </script>

@endsection
