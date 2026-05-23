<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use App\Models\WebProduct;
use DB;
use Illuminate\Http\Request;

class ShopController extends Controller
{

    public function shop(Request $request)
    {

        if ($request->id) {
            $cat_id = $request->id;
            $categories = Category::findOrFail($request->id)->children;
            $category = Category::findOrFail($request->id);
            $products = $category->allWebProducts()->orderByDesc('id')->get();
        } else {
            $categories = Category::whereNull('parent_id')->get();
            $products = WebProduct::orderByDesc('id')->get();
            $category = null;
        } 
 


        return view('shop.shop', compact('products', 'category', 'categories'));
    }


    public function search(Request $request)
    {
        $search = $request->query('search');
        $keywords = $search ? preg_split('/\s+/', $search) : [];

        $products = Product::query()
            ->when($keywords, function ($query, $keywords) {
                foreach ($keywords as $word) {
                    $query->where(function ($q) use ($word) {
                        $q->where('fa_name', 'LIKE', "%{$word}%")
                            ->orWhere('en_name', 'LIKE', "%{$word}%")
                            ->orWhere('short_des', 'LIKE', "%{$word}%")
                            ->orWhere('long_des', 'LIKE', "%{$word}%")
                            ->orWhereHas('categories', function ($q3) use ($word) {
                                $q3->where('title', 'LIKE', "%{$word}%");
                            });
                    });
                }
            })
            ->get();

        return view('shop.search', compact('products', 'search'));
    }



    public function product_detail(Request $request)
    {
        $product = WebProduct::where('id', $request->id)->with(['galleries', 'category'])
            ->firstOrFail();

        

        return view('shop.product', compact('product'));
    }


    public function get_variant(Request $request)
    {
        $productId = (int) $request->input('product_id');
        $details = $request->input('details', []); // e.g. ['3','5']

        $detailIds = collect($details)
            ->map(fn($d) => (int) $d)
            ->unique()
            ->values()
            ->all();


        $n = count($detailIds);
        if ($n === 0) {
            return response()->json(['available' => false]);
        }

        // load product and check if it has variants
        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['available' => false]);
        }


        if ($product->product_variants()->count() === 0) {
            return response()->json([
                'available' => (bool) $product->is_available(),
                'price' => (int) $product->base_price,
                'price_formatted' => number_format($product->base_price),
                'stock' => (int) $product->base_stock,
                'max_order' => (int) $product->base_max_order,
                'computed_max_qty' => $product->base_max_order == 0 ? (int) $product->base_stock : min((int) $product->base_stock, (int) $product->base_max_order),
            ]);
        }





        /*
          Query logic:
          - نگاه کن به جدول pivot `product_variant_details` (aliased as pvd)
          - محدودش کن به ردیف‌هایی که جزئیات در لیست ما هستند (WHERE IN ...)
          - گروپ‌بای روی product_variant_id
          - HAVING:
             1) تعداد distinct جزئیات match برابر با n (تعداد آیتم‌های ورودی)
             2) و تعداد کل جزئیات آن واریانت (از subquery روی همان جدول) هم برابر n => یعنی هیچ detail اضافی‌ای ندارد
          - همچنین محدود کنیم به واریانت‌هایی که متعلق به همین product هستند با join به product_variants (pv)
        */

        $matchingVariantIds = DB::table('product_variant_details as pvd')
            ->join('product_variants as pv', 'pv.id', '=', 'pvd.product_variant_id')
            ->where('pv.product_id', $productId)
            ->whereIn('pvd.product_variety_detail_id', $detailIds)
            ->select('pvd.product_variant_id')
            ->groupBy('pvd.product_variant_id')
            ->havingRaw('COUNT(DISTINCT pvd.product_variety_detail_id) = ? AND (SELECT COUNT(*) FROM product_variant_details pvdd WHERE pvdd.product_variant_id = pvd.product_variant_id) = ?', [$n, $n])
            ->limit(1)
            ->pluck('product_variant_id');

        if ($matchingVariantIds->isEmpty()) {
            return response()->json(['available' => false]);
        }

        // fetch the variant
        $variant = ProductVariant::find($matchingVariantIds->first());
        if (!$variant) {
            return response()->json(['available' => false]);
        }

        // If variant has zero stock -> treat not available
        if ((int) $variant->stock <= 0) {
            return response()->json(['available' => false]);
        }

        $computedMax = $variant->max_order == 0 ? (int) $variant->stock : min((int) $variant->stock, (int) $variant->max_order);

        $finalPrice = (int) $variant->price;
        $oldPrice = null;

        if ($product->discount_percent > 0) {
            $oldPrice = $finalPrice;
            $finalPrice = round($finalPrice * (100 - $product->discount_percent) / 100);
        }

        return response()->json([
            'available' => true,
            'variant_id' => (int) $variant->id,
            'price' => $finalPrice,
            'price_formatted' => number_format($finalPrice),
            'old_price' => $oldPrice ? number_format($oldPrice) : null,
            'stock' => (int) $variant->stock,
            'max_order' => (int) $variant->max_order,
            'computed_max_qty' => $computedMax,
        ]);


    }
}
