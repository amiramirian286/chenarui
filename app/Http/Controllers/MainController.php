<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Contact;
use App\Models\ContactUs;
use App\Models\Faq;
use App\Models\Privacy;
use App\Models\Product;
use App\Models\ProductVarietyDetail;
use App\Models\Review;
use App\Models\CategoryBanner;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class MainController extends Controller
{


    public function index()
    {
        $banners = Banner::all();
        $home_categories = Category::where('show_home', 1)->withoutGlobalScope('ordered')->orderBy('sort2', 'asc')->get();
        
        $discounted_categories = Category::whereHas('products', function ($query) {
            $query->whereHas('product_variety_details', function ($q) {
                $q->whereColumn('final_price', '<', 'price')
                    ->where('stock', '>', 0);
            });
        })
        ->withoutGlobalScope('ordered')
        ->orderBy('sort2', 'asc')
        ->get();
        $discounted_products = Product::whereHas('product_variety_details', function ($query) {
            $query->whereColumn('final_price', '<', 'price')
                ->where('stock', '>', 0);
        })
        ->join('product_categories', 'products.id', '=', 'product_categories.product_id')
        ->join('categories', 'product_categories.category_id', '=', 'categories.id')
        ->orderBy('categories.sort2', 'asc')
        ->select('products.*') // مهم برای جلوگیری از تداخل ستون‌ها
        ->get();

        $popular_products = Product::whereHas('product_variety_details', function ($query) {
                $query->where('stock', '>', 0);
            })
            ->whereHas('reviews', function ($query) {
                $query->where('rate', '>', 0);
            })
            ->withAvg('reviews', 'rate')
            ->orderByDesc('reviews_avg_rate')
            ->get();
            
        $category_banners = CategoryBanner::all();
        
        // dd($discounted_products);

        $blogs = Blog::all();
        
        return view('main.index', compact('banners', 'home_categories', 'discounted_products', 'discounted_categories', 'blogs', 'popular_products', 'category_banners'));
    }


    public function term()
    {
        $terms = Term::all();
        return view('main.term', compact('terms'));
    }


    public function privacy()
    {
        $privacies = Privacy::all();
        return view('main.privacy', compact('privacies'));
    }


    public function certificate()
    {
        $certificate = Certificate::all();
        return view('main.certificate', compact('certificate'));
    }


    public function about()
    {
        $abouts = About::all();
        $blogs = Blog::orderBy('created_at', 'desc')->take(6)->get();
        return view('main.about', compact('abouts', 'blogs'));
    }


    public function blogs()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(15);
        $recent_blogs = Blog::orderBy('created_at', 'desc')->take(4)->get();
        return view('main.blogs', compact('blogs', 'recent_blogs'));
    }


    public function faqs()
    {
        $faqs = Faq::all();
        return view('main.faq', compact('faqs'));
    }


    public function contact()
    {
        $contacts = Contact::all();
        return view('main.contact', compact('contacts'));
    }


    public function submit_contact_us(Request $request)
    {

        $request->validate([
            'subject' => 'required|max:100',
            'name' => 'required|max:100',
            'phone' => 'required|digits:11',
            'email' => 'required|email|max:100',
            'message' => 'required|string|max:255',
        ]);

        $contact = new ContactUs;
        $contact->title = $request->subject;
        $contact->name = $request->name;
        $contact->phone = $request->phone;
        $contact->email = $request->email;
        $contact->message = $request->message;
        $contact->save();
        return redirect()->back()->with('success', 'پیام شما با موفقیت ثبت شد. از همراهی شما سپاسگزاریم.');
    }


    public function blog_detail($id)
    {
        $blog = Blog::findOrFail($id);
        $recent_blogs = Blog::orderBy('created_at', 'desc')->take(6)->get();
        return view('main.blog', compact('blog', 'recent_blogs'));
    }


    public function submit_review(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'name' => 'required',
            'cm' => 'required|max:200',
            'rating' => 'required',
        ]);
        if (Auth::check()) {
            $check_review = Review::where('product_id', $request->product_id)->where('user_id', Auth::user()->id)->get();
        } else {
            if (!Session::has('user_key')) {
                Session::put('user_key', str::uuid()->toString());
            }
            $user_key = Session::get('user_key');
            $check_review = Review::where('product_id', $request->product_id)->where('user_key', $user_key)->get();
        }
        if (count($check_review) > 0) {
            return redirect()->back()->with('error', 'شما قبلا برای این محصول نظر ثبت کرده اید.');
        } else {
            $review = new Review;
            $review->product_id = $request->product_id;
            if (Auth::check()) {
                $review->user_id = Auth::user()->id;
            } else {
                $review->user_key = $user_key;
            }
            $review->name = $request->name;
            $review->cm = $request->cm;
            $review->rate = $request->rating;
            $review->save();

            return redirect()->back()->with('success', 'بازخورد شما با موفقیت ثبت شد.');
        }
    }


}
