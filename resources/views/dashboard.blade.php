<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIMAGANG ORI KALSEL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print,
            nav,
            form {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }

            .print-card {
                box-shadow: none !important;
                border: 1px solid #e2e8f0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen font-sans">

    <!-- Header / Navbar -->
    <nav class="bg-blue-900 text-white shadow-md">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-lg font-bold">SIMAGANG ORI KALSEL</h1>
                <p class="text-xs text-blue-200">
                    {{ $user->name }} &bull; {{ $user->universitas ?? 'Peserta Magang' }} | Jadwal: {{ $user->shift ?? '-' }}
                </p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Content Container -->
    <div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

        <!-- Card Form Presensi Hari Ini -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-200 print-card">
            <div class="flex flex-col md:flex-row md:items-center justify-between pb-4 mb-4 border-b">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">Form Presensi Harian</h2>
                    <p class="text-sm text-slate-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="mt-2 md:mt-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                        Status Hari Ini: {{ $todayAttendance->status_kehadiran ?? 'Belum Absen' }}
                    </span>
                </div>
            </div>

            <!-- Notification Alerts -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 rounded-xl mb-4 text-sm flex items-center gap-2">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 p-3 rounded-xl mb-4 text-sm font-medium space-y-1">
                    @foreach($errors->all() as $error)
                        <p>⚠️ {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('absen.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Hidden Input GPS -->
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                @if(!$todayAttendance || !$todayAttendance->jam_masuk)
                   <!-- FORM ABSEN MASUK FIRST TIME -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Status Kehadiran</label>
        <select name="status_kehadiran" id="status_kehadiran" class="w-full border border-slate-300 rounded-xl p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
            <option value="WFO">WFO (Work From Office)</option>
            <option value="WFH">WFH (Work From Home)</option>
            <option value="Izin">Izin / Sakit</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Bukti WFH / Surat Izin (Opsional)</label>
        <input type="file" name="bukti_wfh" accept="image/*" class="w-full text-sm text-slate-500 border border-slate-300 rounded-xl p-2 bg-slate-50">
    </div>
</div>

<!-- SATU-SATUNYA INPUT CATATAN KETERLAMBATAN (DINAMIS Sesuai Skema Aktif) -->
<div class="mt-4">
    <label class="block text-sm font-medium text-slate-700 mb-1">
        Catatan / Alasan Keterlambatan
        <span class="text-xs text-red-500 font-normal">
            (Wajib diisi jika absen lewat jam {{ \Carbon\Carbon::parse($activeSchedule->max_jam_masuk)->format('H.i') }})
        </span>
    </label>
    <textarea name="note" rows="3" class="w-full border border-slate-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: Terlambat hadir karena ada bimbingan di kampus (sudah konfirmasi via WA)"></textarea>
</div>

                    <p id="location-status" class="text-xs text-amber-600 font-medium">📍 Mendeteksi lokasi GPS Anda...</p>

                    <button type="submit" name="action" value="masuk" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition shadow-sm">
                        Absen Masuk Sekarang
                    </button>
                @else
                    <!-- TAMPILAN JIKALAU SUDAH ABSEN MASUK -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-xl text-center border border-slate-100 mb-4">
                        <div class="p-2 bg-white rounded-lg shadow-2xs">
                            <span class="block text-xs text-slate-400 font-medium">Jam Masuk</span>
                            <span class="text-base font-bold text-emerald-600">{{ $todayAttendance->jam_masuk ?? '-' }}</span>
                        </div>
                        <div class="p-2 bg-white rounded-lg shadow-2xs">
                            <span class="block text-xs text-slate-400 font-medium">Izin Keluar</span>
                            <span class="text-base font-bold text-amber-600">{{ $todayAttendance->mulai_istirahat ?? '-' }}</span>
                        </div>
                        <div class="p-2 bg-white rounded-lg shadow-2xs">
                            <span class="block text-xs text-slate-400 font-medium">Kembali Kantor</span>
                            <span class="text-base font-bold text-blue-600">{{ $todayAttendance->selesai_istirahat ?? '-' }}</span>
                        </div>
                        <div class="p-2 bg-white rounded-lg shadow-2xs">
                            <span class="block text-xs text-slate-400 font-medium">Jam Pulang</span>
                            <span class="text-base font-bold text-rose-600">{{ $todayAttendance->jam_pulang ?? '-' }}</span>
                        </div>
                    </div>

                    @if($todayAttendance->note)
                        <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800">
                            <span class="font-bold block mb-1">📌 Catatan Keterlambatan Masuk:</span>
                            {{ $todayAttendance->note }}
                        </div>
                    @endif

                    @if(!$todayAttendance->jam_pulang)
                        <p id="location-status" class="text-xs text-amber-600 font-medium mb-3">📍 Mendeteksi lokasi GPS Anda...</p>
                    @endif

                    <!-- AKSI BERKELANJUTAN DAN FORM PULANG -->
                    <div class="space-y-4">
                        @if(!$todayAttendance->jam_pulang)
                            <div class="flex flex-col sm:flex-row gap-3">
                                @if(!$todayAttendance->mulai_istirahat)
                                    <button type="submit" name="action" value="izin_keluar" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-medium py-2.5 rounded-xl text-sm transition">
                                        Catat Izin Keluar
                                    </button>
                                @elseif(!$todayAttendance->selesai_istirahat)
                                    <button type="submit" name="action" value="kembali" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl text-sm transition">
                                        Catat Kembali Kantor
                                    </button>
                                @endif
                            </div>

                            <!-- FORM LAPORAN KEGIATAN HARIAN & BUKTI (WAJIB DIIISI SEBELUM PULANG) -->
                            <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl space-y-3">
                                <h4 class="text-sm font-bold text-slate-800 flex items-center gap-1">
                                    📝 Laporan & Bukti Kegiatan Harian <span class="text-rose-500">* (Wajib diisi sebelum Pulang)</span>
                                </h4>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Catatan Kegiatan Hari Ini</label>
                                    <textarea name="activity_note" rows="2" class="w-full border border-slate-300 rounded-xl p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Jelaskan secara singkat pekerjaan / tugas yang diselesaikan hari ini..."></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Unggah Foto / File Bukti Kegiatan (Gambar/PDF/Doc)</label>
                                    <input type="file" name="activity_proof" accept="image/*,.pdf,.doc,.docx" class="w-full text-sm text-slate-500 border border-slate-300 rounded-xl p-2 bg-white">
                                </div>
                                <button type="submit" name="action" value="pulang" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-3 rounded-xl transition shadow-sm">
                                    Absen Pulang Sekarang
                                </button>
                            </div>
                        @else
                            <div class="w-full text-center py-3 text-sm font-semibold text-emerald-600 bg-emerald-50 rounded-xl border border-emerald-200">
                                ✓ Presensi hari ini telah lengkap!
                            </div>
                        @endif
                    </div>
                @endif
            </form>
        </div>

        <!-- Tabel Riwayat Presensi -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-200 print-card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Riwayat Presensi Terbaru</h3>
                <button type="button" onclick="window.print()" class="no-print inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-blue-600 hover:bg-blue-700 text-white transition cursor-pointer">
                    Cetak / Simpan PDF
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-semibold text-xs uppercase border-b">
                        <tr>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Masuk</th>
                            <th class="p-3">Pulang</th>
                            <th class="p-3">Catatan Telat</th>
                            <th class="p-3">Kegiatan Harian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($history as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3 font-medium text-slate-800">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                        {{ $item->status_kehadiran == 'WFO' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ $item->status_kehadiran == 'WFH' ? 'bg-amber-100 text-amber-800' : '' }}
                                        {{ $item->status_kehadiran == 'Izin' ? 'bg-rose-100 text-rose-800' : '' }}">
                                        {{ $item->status_kehadiran }}
                                    </span>
                                </td>
                                <td class="p-3">{{ $item->jam_masuk ?? '-' }}</td>
                                <td class="p-3">{{ $item->jam_pulang ?? '-' }}</td>
                                <td class="p-3 text-xs italic text-slate-500 max-w-xs truncate">{{ $item->note ?? '-' }}</td>
                                <td class="p-3 text-xs text-slate-600 max-w-xs truncate">{{ $item->activity_note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-400">Belum ada riwayat presensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Script Geolocation GPS -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const latInput = document.getElementById("latitude");
            const lngInput = document.getElementById("longitude");
            const statusText = document.getElementById("location-status");

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function (position) {
                        if (latInput && lngInput) {
                            latInput.value = position.coords.latitude;
                            lngInput.value = position.coords.longitude;
                        }
                        if (statusText) {
                            statusText.textContent = "✓ Lokasi GPS terkunci.";
                            statusText.className = "text-xs text-emerald-600 font-medium mb-3";
                        }
                    },
                    function (error) {
                        if (statusText) {
                            statusText.textContent = "⚠️ Gagal mengambil lokasi. Pastikan izin GPS aktif di browser Anda.";
                            statusText.className = "text-xs text-rose-600 font-medium mb-3";
                        }
                    },
                    { enableHighAccuracy: true }
                );
            }
        });
    </script>
</body>
</html>
