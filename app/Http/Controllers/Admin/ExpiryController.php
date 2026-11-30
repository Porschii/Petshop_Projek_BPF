<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductBatch;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpiryController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = Carbon::today();
        $batasTanggal = Carbon::today()->addDays(30);

        // Menghitung jumlah persediaan berdasarkan status
        $jumlahKedaluwarsa = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '<', $hariIni)
            ->count();

        $jumlahSegeraKedaluwarsa = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '>=', $hariIni)
            ->whereDate('expired_at', '<=', $batasTanggal)
            ->count();

        $jumlahAman = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '>', $batasTanggal)
            ->count();

        $jumlahBelumDiatur = ProductBatch::whereNull('expired_at')
            ->count();

        // Mengambil data persediaan
        $persediaan = ProductBatch::with('product')
            ->when($request->search, function ($query, $search) {
                $query->where('batch_code', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($produk) use ($search) {
                        $produk->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kedaluwarsa.index', compact(
            'persediaan',
            'jumlahKedaluwarsa',
            'jumlahSegeraKedaluwarsa',
            'jumlahAman',
            'jumlahBelumDiatur'
        ));
    }
}