<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\City;
use App\Models\Neighbourhood;
use App\Models\Province;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AccountController extends Controller
{
    public function user_profile()
    {
        return view('user.user-profile');
    }
    public function user_wishlist()
    {
        return view('user.user-wishlist');
    }

    public function user_comments()
    {
        return view('user.user-comments');
    }



    public function delete_wishlist($id)
    {
        $wishlist = Wishlist::findOrFail($id);
        $wishlist->delete();
        return redirect()->back()->with('success', 'محصول با موفقیت از لیست علاقه مندی های شما حذف شد.');
    }
    public function add_to_wishlist($id)
    {
        $user_id = Auth::user()->id;
        $check = Wishlist::where('user_id', $user_id)->where('product_id', $id)->get();
        if (count($check) > 0) {
            return redirect()->back()->with('success', 'محصول با موفقیت به لیست علاقه مندی شما افزوده شد.');
        } else {

            $wishlist = new Wishlist;
            $wishlist->user_id = $user_id;
            $wishlist->product_id = $id;
            $wishlist->save();
            return redirect()->back()->with('success', 'محصول با موفقیت به لیست علاقه مندی شما افزوده شد.');
        }
    }


   
    public function user_profile_update(Request $request)
    {
        $request->validate([
            'fname' => 'required|max:70',
            'lanme' => 'nullable|max:70',
            'email' => 'nullable|email|max:200',
            'iban'  => 'nullable|regex:/^[0-9]{24}$/',
        ]);
        $user_id = Auth::user()->id;
        $user = User::findOrFail($user_id);
        $user->fname = $request->fname;
        $user->lname = $request->lname;
        $user->email = $request->email;
        $user->iban = $request->iban;
        $user->save();
        return redirect()->back()->with('success', 'اطلاعات شما با موفقیت ویرایش شد.');
    }
}
