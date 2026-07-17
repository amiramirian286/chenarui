<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\ApplicationService;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Contact;
use App\Models\ContactUs;
use App\Models\CustomerLogo;
use App\Models\Faq;
use App\Models\GarphicService;
use App\Models\MarketingService;
use App\Models\OurService;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\PriceList;
use App\Models\Privacy;
use App\Models\Product;
use App\Models\ProductVarietyDetail;
use App\Models\Review;
use App\Models\CategoryBanner;
use App\Models\SeoService;
use App\Models\Tag;
use App\Models\Term;
use App\Models\VideoSlider;
use App\Models\WebsiteService;
use App\Models\WesiteTemplate;
use App\Models\WesiteTemplateFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Uri\UriTemplate\Template;


class MainController extends Controller
{


    public function index()
    {
        $customer_logos = CustomerLogo::orderByDesc('id')->get();
        $portfolios = Portfolio::orderByDesc('id')->take(5)->get();
        $blogs = Blog::orderByDesc('id')->take(3)->get();
        return view('main.index', compact('customer_logos', 'portfolios', 'blogs'));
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
        $customer_logos = CustomerLogo::orderBy('created_at', 'desc')->take(18)->get();
        return view('main.about', compact('abouts', 'customer_logos'));
    }


    public function services()
    {
        $services = OurService::orderBy('created_at', 'desc')->paginate(15);
        return view('main.services', compact('services'));
    }
    public function blogs()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(15);
        $recent_blogs = Blog::orderBy('created_at', 'desc')->take(4)->get();
        $tags = Tag::orderBy('created_at', 'desc')->orderByDesc('id')->take(8)->get();
        return view('main.blogs', compact('blogs', 'recent_blogs', 'tags'));
    }
    public function portfolios()
    {
        $portfolios = Portfolio::orderBy('created_at', 'desc')->get();
        $portfolio_categories = PortfolioCategory::orderBy('created_at', 'desc')->get();
        return view('main.portfolios', compact('portfolios', 'portfolio_categories'));
    }
    public function portfolio_detail($id)
    {
        $portfolio = Portfolio::findOrFail($id);  
        return view('main.portfolio', compact('portfolio'));
    }


    public function faqs()
    {
        $faqs = Faq::all();
        return view('main.faq', compact('faqs'));
    }
    public function web_development()
    {
        $site_service = WebsiteService::with(['counters','features'])->first();
        $wordpress_prices = PriceList::where('type', 'wordpress')->orderBy("id", 'asc')->get();
        $web_prices = PriceList::where('type', 'web')->orderBy("id", 'asc')->get();
        return view('main.web_development', compact('site_service', 'wordpress_prices', 'web_prices'));
    }
    public function app_development()
    {
        $app_service = ApplicationService::with(['mockups','features'])->first();
        $application_prices = PriceList::where('type', 'application')->orderBy("id", 'asc')->get();
        return view('main.app_development', compact('app_service', 'application_prices'));
    }
    public function seo()
    {
        $seo_service = SeoService::with(['features'])->first();
        $seo_prices = PriceList::where('type', 'seo')->orderBy("id", 'asc')->get();
        return view('main.seo', compact('seo_service', 'seo_prices'));
    }
    public function graphic()
    {
        $graphic_service = GarphicService::with(['features'])->first();
        return view('main.graphic', compact('graphic_service'));
    }
    public function marketing()
    {
        $marketing_service = MarketingService::with(['features'])->first();
        return view('main.digital_marketing', compact('marketing_service'));
    }
    public function template($type)
    {
        $templates = WesiteTemplate::where('type', $type)->orderByDesc('id')->get();
        $features = WesiteTemplateFeature::where('type', $type)->orderByDesc('id')->get();
        return view('main.template', compact('templates', 'type', 'features'));
    }


    public function contact()
    {
        $contacts = Contact::all();
        $offices = Contact::where('type', 'office')->get();
        $phones = Contact::where('type', 'phone')->get();
        $emails = Contact::where('type', 'email')->get();
        return view('main.contact', compact('contacts', 'offices', 'phones', 'emails'));
    }

public function submit_contact_us(Request $request)
{
    // جلوگیری از ربات‌ها (Honeypot)
    if ($request->filled('robot_field')) {
        abort(403, 'Access denied');
    }

    // جلوگیری از اسپم و حملات Flood
    // if (rate_limiter()->tooManyAttempts('contact:' . $request->ip(), 5)) {
    //     return back()->with('error', 'تعداد ارسال‌های شما زیاد بوده است. لطفاً چند دقیقه دیگر تلاش کنید.');
    // }
    // rate_limiter()->hit('contact:' . $request->ip(), 60);

    // ولیدیشن امن
    $validated = $request->validate([
        'subject' => 'required|string|max:100',
        'name' => 'required|string|max:100',
        'phone' => 'required|digits:11',
        'email' => 'required|email|max:100',
        'message' => 'required|string|max:500',
    ]);

    // جلوگیری از XSS ذخیره‌شده (پاکسازی ورودی‌ها)
    $clean_message = strip_tags($validated['message']);
    $clean_message = htmlspecialchars($clean_message, ENT_QUOTES, 'UTF-8');

    $clean_subject = strip_tags($validated['subject']);
    $clean_name = strip_tags($validated['name']);

    // جلوگیری از ارسال لینک‌های مخرب
    if (preg_match('/https?:\/\//i', $clean_message)) {
        return back()->with('error', 'ارسال لینک در پیام مجاز نیست.');
    }

    // ذخیره امن
    ContactUs::create([
        'title' => $clean_subject,
        'name' => $clean_name,
        'phone' => $validated['phone'],
        'email' => $validated[                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              'email'],
        'message' => $clean_message,
    ]);

    return redirect()->back()->with('success', 'پیام شما با موفقیت ثبت شد. از همراهی شما سپاسگزاریم.');
}


public function blog_detail($id)
{
    $blog = Blog::findOrFail($id);

    // اگر اسلاگ دارد ولی کاربر لینک بدون اسلاگ زده → ریدایرکت 301
    if ($blog->slug) {
        return redirect()->route('blog-detail.slug', [
            'id' => $blog->id,
            'slug' => $blog->slug
        ], 301);
    }

    $recent_blogs = Blog::orderBy('created_at', 'desc')->with('tags')->take(6)->get();
    $blogs_asc = Blog::orderBy('created_at', 'asc')->with('category')->take(10)->get();

    return view('main.blog', compact('blog', 'recent_blogs', 'blogs_asc'));
}
public function blog_detail_with_slug($id, $slug)
{
    $blog = Blog::findOrFail($id);

    // اگر مقاله اسلاگ ندارد → 404
    if (!$blog->slug) {
        abort(404);
    }

    // اگر اسلاگ اشتباه است → ریدایرکت 301 به اسلاگ درست
    if ($slug !== $blog->slug) {
        return redirect()->route('blog-detail.slug', [
            'id' => $blog->id,
            'slug' => $blog->slug
        ], 301);
    }

    $recent_blogs = Blog::orderBy('created_at', 'desc')->with('tags')->take(6)->get();
    $blogs_asc = Blog::orderBy('created_at', 'asc')->with('category')->take(10)->get();

    return view('main.blog', compact('blog', 'recent_blogs', 'blogs_asc'));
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
            return redirect()->back()->with('error', 'شما قبلا برای این خدمت نظر ثبت کرده اید.');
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
