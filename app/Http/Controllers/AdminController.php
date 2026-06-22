<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Supplier;
use App\Models\Obat;
use Illuminate\Support\Facades\Storage;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Pembelian;
use App\Models\PembelianDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalApoteker = User::where('role', 'apoteker')->count();
        $totalSupplier = Supplier::count();
        $totalObat = Obat::count();

        // Calculate total sales revenue
        $totalSalesRevenue = PenjualanDetail::join('obat', 'penjualan_detail.KdObat', '=', 'obat.KdObat')
            ->join('penjualan', 'penjualan_detail.Nota', '=', 'penjualan.Nota')
            ->select(DB::raw('SUM(penjualan_detail.Jumlah * obat.HargaJual * (1 - penjualan.Diskon / 100)) as total'))
            ->first()->total ?? 0;

        // Calculate total restock cost
        $totalRestockCost = PembelianDetail::join('obat', 'pembelian_detail.KdObat', '=', 'obat.KdObat')
            ->join('pembelian', 'pembelian_detail.Nota', '=', 'pembelian.Nota')
            ->select(DB::raw('SUM(pembelian_detail.Jumlah * obat.HargaBeli * (1 - pembelian.Diskon / 100)) as total'))
            ->first()->total ?? 0;

        // Chart data: Monthly sales volume
        $salesPerMonth = PenjualanDetail::join('penjualan', 'penjualan_detail.Nota', '=', 'penjualan.Nota')
            ->select(DB::raw("DATE_FORMAT(penjualan.TglNota, '%Y-%m') as month"), DB::raw('SUM(penjualan_detail.Jumlah) as total_qty'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('totalPelanggan', 'totalApoteker', 'totalSupplier', 'totalObat', 'totalSalesRevenue', 'totalRestockCost', 'salesPerMonth'));
    }

    // --- MANAJEMEN APOTEKER ---
    public function indexApoteker()
    {
        $apotekers = User::where('role', 'apoteker')->paginate(10);
        return view('admin.apoteker.index', compact('apotekers'));
    }

    public function storeApoteker(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'apoteker',
        ]);

        return redirect()->route('admin.apoteker.index')->with('success', 'Apoteker baru berhasil didaftarkan.');
    }

    public function updateApoteker(Request $request, $id)
    {
        $user = User::where('role', 'apoteker')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('admin.apoteker.index')->with('success', 'Data apoteker berhasil diubah.');
    }

    // --- MANAJEMEN OBAT & SUPPLIER ---
    public function indexObatSupplier(Request $request)
    {
        $suppliers = Supplier::orderBy('NmSupler')->get();
        
        $queryObat = Obat::with('supplier');
        if ($request->filled('search_obat')) {
            $queryObat->where('NmObat', 'like', '%' . $request->search_obat . '%')
                      ->orWhere('KdObat', 'like', '%' . $request->search_obat . '%');
        }
        if ($request->filled('expiring_before')) {
            $date = $request->expiring_before;
            $queryObat->whereDate('tanggal_kadaluarsa', '<=', $date);
        }
        $obats = $queryObat->paginate(10, ['*'], 'page_obat')->withQueryString();

        return view('admin.obat_supplier.index', compact('suppliers', 'obats'));
    }

    public function storeSupplier(Request $request)
    {
        $request->validate([
            'KdSuplier' => 'required|string|max:20|unique:supplier,KdSuplier',
            'NmSupler' => 'required|string|max:255',
            'Alamat' => 'required|string|max:255',
            'Kota' => 'required|string|max:100',
            'Telpon' => 'required|string|max:20',
        ]);

        Supplier::create($request->all());

        return redirect()->route('admin.obat_supplier.index')->with('success', 'Supplier berhasil didaftarkan.');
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
            'deskripsi' => 'nullable|string',
            'dosis' => 'nullable|string',
            'efek_samping' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('obat_images', 'public');
            $data['gambar'] = $path;
        }

        Obat::create($data);

        return redirect()->route('admin.obat_supplier.index')->with('success', 'Obat berhasil didaftarkan.');
    }

    public function updateObat(Request $request, $kdObat)
    {
        $obat = Obat::findOrFail($kdObat);

        $request->validate([
            'NmObat' => 'required|string|max:255',
            'Jenis' => 'required|string|max:100',
            'Satuan' => 'required|string|max:50',
            'HargaBeli' => 'required|numeric|min:0',
            'HargaJual' => 'required|numeric|min:0',
            'Stok' => 'required|integer|min:0',
            'KdSuplier' => 'required|exists:supplier,KdSuplier',
            'tanggal_kadaluarsa' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi'     => 'nullable|string',
            'dosis'         => 'nullable|string',
            'efek_samping' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
                Storage::disk('public')->delete($obat->gambar);
            }
            $path = $request->file('gambar')->store('obat_images', 'public');
            $data['gambar'] = $path;
        }

        $obat->update($data);

        return redirect()->route('admin.obat_supplier.index')->with('success', 'Data obat berhasil diubah.');
    }

    public function toggleObatStatus($kdObat)
    {
        $obat = Obat::findOrFail($kdObat);
        $obat->status = $obat->status === 'aktif' ? 'nonaktif' : 'aktif';
        $obat->save();

        return redirect()->route('admin.obat_supplier.index')->with('success', 'Status obat berhasil diubah menjadi ' . $obat->status);
    }

    public function destroyObat($kdObat)
    {
        $obat = Obat::findOrFail($kdObat);
        $obat->delete();

        return redirect()->route('admin.obat_supplier.index')->with('success', 'Obat berhasil dihapus.');
    }

    // --- LAPORAN & REKAPITULASI ---
    public function laporan(Request $request)
    {
        // 1. Sales Report
        $querySales = PenjualanDetail::join('penjualan', 'penjualan_detail.Nota', '=', 'penjualan.Nota')
            ->join('obat', 'penjualan_detail.KdObat', '=', 'obat.KdObat')
            ->join('pelanggan', 'penjualan.KdPelanggan', '=', 'pelanggan.KdPelanggan')
            ->select(
                'penjualan.Nota',
                'penjualan.TglNota',
                'pelanggan.NmPelanggan',
                'obat.NmObat',
                'penjualan_detail.Jumlah',
                'obat.HargaJual',
                'penjualan.Diskon',
                
                DB::raw('(penjualan_detail.Jumlah * obat.HargaJual * (1 - penjualan.Diskon / 100)) as subtotal')
            );

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $querySales->whereBetween('penjualan.TglNota', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $salesReport = $querySales->orderByDesc('penjualan.TglNota')->paginate(10, ['*'], 'page_sales')->withQueryString();

        // 2. Restock (Pembelian) list
        $pembelianReport = PembelianDetail::join('pembelian', 'pembelian_detail.Nota', '=', 'pembelian.Nota')
            ->join('obat', 'pembelian_detail.KdObat', '=', 'obat.KdObat')
            ->join('supplier', 'pembelian.KdSuplier', '=', 'supplier.KdSuplier')
            ->select(
                'pembelian.Nota',
                'pembelian.TglNota',
                'supplier.NmSupler',
                'obat.NmObat',
                'pembelian_detail.Jumlah',
                'obat.HargaBeli',
                'pembelian.Diskon',
                DB::raw('(pembelian_detail.Jumlah * obat.HargaBeli * (1 - pembelian.Diskon / 100)) as subtotal')
            )
            ->orderByDesc('pembelian.TglNota')
            ->paginate(10, ['*'], 'page_pembelian')->withQueryString();

        // 3. Registered Customer list
        $customers = Pelanggan::with('user')->paginate(10, ['*'], 'page_customers');

        // Dropdowns for Restock forms
        $suppliers = Supplier::orderBy('NmSupler')->get();
        $obats = Obat::orderBy('NmObat')->get();

        return view('admin.laporan.index', compact('salesReport', 'pembelianReport', 'customers', 'suppliers', 'obats'));
    }

    // Action to add restocking
    public function storePembelian(Request $request)
    {
        $request->validate([
            'KdSuplier' => 'required|exists:supplier,KdSuplier',
            'KdObat' => 'required|exists:obat,KdObat',
            'Jumlah' => 'required|integer|min:1',
            'Diskon' => 'nullable|integer|min:0|max:100',
            'deskripsi'     => 'nullable|string',
            'dosis'         => 'nullable|string',
            'efek_samping' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $obat = Obat::where('KdObat', $request->KdObat)->lockForUpdate()->firstOrFail();

            // Increase stock
            $obat->Stok += $request->Jumlah;
            $obat->save();

            // Generate unique Nota Pembelian: PMB-YYYYMMDD-XXXX
            $today = date('Ymd');
            $count = Pembelian::whereDate('TglNota', date('Y-m-d'))->count() + 1;
            $nota = sprintf('PMB-%s-%04d', $today, $count);
            while (Pembelian::where('Nota', $nota)->exists()) {
                $count++;
                $nota = sprintf('PMB-%s-%04d', $today, $count);
            }

            // Create Pembelian
            Pembelian::create([
                'Nota' => $nota,
                'TglNota' => now(),
                'KdSuplier' => $request->KdSuplier,
                'Diskon' => $request->Diskon ?? 0,
            ]);

            // Create detail
            PembelianDetail::create([
                'Nota' => $nota,
                'KdObat' => $obat->KdObat,
                'Jumlah' => $request->Jumlah,
            ]);

            DB::commit();
            return redirect()->route('admin.laporan', ['tab' => 'pembelian'])->with('success', 'Restock obat berhasil dilakukan! Nota: ' . $nota);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses restock: ' . $e->getMessage())->withInput();
        }
    }
}
