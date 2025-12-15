@extends('admin.main')

@section('title', 'Data Bidan')

@section('content')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Data Bidan</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Bidan</h6>

                <!-- Tombol Tambah Bidan -->
                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahBidan">
                    + Tambah Bidan
                </button>
            </div>

            <div class="card-body">

                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Nama Bidan</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Foto</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($bidan as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_bidan }}</td>
                                <td>{{ $item->no_hp }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td class="text-center">
                                    @if ($item->foto_bidan)
                                        <img src="{{ asset('storage/' . $item->foto_bidan) }}" width="70" height="70" class="rounded">

                                    @else
                                        <small class="text-muted">Tidak ada</small>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <!-- Tombol Edit -->
                                    <button class="btn btn-warning btn-sm" data-toggle="modal"
                                        data-target="#modalEditBidan{{ $item->id }}">
                                        Edit
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <button class="btn btn-danger btn-sm btn-hapus" data-id="{{ $item->id }}">
                                        Hapus
                                    </button>



                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>
    </div>



    {{-- =====================================================
    MODAL TAMBAH BIDAN
===================================================== --}}
    <div class="modal fade" id="modalTambahBidan" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('bidan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Bidan</h5>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Bidan</label>
                            <input type="text" name="nama_bidan" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Foto Bidan</label>
                            <input type="file" name="foto_bidan" class="form-control">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>





    {{-- =====================================================
    MODAL EDIT BIDAN (PER ITEM)
===================================================== --}}
    @foreach ($bidan as $item)
        <div class="modal fade" id="modalEditBidan{{ $item->id }}">
            <div class="modal-dialog">
                <form action="{{ route('bidan.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Bidan</h5>
                        </div>

                        <div class="modal-body">

                            <div class="form-group">
                                <label>Nama Bidan</label>
                                <input type="text" name="nama_bidan" class="form-control"
                                    value="{{ $item->nama_bidan }}" required>
                            </div>

                            <div class="form-group">
                                <label>No HP</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ $item->no_hp }}">
                            </div>

                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control">{{ $item->alamat }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Foto Bidan</label><br>

                                @if ($item->foto_bidan)
                                    <img src="{{ asset('storage/' . $item->foto_bidan) }}" width="100" class="mb-2">
                                @endif

                                <input type="file" name="foto_bidan" class="form-control">
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-primary">Update</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    @endforeach


    <script>
        $(document).on('click', '.btn-hapus', function(e) {
            e.preventDefault();

            let id = $(this).data('id');

            Swal.fire({
                title: "Hapus Data?",
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#e3342f",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/admin/bidan/delete') }}/" + id;
                }
            });
        });
    </script>



@endsection
