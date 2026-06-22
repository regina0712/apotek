<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home(Request $request)
    {
        // Fitur search and filter
        $query = Obat::where('status', 'aktif');

        if ($request->filled('search')) {
            $query->where('NmObat', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('Jenis', $request->jenis);
        }

        $obats = $query->paginate(12)->withQueryString();

        // Total jumlah obat aktif
        $totalObat = Obat::where('status', 'aktif')->count();

        // Obat paling banyak terjual
        $obatPalingLaku = Obat::where('status', 'aktif')
            ->join('penjualan_detail', 'obat.KdObat', '=', 'penjualan_detail.KdObat')
            ->select('obat.*', \DB::raw('SUM(penjualan_detail.Jumlah) as total_terjual'))
            ->groupBy('obat.KdObat')
            ->orderByDesc('total_terjual')
            ->limit(4)
            ->get();

        // If there are no sales details yet, fallback to top stock or just empty
        if ($obatPalingLaku->isEmpty()) {
            $obatPalingLaku = Obat::where('status', 'aktif')->orderByDesc('Stok')->limit(4)->get();
        }

        // Get unique jenis for filter dropdown
        $jenisList = Obat::where('status', 'aktif')->select('Jenis')->distinct()->pluck('Jenis');

        return view('public.index', compact('obats', 'totalObat', 'obatPalingLaku', 'jenisList'));
    }

    public function detail($kdObat)
    {
        $obat = Obat::with('supplier')->findOrFail($kdObat);
        return view('public.detail', compact('obat'));
    }
}
