<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function dashboard(Request $request)
    {
        $pelanggan = Auth::user()->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('home')->with('error', 'Profil pelanggan tidak ditemukan.');
        }

        $query = Obat::where('status', 'aktif');

        if ($request->filled('search')) {
            $query->where('NmObat', 'like', '%' . $request->search . '%');
        }

        $obats = $query->paginate(10)->withQueryString();

        // Get past purchase transactions
        $historiPenjualan = Penjualan::with(['penjualanDetail.obat'])
            ->where('KdPelanggan', $pelanggan->KdPelanggan)
            ->orderByDesc('TglNota')
            ->get();

        return view('pelanggan.dashboard', compact('pelanggan', 'obats', 'historiPenjualan'));
    }

    public function beli(Request $request)
    {
        $request->validate([
            'KdObat' => 'required|exists:obat,KdObat',
            'Jumlah' => 'required|integer|min:1',
        ]);

        $pelanggan = Auth::user()->pelanggan;
        if (!$pelanggan) {
            return back()->with('error', 'Profil pelanggan tidak ditemukan.');
        }

        DB::beginTransaction();
        try {
            $obat = Obat::where('KdObat', $request->KdObat)->lockForUpdate()->firstOrFail();

            if ($obat->status !== 'aktif') {
                DB::rollBack();
                return back()->with('error', 'Obat ini sedang tidak aktif.');
            }

            if ($obat->Stok < $request->Jumlah) {
                DB::rollBack();
                return back()->with('error', 'Stok obat tidak mencukupi. Stok saat ini: ' . $obat->Stok);
            }

            // Generate unique Nota: INV-YYYYMMDD-XXXX
            $today = date('Ymd');
            $count = Penjualan::whereDate('TglNota', date('Y-m-d'))->count() + 1;
            $nota = sprintf('INV-%s-%04d', $today, $count);
            while (Penjualan::where('Nota', $nota)->exists()) {
                $count++;
                $nota = sprintf('INV-%s-%04d', $today, $count);
            }

            // Deduct stock
            $obat->Stok -= $request->Jumlah;
            $obat->save();

            // Create Penjualan
            $penjualan = Penjualan::create([
                'Nota' => $nota,
                'TglNota' => now(),
                'KdPelanggan' => $pelanggan->KdPelanggan,
                'Diskon' => 0,
            ]);

            // Create PenjualanDetail
            PenjualanDetail::create([
                'Nota' => $nota,
                'KdObat' => $obat->KdObat,
                'Jumlah' => $request->Jumlah,
            ]);

            DB::commit();
            return redirect()->route('pelanggan.dashboard')->with('success', 'Pembelian obat berhasil! Nota: ' . $nota);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pembelian: ' . $e->getMessage());
        }
    }
}
