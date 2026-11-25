<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Transaction;
use App\Models\WasteType;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    /**
     * Dashboard Utama Nasabah
     */
    public function dashboard(Request $request)
    {
        $user           = $request->user()->load('target');
        $total_weight   = (float)(Deposit::where('user_id', $user->id)->where('status', 'diverifikasi')->sum('weight') ?? 0);
        $total_deposits = Deposit::where('user_id', $user->id)->count();
        $target_weight  = ($user->target && (float)$user->target->target_weight > 0)
                            ? (float)$user->target->target_weight
                            : 10.0;
        $progress_pct   = $target_weight > 0 ? min(100, round(($total_weight / $target_weight) * 100)) : 0;

        $recent_deposits = Deposit::with('wasteType')
            ->where('user_id', $user->id)
            ->latest('id')
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'user', 'total_weight', 'total_deposits',
            'target_weight', 'progress_pct', 'recent_deposits'
        ));
    }

    /**
     * Tampilkan Form Setor Sampah
     */
    public function setorForm()
    {
        $waste_types = WasteType::where('status', 'active')->orderBy('name', 'asc')->get();

        return view('user.setor', compact('waste_types'));
    }

    /**
     * Simpan Pengajuan Setor Sampah
     */
    public function setor(Request $request)
    {
        $data = $request->validate([
            'waste_type_id' => 'required|exists:waste_types,id',
            'weight'        => 'required|numeric|min:0.01',
            'deposit_date'  => 'required|date',
            'notes'         => 'nullable|string|max:1000'
        ]);

        $waste       = WasteType::where('id', $data['waste_type_id'])->firstOrFail();
        $total_value = round($data['weight'] * $waste->price_per_kg, 2);
        $points      = (int)ceil($data['weight'] * 10);

        Deposit::create([
            'user_id'       => $request->user()->id,
            'waste_type_id' => $waste->id,
            'weight'        => $data['weight'],
            'price_per_kg'  => $waste->price_per_kg,
            'total_value'   => $total_value,
            'points'        => $points,
            'deposit_date'  => $data['deposit_date'],
            'notes'         => $data['notes'] ?? null,
            'status'        => 'menunggu'
        ]);

        return back()->with('success', 'Pengajuan setoran sampah berhasil dikirim!');
    }

    /**
     * Riwayat Mutasi Saldo & Transaksi Nasabah
     */
    public function riwayat(Request $request)
    {
        $user         = $request->user();
        $transactions = Transaction::with('deposit.wasteType')
            ->where('user_id', $user->id)
            ->latest('id')
            ->get();

        return view('user.riwayat', compact('user', 'transactions'));
    }

    /**
     * Halaman Profil Nasabah
     */
    public function profil(Request $request)
    {
        $user = $request->user()->load('target');

        // Statistik ringkas
        $total_weight   = (float)(Deposit::where('user_id', $user->id)->where('status', 'diverifikasi')->sum('weight') ?? 0);
        $total_deposits = Deposit::where('user_id', $user->id)->count();
        $verified_count = Deposit::where('user_id', $user->id)->where('status', 'diverifikasi')->count();

        return view('user.profil', compact('user', 'total_weight', 'total_deposits', 'verified_count'));
    }

    /**
     * Update Profil Nasabah
     */
    public function updateProfil(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|max:100|unique:users,email,' . $user->id,
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'remove_avatar' => 'nullable|boolean',
            'password'      => 'nullable|string|min:6|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan pengguna lain.',
            'phone.required'     => 'Nomor telepon wajib diisi.',
            'address.required'   => 'Alamat lengkap wajib diisi.',
            'avatar.image'       => 'File foto profil harus berupa gambar.',
            'avatar.mimes'       => 'Format foto harus berupa: jpeg, png, jpg, webp, atau gif.',
            'avatar.max'         => 'Ukuran foto profil maksimal 2MB.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->name    = $validated['name'];
        $user->email   = $validated['email'];
        $user->phone   = $validated['phone'];
        $user->address = $validated['address'];

        // Hapus foto profil jika dicentang / diminta
        if ($request->boolean('remove_avatar')) {
            if ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar))) {
                @unlink(public_path('uploads/avatars/' . $user->avatar));
            }
            $user->avatar = null;
        }

        // Upload foto profil baru
        if ($request->hasFile('avatar')) {
            // Hapus file lama jika ada
            if ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar))) {
                @unlink(public_path('uploads/avatars/' . $user->avatar));
            }

            $file      = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();
            $filename  = 'avatar_' . $user->id . '_' . time() . '.' . $extension;

            // Pastikan folder tujuan ada
            $destinationPath = public_path('uploads/avatars');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);
            $user->avatar = $filename;
        }

        if (!empty($validated['password'])) {
            $user->password = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profil dan foto berhasil diperbarui!');
    }
}
