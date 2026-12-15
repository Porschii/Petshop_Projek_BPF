<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBatch;
use Carbon\Carbon;

class ProductDetailController extends Controller
{
    public function show(Product $product)
    {
        $hariIni = Carbon::today();

        // Menghitung stok dari persediaan yang belum kedaluwarsa
        $stokLayak = ProductBatch::where('product_id', $product->id)
            ->where(function ($query) use ($hariIni) {
                $query->whereNull('expired_at')
                    ->orWhereDate('expired_at', '>=', $hariIni);
            })
            ->sum('stock_quantity');

        // Muat jumlah dan rata-rata ulasan produk.
        $product->loadCount('reviews')->loadAvg('reviews', 'rating');

        // Daftar ulasan terbaru dengan pagination.
        $reviews = $product->reviews()
            ->with('user')
            ->latest()
            ->paginate(5);

        return view('customer.produk.show', compact(
            'product',
            'stokLayak',
            'reviews'
        ));
    }
}