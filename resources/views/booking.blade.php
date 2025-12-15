@extends('maintemp')
@section('title', 'Booking')
@section('content')
    <link rel="stylesheet" href="/assets/swiper/swiper-bundle.min.css">
    <script src="/assets/swiper/swiper-bundle.min.js"></script>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title">

            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Booking</li>
                    </ol>
                </div>
            </nav>
        </div><!-- End Page Title -->

        <!-- Appointmnet Section -->
        <section id="appointmnet" class="appointmnet section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <!-- Appointment Info -->
                    <div class="col-lg-6">
                        <div class="appointment-info">
                            <h3>Booking Online Cepat & Mudah</h3>
                            <p class="mb-4">
                                Lakukan pemesanan layanan kesehatan Anda dalam beberapa langkah sederhana.
                                Tim Bidan Griya Nurul siap memberikan perawatan terbaik sesuai kebutuhan Anda.
                            </p>

                            <div class="info-items">

                                <!-- Flexible Scheduling -->
                                <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up"
                                    data-aos-delay="200">
                                    <div class="icon-wrapper me-3">
                                        <i class="bi bi-calendar-check"></i>
                                    </div>
                                    <div>
                                        <h5>Jadwal Fleksibel</h5>
                                        <p class="mb-0">Pilih tanggal dan jam layanan sesuai waktu yang Anda inginkan.</p>
                                    </div>
                                </div>

                                <!-- Quick Response -->
                                <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up"
                                    data-aos-delay="250">
                                    <div class="icon-wrapper me-3">
                                        <i class="bi bi-stopwatch"></i>
                                    </div>
                                    <div>
                                        <h5>Respon Cepat</h5>
                                        <p class="mb-0">Konfirmasi pemesanan akan diterima dalam waktu singkat.</p>
                                    </div>
                                </div>

                                <!-- Expert Care -->
                                <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up"
                                    data-aos-delay="300">
                                    <div class="icon-wrapper me-3">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <div>
                                        <h5>Pelayanan Profesional</h5>
                                        <p class="mb-0">Ditangani oleh bidan berpengalaman dan bersertifikat.</p>
                                    </div>
                                </div>

                            </div>

                            <!-- Emergency Contact -->
                            <div class="emergency-contact mt-4" data-aos="fade-up" data-aos-delay="350">
                                <div class="emergency-card p-3">
                                    <h6 class="mb-2">
                                        <i class="bi bi-telephone-fill me-2"></i>Kontak Darurat
                                    </h6>
                                    <p class="mb-0">
                                        Hubungi <strong>+62 8xxx-xxxx-xxxx</strong> untuk penanganan segera atau keadaan
                                        mendesak.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- End Appointment Info -->

                    <!-- Appointment Form -->
                    <div class="col-lg-6">
                        <div class="appointment-form-wrapper" data-aos="fade-up" data-aos-delay="200">
                            <form action="{{ route('booking.store') }}" method="POST">
                                @csrf
                                <div class="row gy-3">

                                    <!-- Pilih Pasien -->
                                    <div class="col-md-6">
                                        <label>Pilih Pasien</label>
                                        <select name="pasien_select" id="pasienSelect" class="form-select" required>
                                            <option value="">-- Pilih Pasien --</option>
                                            <option value="user-{{ $pasienUtama->id }}"
                                                data-nohp="{{ $pasienUtama->no_hp }}">
                                                {{ $pasienUtama->name }} (Pemilik Akun)
                                            </option>
                                            @foreach ($keluarga as $k)
                                                <option value="keluarga-{{ $k->id }}"
                                                    data-nohp="{{ $k->no_hp }}">
                                                    {{ $k->nama }} ({{ $k->hubungan }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- No HP Otomatis -->
                                    <div class="col-md-6">
                                        <label>No HP</label>
                                        <input type="tel" id="noHpInput" name="no_hp" class="form-control"
                                            placeholder="Nomor HP otomatis" readonly>
                                    </div>

                                    <!-- Pilih Layanan -->
                                    <div class="col-md-6">
                                        <label>Layanan</label>
                                        <select name="layanan_id" id="layananSelect" class="form-select" required>
                                            <option value="">-- Pilih Layanan --</option>
                                            @foreach ($layanan as $l)
                                                <option value="{{ $l->id }}">{{ $l->nama_layanan }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Pilih Bidan -->
                                    <div class="col-md-6">
                                        <label>Pilih Bidan</label>
                                        <select name="bidan_id" id="bidanSelect" class="form-select" required>
                                            <option value="">-- Pilih Bidan --</option>
                                        </select>
                                    </div>

                                    <!-- Pilih Tanggal -->
                                    <div class="col-md-6">
                                        <label>Tanggal Booking</label>
                                        <select name="tanggal_booking" id="tanggalBooking" class="form-select" required>
                                            <option value="">-- Pilih Tanggal --</option>
                                        </select>
                                    </div>

                                    <!-- Pilih Jam -->
                                    <div class="col-md-6">
                                        <label>Jam Booking</label>
                                        <select name="jam_booking" id="jamBooking" class="form-select" required>
                                            <option value="">-- Pilih Jam --</option>
                                        </select>
                                    </div>


                                    <div class="col-12">
                                        <label>Catatan (Optional)</label>
                                        <textarea class="form-control" name="catatan" rows="3"></textarea>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="bi bi-calendar-plus me-2"></i>Booking Sekarang
                                        </button>
                                    </div>
                                </div>
                            </form>


                        </div>
                    </div><!-- End Appointment Form -->

                </div>



            </div>

        </section><!-- /Appointmnet Section -->

    </main>

    {{-- Disabled kuota waktu --}}
   <script>
document.getElementById('tanggalBooking').addEventListener('change', function () {

    const tanggal = this.value;
    const bidan = document.getElementById('bidanSelect').value;
    const jamSelect = document.getElementById('jamBooking');

    jamSelect.innerHTML = '<option>Loading...</option>';

    fetch(`/ajax/jam-booking/${bidan}/${tanggal}`)
        .then(res => res.json())
        .then(data => {

            jamSelect.innerHTML = '<option value="">-- Pilih Jam --</option>';

            data.forEach(slot => {

                const disabled = slot.sisa === 0 ? 'disabled' : '';
                const label = slot.sisa === 0
                    ? `${slot.jam_mulai} - ${slot.jam_selesai} (Penuh)`
                    : `${slot.jam_mulai} - ${slot.jam_selesai} (Sisa ${slot.sisa})`;

                jamSelect.innerHTML += `
                    <option value="${slot.jam_mulai}" ${disabled}>
                        ${label}
                    </option>
                `;
            });
        });
});
</script>
@if (session('kuota_penuh'))
<script>
Swal.fire({
    title: "Kuota Penuh",
    text: "Kuota jadwal pada jam tersebut sudah habis.",
    icon: "warning",
    confirmButtonText: "OK"
});
</script>
@endif



    {{-- Swet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('profile_incomplete'))
        <script>
            Swal.fire({
                title: "Profil Belum Lengkap",
                text: "Lengkapi profil Anda terlebih dahulu untuk melakukan booking.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Lengkapi Sekarang",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('profile.pasien') }}";
                }
            });
        </script>
    @endif


    @if (session('cannot_book'))
        <script>
            Swal.fire({
                title: "Booking Masih Menunggu",
                text: "Anda tidak dapat membuat booking baru sebelum booking sebelumnya diproses.",
                icon: "warning",
                confirmButtonText: "OK"
            });
        </script>
    @endif




    {{-- js Auto fill no hp --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const pasienSelect = document.getElementById('pasienSelect');
            const noHpInput = document.getElementById('noHpInput');

            pasienSelect.addEventListener('change', function() {
                let selected = this.options[this.selectedIndex];
                let nohp = selected.getAttribute('data-nohp');

                if (nohp) {
                    noHpInput.value = nohp;
                } else {
                    noHpInput.value = "";
                }
            });

        });
    </script>



    {{-- Auto fill layanan to bidan --}}
    <script>
        document.getElementById('layananSelect').addEventListener('change', function() {
            let layananId = this.value;
            let bidanSelect = document.getElementById('bidanSelect');
            bidanSelect.innerHTML = '<option>Loading...</option>';

            if (!layananId) {
                bidanSelect.innerHTML = '<option value="">-- Pilih Bidan --</option>';
                return;
            }

            fetch(`/ajax/bidan/${layananId}`)
                .then(res => res.json())
                .then(data => {
                    let html = '<option value="">-- Pilih Bidan --</option>';
                    data.forEach(b => {
                        html += `<option value="${b.id}">${b.nama_bidan}</option>`;
                    });
                    bidanSelect.innerHTML = html;
                })
                .catch(err => {
                    console.error(err);
                    bidanSelect.innerHTML = '<option value="">-- Error fetching bidan --</option>';
                });
        });

        document.getElementById('bidanSelect').addEventListener('change', function() {
            const bidanId = this.value;
            const tanggalSelect = document.getElementById('tanggalBooking');
            const jamSelect = document.getElementById('jamBooking');

            tanggalSelect.innerHTML = '<option value="">Loading...</option>';
            jamSelect.innerHTML = '<option value="">-- Pilih Jam --</option>';

            if (!bidanId) {
                tanggalSelect.innerHTML = '<option value="">-- Pilih Tanggal --</option>';
                return;
            }

            fetch(`/ajax/jadwal/${bidanId}`)
                .then(res => res.json())
                .then(data => {
                    tanggalSelect.innerHTML = '<option value="">-- Pilih Tanggal --</option>';

                    // data format: { '2025-12-10': [{jam_mulai, jam_selesai}, ...], ... }
                    Object.keys(data).forEach(tanggal => {
                        // Tampilkan hari + tanggal
                        const dayName = new Date(tanggal).toLocaleDateString('id-ID', {
                            weekday: 'long'
                        });
                        tanggalSelect.innerHTML +=
                            `<option value="${tanggal}">${dayName}, ${tanggal}</option>`;
                    });

                    // Event change tanggal → update jam
                    tanggalSelect.addEventListener('change', function() {
                        const selectedDate = this.value;
                        const slots = data[selectedDate] || [];
                        jamSelect.innerHTML = '<option value="">-- Pilih Jam --</option>';
                        slots.forEach(s => {
                            jamSelect.innerHTML +=
                                `<option value="${s.jam_mulai}">${s.jam_mulai} - ${s.jam_selesai}</option>`;
                        });
                    });

                    // Opsional: pilih tanggal pertama otomatis
                    if (Object.keys(data).length > 0) {
                        tanggalSelect.value = Object.keys(data)[0];
                        tanggalSelect.dispatchEvent(new Event('change'));
                    }

                })
                .catch(err => {
                    console.error(err);
                    tanggalSelect.innerHTML = '<option value="">-- Error fetching tanggal --</option>';
                });
        });
    </script>


@endsection
