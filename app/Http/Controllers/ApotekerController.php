<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Supplier;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApotekerController extends Controller
{
    public function dashboard()
    {
        $totalObat = Obat::count();
        $totalPenjualan = Penjualan::count();
        $totalKadaluarsa = Obat::where('tanggal_kadaluarsa', '<', now()->toDateString())->count();
        $stokMenipis = Obat::where('Stok', '<', 10)->count();

        // Direct sales chart data (last 7 days)
        $salesChart = Penjualan::select(DB::raw('DATE(TglNota) as date'), DB::raw('COUNT(*) as count'))
            ->where('TglNota', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('apoteker.dashboard', compact('totalObat', 'totalPenjualan', 'totalKadaluarsa', 'stokMenipis', 'salesChart'));
    }

    // --- KELOLA OBAT ---
    public function indexObat(Request $request)
    {
        $query = Obat::with('supplier');

        if ($request->filled('search')) {
            $query->where('NmObat', 'like', '%' . $request->search . '%')
                  ->orWhere('KdObat', 'like', '%' . $request->search . '%');
        }

        $obats = $query->paginate(10)->withQueryString();
        $suppliers = Supplier::orderBy('NmSupler')->get();

        return view('apoteker.obat.index', compact('obats', 'suppliers'));
    }

    public function storeObat(Request $request)
    {
        $request->validate([
            'KdObat' => 'required|string|max:20|unique:obat,KdObat',
            'NmObat' => 'required|string|max:255',
            'Jenis' => 'required|string|max:100',
            'Satuan' => 'required|string|max:50',
            'HargaBeli' => 'required|numeric|min:0',
            'HargaJual' => 'required|numeric|min:0',
            'Stok' => 'required|integer|min:0',
            'KdSuplier' => 'required|exists:supplier,KdSuplier',
            'tanggal_kadaluarsa' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Obat::create($request->all());

        return redirect()->route('apoteker.obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function destroyObat($kdObat)
    {
        $obat = Obat::findOrFail($kdObat);
        $obat->delete();

        return redirect()->route('apoteker.obat.index')->with('success', 'Obat berhasil dihapus.');
    }

    // --- TRANSAKSI & HISTORI PENJUALAN ---
    public function indexPenjualan(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'penjualanDetail.obat']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('Nota', 'like', '%' . $search . '%')
                  ->orWhereHas('pelanggan', function($q) use ($search) {
                      $q->where('NmPelanggan', 'like', '%' . $search . '%');
                  });
        }

        $penjualans = $query->orderByDesc('TglNota')->paginate(10)->withQueryString();
        $pelanggans = Pelanggan::orderBy('NmPelanggan')->get();
        $obats = Obat::where('status', 'aktif')->where('Stok', '>', 0)->orderBy('NmObat')->get();

        return view('apoteker.penjualan.index', compact('penjualans', 'pelanggans', 'obats'));
    }

    public function storePenjualan(Request $request)
    {
        $request->validate([
            'KdPelanggan' => 'required|exists:pelanggan,KdPelanggan',
            'KdObat' => 'required|exists:obat,KdObat',
            'Jumlah' => 'required|integer|min:1',
            'Diskon' => 'nullable|integer|min:0|max:100',
        ]);

        DB::beginTransaction();
        try {
            $obat = Obat::where('KdObat', $request->KdObat)->lockForUpdate()->firstOrFail();

            if ($obat->Stok < $request->Jumlah) {
                DB::rollBack();
                return back()->with('error', 'Stok obat tidak mencukupi. Stok saat ini: ' . $obat->Stok)->withInput();
            }

            // Deduct stock
            $obat->Stok -= $request->Jumlah;
            $obat->save();

            // Generate unique Nota
            $today = date('Ymd');
            $count = Penjualan::whereDate('TglNota', date('Y-m-d'))->count() + 1;
            $nota = sprintf('INV-%s-%04d', $today, $count);
            while (Penjualan::where('Nota', $nota)->exists()) {
                $count++;
                $nota = sprintf('INV-%s-%04d', $today, $count);
            }

            // Create Penjualan
            Penjualan::create([
                'Nota' => $nota,
                'TglNota' => now(),
                'KdPelanggan' => $request->KdPelanggan,
                'Diskon' => $request->Diskon ?? 0,
            ]);

            // Create Detail
            PenjualanDetail::create([
                'Nota' => $nota,
                'KdObat' => $obat->KdObat,
                'Jumlah' => $request->Jumlah,
            ]);

            DB::commit();
            return redirect()->route('apoteker.penjualan.index')->with('success', 'Transaksi penjualan berhasil dibuat! Nota: ' . $nota);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage())->withInput();
        }
    }

    // --- MANAJEMEN KEDALUWARSA ---
    public function indexKadaluarsa(Request $request)
    {
        $today = now()->toDateString();
        $warningDate = now()->addDays(30)->toDateString(); // Near expiry in 30 days

        $filter = $request->get('filter', 'all'); // 'all', 'expired', 'near'
        $query = Obat::with('supplier');

        if ($filter === 'expired') {
            $query->where('tanggal_kadaluarsa', '<', $today);
        } elseif ($filter === 'near') {
            $query->whereBetween('tanggal_kadaluarsa', [$today, $warningDate]);
        } else {
            $query->where('tanggal_kadaluarsa', '<=', $warningDate);
        }

        if ($request->filled('search')) {
            $query->where('NmObat', 'like', '%' . $request->search . '%');
        }

        $obats = $query->orderBy('tanggal_kadaluarsa')->paginate(10)->withQueryString();

        return view('apoteker.kadaluarsa.index', compact('obats', 'filter'));
    }

    public function destroyKadaluarsa($kdObat)
    {
        $obat = Obat::findOrFail($kdObat);
        
        // Ensure it is indeed expired
        if ($obat->tanggal_kadaluarsa < now()->toDateString()) {
            $obat->delete();
            return redirect()->route('apoteker.kadaluarsa.index')->with('success', 'Obat kedaluwarsa berhasil dihapus.');
        }

        return redirect()->route('apoteker.kadaluarsa.index')->with('error', 'Obat belum melewati tanggal kedaluwarsa.');
    }
}
