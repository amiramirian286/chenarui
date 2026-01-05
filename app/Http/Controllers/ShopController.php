<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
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
                $products = $products->whereHas('product_variety_details', function ($query) {
                    $query->where('stock', '>', 0);
                }, '>=', 1);
            }

            // *****
            if ($request->discount) {
                $products = $products->whereHas('product_variety_details', function ($query) {
                    $query->whereNotNull('discounted_price');
                }, '>=', 1);
            }
            
            // *****
            if ($request->price) {
                $priceRange = explode(';', $request->price);
                $minPrice = (int) $priceRange[0];  
                $maxPrice = (int) $priceRange[1];  
                $products = $products->whereHas('product_variety_details', function ($query) use ($minPrice, $maxPrice) {
                    $query->where(function ($query) use ($minPrice, $maxPrice) {
                            $query->whereBetween('final_price', [$minPrice, $maxPrice]);
                    });
                });
            }

            // *****
            if ($request->category) {
                $req_cat = $request->category;
                if($request->sort){$req_cat = json_decode($req_cat = $request->category,true);}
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
                            $query->selectRaw('MIN(final_price)')
                                ->from('product_variety_details')
                                ->whereColumn('product_variety_details.product_id', 'products.id')
                                ->whereNull('deleted_at');
                        }, 'min_price') 
                        ->orderBy('min_price', 'ASC');
                    break;
                case 'high':
                    $products = $products->select('*')
                        ->selectSub(function ($query) {
                            $query->selectRaw('MAX(final_price)')
                                ->from('product_variety_details')
                                ->whereColumn('product_variety_details.product_id', 'products.id')
                                ->whereNull('deleted_at');
                        }, 'min_price') 
                        ->orderBy('min_price', 'DESC');
                    break;
                case 'off':
                    $products = $products
                        ->select('*')
                        ->selectSub(function ($query) {
                            $query->selectRaw('MAX((price - discounted_price) / price * 100)')
                                ->from('product_variety_details')
                                ->whereColumn('product_variety_details.product_id', 'products.id')
                                ->whereNotNull('discounted_price')
                                ->whereNull('deleted_at');
                        }, 'max_discount_percent')
                        ->orderByDesc('max_discount_percent');
                    // $products = $products->whereHas('product_variety_details', function ($query) {
                    //     $query->whereNotNull('discounted_price');
                    // });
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
            ->whereHas('product_variety_details')
            ->paginate(12)
            ;

        return view('shop.shop', compact('products', 'category', 'categories'));
    }


    public function search(Request $request)
    {
        $search = $request->query('search');
        $keywords = $search ? preg_split('/\s+/', $search) : [];
    
        $products = Product::query()
            ->whereHas('product_variety_details')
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
            ->paginate(12);
    
        return view('shop.search', compact('products', 'search'));
    }



    public function product_detail(Request $request)
    {
        $product = Product::where('id', $request->id)
            ->whereHas('product_variety_details')
            ->firstOrFail();
        return view('shop.product', compact('product'));
    }

}
