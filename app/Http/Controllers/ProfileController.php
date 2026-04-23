<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user         = Auth::user();
        $verification = Verification::where('user_id', $user->id)->latest()->first();

        $stats = [
            'total_items'   => $user->items()->count(),
            'total_rentals' => Rental::where('penyewa_id', $user->id)->count(),
        ];

        return view('profile.index', compact('user', 'verification', 'stats'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'nim'       => 'nullable|string|max:20|unique:users,nim,' . $user->id,
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'whatsapp'  => 'nullable|string|max:20',
            'lokasi'    => 'nullable|string|max:255',
            'password'  => 'nullable|string|min:8|confirmed',
            'avatar'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function uploadVerification(Request $request)
    {
        $validated = $request->validate([
            'tipe' => 'required|in:ktm,ktp',
            'file' => 'required|file|mimes:jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('file')->store('verifications', 'public');

        Verification::updateOrCreate(
            ['user_id' => Auth::id(), 'tipe' => $validated['tipe']],
            ['file' => $path, 'status' => 'pending']
        );

        return back()->with('success', 'Dokumen verifikasi berhasil diunggah. Menunggu review admin.');
    }

    public function destroy(Request $request)
    {
        $request->validate(['password' => 'required']);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->with('error', 'Password tidak sesuai.');
        }

        $user = Auth::user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();

        return redirect()->route('welcome')->with('success', 'Akun berhasil dihapus.');
    }
}
