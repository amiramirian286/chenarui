<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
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
            $products = $category->allProducts();
        } else {
            $categories = Category::whereNull('parent_id')->get();
            $products = Product::whereNotNull('id');
            $category = null;
        }

        if ($request->filter) {

            // *****
            if ($request->mojudi) {
                $products = $products->where(function ($q) {
                    $q->whereHas('product_variants', function ($variantQuery) {
                        $variantQuery->where('stock', '>', 0);
                    })
                        ->orWhere(function ($q2) {
                            $q2->whereDoesntHave('product_variants')
                                ->where('base_stock', '>', 0);
                        });
                });
            }

            // *****
            if ($request->discount) {
                $products = $products->where('discount_percent', '>', 0);
            }

            // *****
            if ($request->price) {
                $priceRange = explode(';', $request->price);
                $minPrice = (int) $priceRange[0];
                $maxPrice = (int) $priceRange[1];
                $products = $products->where(function ($q) use ($minPrice, $maxPrice) {

                    // حالت 1: خدمت variant دارد و قیمت variant داخل بازه است
                    $q->whereHas('product_variants', function ($variantQuery) use ($minPrice, $maxPrice) {
                        $variantQuery->whereBetween('price', [$minPrice, $maxPrice]);
                    })

                        // حالت 2: خدمت variant ندارد و base_price داخل بازه است
                        ->orWhere(function ($q2) use ($minPrice, $maxPrice) {
                            $q2->whereDoesntHave('product_variants')
                                ->whereBetween('base_price', [$minPrice, $maxPrice]);
                        });

                });
            }

            // *****
            if ($request->category) {
                $req_cat = $request->category;
                if ($request->sort) {
                    $req_cat = json_decode($req_cat = $request->category, true);
                }
                foreach ($req_cat as $cat_id) {
                    $category_ids[] = Category::findOrFail($cat_id)->getAllChildrenIds();
                }
                $categoryId = collect($category_ids)->flatten()->unique();
                $products = $products->whereHas('product_categories', function ($query) use ($categoryId) {
                    $query->whereIn('category_id', $categoryId);
                });
            }


        }

        if ($request->sort) {
            switch ($request->sort) {
                case 'new':
                    $products = $products->orderByDesc('id');
                    break;
                case 'low':
                    $products = $products->select('*')
                        ->selectSub(function ($query) {
                            $query->selectRaw('
                CASE
                    WHEN EXISTS (
                        SELECT 1 FROM product_variants 
                        WHERE product_variants.product_id = products.id
                    )
                    THEN (
                        SELECT MIN(price)
                        FROM product_variants
                        WHERE product_variants.product_id = products.id
                    )
                    ELSE products.base_price
                END
            ');
                        }, 'min_price')
                        ->orderBy('min_price', 'ASC');
                    break;
                case 'high':
                    $products = $products->select('*')
                        ->selectSub(function ($query) {
                            $query->selectRaw('
                CASE
                    WHEN EXISTS (
                        SELECT 1 FROM product_variants 
                        WHERE product_variants.product_id = products.id
                    )
                    THEN (
                        SELECT MAX(price)
                        FROM product_variants
                        WHERE product_variants.product_id = products.id
                    )
                    ELSE products.base_price
                END
            ');
                        }, 'max_price')
                        ->orderBy('max_price', 'DESC');
                    break;
                case 'off':
                    $products = $products->orderByDesc('discount_percent');
                    break;
                case 'aToz':
                    $products = $products->orderBy('fa_name');
                    break;
                case 'rating':
                    $products = $products->withAvg('reviews', 'rate')->orderByDesc('reviews_avg_rate');
                    break;
            }
        } else {
            $products = $products->orderByDesc('id');
        }


        $products = $products
            ->get();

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
        $product = Product::where('id', $request->id)
            ->firstOrFail();

        $product_categories = ProductCategory::where('product_id', $request->id)->get();

        $category_ids = $product_categories->pluck('category_id');
        $related_products = Product::whereHas('product_categories', function ($query) use ($category_ids) {
            $query->whereIn('category_id', $category_ids);
        })
            ->where('id', '!=', $request->id)
            ->distinct()
            ->limit(7)
            ->get();

        return view('shop.product', compact('product', 'related_products'));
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
