<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\WorkSchedule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InternshipController extends Controller
{
    private array $participantRoles = ['magang', 'magang_hub'];

    public function showLoginForm()
    {
        if (Auth::guard('web')->check()) {
            $role = strtolower(Auth::guard('web')->user()->role ?? '');

            return $role === 'admin'
                ? redirect('/admin')
                : redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            $user = Auth::guard('web')->user();
            $role = strtolower($user->role ?? '');

            if ($role === 'admin') {
                return redirect('/admin');
            }

            if (in_array($role, $this->participantRoles, true)) {
                return redirect()->route('dashboard');
            }

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Role akun Anda tidak memiliki akses ke sistem ini.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function dashboard()
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $role = strtolower($user->role ?? '');

        if ($role === 'admin') {
            return redirect('/admin');
        }

        if (!in_array($role, $this->participantRoles, true)) {
            return redirect()->route('login');
        }

        $today = Carbon::today()->toDateString();

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $history = Attendance::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->take(10)
            ->get();

        $activeSchedule = WorkSchedule::getActiveSchedule();

        return view('dashboard', compact('user', 'todayAttendance', 'history', 'activeSchedule'));
    }

    public function storeAttendance(Request $request)
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $role = strtolower($user->role ?? '');

        if ($role === 'admin') {
            return redirect('/admin');
        }

        if (!in_array($role, $this->participantRoles, true)) {
            return redirect()->route('login');
        }

        $today = Carbon::today()->toDateString();
        $nowTime = Carbon::now();
        $now = $nowTime->format('H:i:s');

        $activeSchedule = WorkSchedule::getActiveSchedule();

        $attendance = Attendance::firstOrNew([
            'user_id' => $user->id,
            'tanggal' => $today,
        ]);

        $action = $request->input('action');

        // Tentukan status kehadiran efektif (untuk aksi masuk pakai input baru, untuk kembali/pulang pakai status tersimpan)
        $effectiveStatus = $action === 'masuk'
            ? $request->status_kehadiran
            : ($attendance->status_kehadiran ?: $request->status_kehadiran);

        // KOORDINAT KANTOR OMBUDSMAN RI KALSEL
        $officeLat = -3.31114652596619;
        $officeLng = 114.58907361124265;

        // Validasi GPS hanya jika status kehadiran adalah WFO
        if (
            $effectiveStatus === 'WFO' &&
            in_array($action, ['masuk', 'kembali', 'pulang'], true)
        ) {
            if (!$request->latitude || !$request->longitude) {
                return back()->withErrors([
                    'location' => 'Lokasi GPS tidak terdeteksi. Harap aktifkan GPS dan izinkan akses lokasi di browser Anda.'
                ]);
            }

            $distance = $this->calculateDistance((float)$request->latitude, (float)$request->longitude, $officeLat, $officeLng);

            if ($distance > 150) {
                $pesanAksi = match($action) {
                    'masuk'   => 'Absen WFO',
                    'kembali' => 'Kembali Kantor',
                    'pulang'  => 'Absen Pulang',
                    default   => 'Presensi'
                };

                return back()->withErrors([
                    'location' => "Gagal {$pesanAksi}! Anda berada " . round($distance) . " meter dari kantor. Maksimal jarak radius adalah 150 meter."
                ]);
            }
        }

        // AKSI ABSEN MASUK
        if ($action === 'masuk') {
            $rules = [
                'status_kehadiran' => 'required|in:WFO,WFH,Izin',
                'bukti_wfh'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'latitude'         => 'nullable|numeric',
                'longitude'        => 'nullable|numeric',
            ];

            $maxJamMasuk = $activeSchedule->max_jam_masuk;
            $lateThreshold = Carbon::createFromTimeString($maxJamMasuk);

            if ($nowTime->greaterThan($lateThreshold)) {
                $rules['note'] = 'required|string|min:5';
            } else {
                $rules['note'] = 'nullable|string';
            }

            $formattedMaxJam = Carbon::parse($maxJamMasuk)->format('H:i');

            $request->validate($rules, [
                'note.required' => "Anda terlambat (absen lewat jam {$formattedMaxJam} - Skema: {$activeSchedule->name}). Wajib mengisi alasan/catatan keterlambatan!",
                'note.min'      => 'Catatan keterlambatan minimal 5 karakter.'
            ]);

            $attendance->jam_masuk = $now;
            $attendance->status_kehadiran = $request->status_kehadiran;
            $attendance->note = $request->note;

            if ($request->hasFile('bukti_wfh')) {
                $path = $request->file('bukti_wfh')->store('bukti_wfh', 'public');
                $attendance->bukti_wfh = $path;
            }
        }
        elseif ($action === 'izin_keluar') {
            $attendance->mulai_istirahat = $now;
        }
        elseif ($action === 'kembali') {
            $attendance->selesai_istirahat = $now;
        }
        // AKSI ABSEN PULANG
        elseif ($action === 'pulang') {
            $jamPulangMinimal = Carbon::createFromTimeString($activeSchedule->jam_pulang_minimal);
            if ($nowTime->lessThan($jamPulangMinimal)) {
                $formattedPulang = Carbon::parse($activeSchedule->jam_pulang_minimal)->format('H:i');
                return back()->withErrors([
                    'pulang' => "Belum waktunya absen pulang. Jam minimal pulang untuk skema '{$activeSchedule->name}' adalah pukul {$formattedPulang} WITA."
                ]);
            }

            $request->validate([
                'activity_note'  => 'required|string|min:10',
                'activity_proof' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5048',
            ], [
                'activity_note.required'  => 'Wajib mengisi catatan kegiatan harian sebelum absen pulang!',
                'activity_note.min'       => 'Catatan kegiatan harian minimal 10 karakter.',
                'activity_proof.required' => 'Wajib mengunggah bukti/foto kegiatan harian sebelum absen pulang!',
                'activity_proof.mimes'    => 'Format file bukti harus berupa Gambar (JPG/PNG) atau Dokumen (PDF/DOC/DOCX).',
            ]);

            $attendance->jam_pulang = $now;
            $attendance->activity_note = $request->activity_note;

            if ($request->hasFile('activity_proof')) {
                $path = $request->file('activity_proof')->store('bukti_kegiatan', 'public');
                $attendance->activity_proof = $path;
            }
        }

        $attendance->save();

        return redirect()->back()->with('success', 'Presensi berhasil diperbarui!');
    }

    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
