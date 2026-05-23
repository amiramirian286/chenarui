<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\City;
use App\Models\Neighbourhood;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVarietyDetail;
use App\Models\Province;
use App\Models\Send;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Log;

class CartController extends Controller
{
    public function cart_show()
    {
        $identity = $this->getCartIdentifier();
        if ($identity[0] == 'user') {
            $carts = Cart::where('user_id', $identity[1])->get();
        }else{
            $carts = Cart::where('user_key', $identity[1])->get();
        }
        return view('order.cart', compact('carts'));
    }


    

    public function cart_update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer',
        ]);

        $product_id = $request->product_id;
        $quantity = $request->quantity;

        if ($quantity <= 0) {
            return redirect()->back()->with('error', 'شناسه کالا صحیح نمی‌باشد.');
        }

        $product = Product::findOrFail($product_id);

        $selectedDetails = collect($request->all())
            ->filter(function ($value, $key) {
                return str_starts_with($key, 'variety_');
            })
            ->values()
            ->map(fn($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        $product_variant = null;
        $product_variant_id = null;


        if (count($selectedDetails) > 0) {

            $n = count($selectedDetails);

            $matchingVariantIds = DB::table('product_variant_details as pvd')
                ->join('product_variants as pv', 'pv.id', '=', 'pvd.product_variant_id')
                ->where('pv.product_id', $product_id)
                ->whereIn('pvd.product_variety_detail_id', $selectedDetails)
                ->select('pvd.product_variant_id')
                ->groupBy('pvd.product_variant_id')
                ->havingRaw(
                    'COUNT(DISTINCT pvd.product_variety_detail_id) = ? 
                     AND (SELECT COUNT(*) 
                          FROM product_variant_details pvdd 
                          WHERE pvdd.product_variant_id = pvd.product_variant_id) = ?',
                    [$n, $n]
                )
                ->limit(1)
                ->pluck('pvd.product_variant_id');

            if ($matchingVariantIds->isEmpty()) {
                return redirect()->back()->with('error', 'ترکیب انتخاب‌شده موجود نیست.');
            }

            $product_variant = ProductVariant::find($matchingVariantIds->first());

            if (!$product_variant) {
                return redirect()->back()->with('error', 'ترکیب انتخاب‌شده موجود نیست.');
            }

            if ($product_variant->product_id != $product->id) {
                return redirect()->back()->with('error', 'اطلاعات نامعتبر است.');
            }

            $product_variant_id = $product_variant->id;
        }

        $has_variant = !is_null($product_variant);

        $identity = $this->getCartIdentifier();

        if ($identity[0] == 'user') {
            $carts = Cart::where('user_id', $identity[1])->get();
        } else {
            $carts = Cart::where('user_key', $identity[1])->get();
        }

        if ($product->discount_percent > 0) {
            $discount = 1;
        } else {
            $discount = 0;
        }

        if ($has_variant) {

            if ($quantity > $product_variant->stock) {
                return redirect()->back()->with('error', 'تعداد اضافه شده بیش از موجودی خدمت است. موجودی باقیمانده: ' . $product_variant->stock . ' عدد');
            }

            $existingItem = false;

            foreach ($carts as $cart) {
                if ($cart->product_variant_id == $product_variant_id) {
                    $existingItem = true;
                    $existingCartItem = $cart;
                    break;
                }
            }

            $removed_quantity = $quantity;

            if ($existingItem) {

                $quantity += $existingCartItem->quantity;

                if ($quantity > $product_variant->max_order) {
                    return redirect()->back()->with('error', 'حداکثر تعداد قابل سفارش: ' . $product_variant->max_order . ' عدد. در حال حاضر ' . $existingCartItem->quantity . ' عدد در سبد شما وجود دارد.');
                }

            } else {

                if ($quantity > $product_variant->max_order) {
                    return redirect()->back()->with('error', 'تعداد اضافه شده بیش از سقف مجاز خدمت است. حداکثر: ' . $product_variant->max_order . ' عدد');
                }

            }

            $original_price = $product_variant->price;

        } else {
            if ($quantity > $product->base_stock) {
                return redirect()->back()->with('error', 'تعداد اضافه شده بیش از موجودی خدمت است. موجودی باقیمانده: ' . $product->base_stock . ' عدد');
            }
            $existingItem = false;
            foreach ($carts as $cart) {
                if ($cart->product_id == $product_id && is_null($cart->product_variant_id)) {
                    $existingItem = true;
                    $existingCartItem = $cart;
                    break;
                }
            }
            $removed_quantity = $quantity;
            if ($existingItem) {

                $quantity += $existingCartItem->quantity;

                if ($quantity > $product->base_max_order) {
                    return redirect()->back()->with('error', 'حداکثر تعداد قابل سفارش: ' . $product->base_max_order . ' عدد. در حال حاضر ' . $existingCartItem->quantity . ' عدد در سبد شما وجود دارد.');
                }

            } else {

                if ($quantity > $product->base_max_order) {
                    return redirect()->back()->with('error', 'تعداد اضافه شده بیش از سقف مجاز خدمت است. حداکثر: ' . $product->base_max_order . ' عدد');
                }

            }

            $original_price = $product->base_price;

        }

        if($discount == 1){
            $price = round(((100 - $product->discount_percent) / 100)*$original_price);
        }else{
            $price = $original_price;
        }

        try{
            $existingCartItem = $existingCartItem ?? null;


            DB::transaction(function() use ($product_id, $product, $quantity, $price, $original_price, $discount, $product_variant_id, $has_variant, $product_variant, $existingItem, $existingCartItem, $identity, $removed_quantity) {
                

                if($existingItem){
                    $existingCartItem->update([
                        'quantity' => $quantity
                    ]);
                }else{
                    if ($identity[0] == 'user') {
                        Cart::create([
                            'user_id' => $identity[1],
                            'product_id' => $product_id,
                            'product_variant_id' => $product_variant_id,
                            'quantity' => $quantity,
                            'price' => $price,
                            'original_price' => $original_price,
                        ]);
                    }else{
                        Cart::create([
                            'user_key' => $identity[1],
                            'product_id' => $product_id,
                            'product_variant_id' => $product_variant_id,
                            'quantity' => $quantity,
                            'price' => $price,
                            'original_price' => $original_price,
                        ]);
                    }
                    
                }
                
                // Decrement stock (with pessimistic locking for race condition prevention)
                if($has_variant){
                    // Re-fetch with lock to prevent race conditions
                    $lockedVariant = ProductVariant::lockForUpdate()->findOrFail($product_variant->id);
                    $lockedVariant->stock -= $removed_quantity;
                    $lockedVariant->save();
                }else{
                    // Re-fetch with lock to prevent race conditions
                    $lockedProduct = Product::lockForUpdate()->findOrFail($product->id);
                    $lockedProduct->base_stock -= $removed_quantity;
                    $lockedProduct->save();
                }
                
            });
            return redirect()->back()->with('success', 'کالا با موفقیت به سبد خرید اضافه شد.');

        }catch(\Exception $e){
            Log::error('Cart add failed: ' . $e->getMessage(), [
                'product_id' => $product_id,
                'quantity' => $quantity,
                'has_variant' => $has_variant,
                'product_variant_id' => $product_variant_id,
                'user' => Auth::guard('web')->id(),
                'user_key' => session()->getId(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'خطایی در افزودن خدمت به سبد خرید رخ داد. لطفا دوباره تلاش کنید.');

        }

    }
   
    public function cartUpdate(Request $request)
    {
        Log::info('Cart update request received', [
            'all_data' => $request->all(),
            'user_id' => Auth::id(),
            'session_id' => session()->getId()
        ]);

        foreach ($request->all() as $row => $q) {
            if (strpos($row, 'quantity') !== false && is_numeric($q)) {
                $id = str_replace('quantity-', '', $row);
                $quantity = (int) $q;
                if ($quantity > 0) {

                    try{

                        DB::transaction(function() use ($id, $quantity) {
                            $current_cart = Cart::find($id);

                            if (!$current_cart) {
                                Log::warning('Cart item not found', ['id' => $id]);
                                return;
                            }

                            $product = Product::find($current_cart->product_id);

                            if (!$product) {
                                Log::warning('Product not found in cart update', ['product_id' => $current_cart->product_id]);
                                return;
                            }

                            $old_quantity = $current_cart->quantity;
                            $quantity_diff = $quantity - $old_quantity;

                            Log::info('Cart update calculation', [
                                'id' => $id,
                                'product_id' => $current_cart->product_id,
                                'old_quantity' => $old_quantity,
                                'new_quantity' => $quantity,
                                'quantity_diff' => $quantity_diff,
                                'has_variant' => !empty($current_cart->product_variant_id)
                            ]);

                            if($current_cart->product_variant_id){

                                $product_variant = ProductVariant::lockForUpdate()
                                    ->where('product_id', $current_cart->product_id)
                                    ->find($current_cart->product_variant_id);

                                if($product_variant){

                                    $available_stock = $product_variant->stock + $old_quantity;

                                    if ($quantity > $available_stock){
                                        throw new \Exception('موجودی خدمت "'.$product->name.'" '.$available_stock.' عدد می‌باشد و تعداد وارد شده مجاز نیست.');
                                    }

                                    if($quantity > $product_variant->max_order){
                                        throw new \Exception('مقدار درخواستی بیش از سقف مجاز خدمت است.');
                                    }

                                    $product_variant->stock -= $quantity_diff;
                                    $product_variant->save();
                                    
                                }

                            }else{

                                $lockedProduct = Product::lockForUpdate()->findOrFail($product->id);
                                $available_stock = $lockedProduct->base_stock + $old_quantity;
                                Log::info('Base product stock check', [
                                    'product_id' => $lockedProduct->id,
                                    'current_db_stock' => $lockedProduct->base_stock,
                                    'old_cart_qty' => $old_quantity,
                                    'available_stock' => $available_stock,
                                    'requested_qty' => $quantity,
                                    'max_order' => $lockedProduct->base_max_order,
                                    'will_pass' => $quantity <= $available_stock && $quantity <= $lockedProduct->base_max_order
                                ]);

                                if ($quantity > $available_stock){
                                    throw new \Exception('موجودی خدمت "'.$product->name.'" '.$available_stock.' عدد می‌باشد و تعداد وارد شده مجاز نیست.');
                                }
                                if($quantity > $lockedProduct->base_max_order){
                                    throw new \Exception('مقدار درخواستی بیش از سقف مجاز خدمت است.');
                                }

                                $lockedProduct->base_stock -= $quantity_diff;
                                $lockedProduct->save();

                                Log::info('Stock adjusted', [
                                    'product_id' => $lockedProduct->id,
                                    'quantity_diff' => $quantity_diff,
                                    'new_db_stock' => $lockedProduct->base_stock
                                ]);
                            }

                            $current_cart->update([
                                'quantity' => $quantity
                            ]);

                            Log::info('Cart updated successfully', [
                                'id' => $id,
                                'new_qty' => $quantity
                            ]);

                        });

                    }catch(\Exception $e){
                        Log::error('Cart update failed: ' . $e->getMessage(), [
                            'id' => $id,
                            'quantity' => $quantity,
                            'user' => Auth::guard('web')->id(),
                            'trace' => $e->getTraceAsString()
                        ]);

                        return redirect()->back()->with('error', 'خطایی رخ داد.');
                    }

                }
            }
        }

        return redirect()->back()->with('success', 'سبد خرید بروزرسانی شد');
    }
    public function cart_delete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:carts,id',
        ]);
        $id = $request->id;
        $cartItem = Cart::find($id);
        
        if($cartItem){

            $product = $cartItem->product;
            
            if($product){
                // Restore stock when removing from cart
                if($cartItem->product_variant){
                    $product_variant = $cartItem->product_variant;
                    if($product_variant){
                        $product_variant->stock += $cartItem->quantity;
                        $product_variant->save();
                    }
                }else{
                    $product->base_stock += $cartItem->quantity;
                    $product->save();
                }
            }

            $cartItem->delete();
        }
        
        return redirect()->back()->with('success', 'خدمت از سبد خرید حذف شد');
    }


    public function address_show()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        $provinces = Province::all();
        $cities = City::all();
        $neighbourhoods = Neighbourhood::all();
        return view('order.address', compact('addresses', 'provinces', 'cities', 'neighbourhoods'));
    }

    public function send_show(Request $request)
    {
        if (Session::has('address_cart')) {
            Session::forget('address_cart');
        }
        Session::put('address_cart', $request->address);

        $sends = Send::all();
        return view('order.send', compact('sends'));
    }


    public function checkout_show(Request $request)
    {
        if (Session::has('send_cart')) {
            Session::forget('send_cart');
        }
        Session::put('send_cart', $request->sendMethod);

        $carts = Cart::where('user_id', Auth::id())->get();
        $send_price = Send::findOrFail($request->sendMethod)->price;
        return view('order.checkout', compact('carts', 'send_price'));
    }


    protected function getCartIdentifier(): array
    {
        if (Auth::check()) {
            return ['user', Auth::id()];
        }

        return ['guest', session()->getId()];
    }
}
