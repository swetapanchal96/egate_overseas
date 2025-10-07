<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\SpecialtyMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\CountryMaster;
use App\Models\CountryServices;
use App\Models\VisaMaster;
use App\Models\VisaServices;
use App\Models\MetaData;


 use Illuminate\Support\Facades\Mail;
use App\Mail\ContactInquiryMail;


class FrontController extends Controller
{
    public function index()
    {
        $meta = MetaData::where('id', 1)->first();
        // Get 3 latest blogs except the current one
        $latestBlogs = Blog::orderBy('created_at', 'desc')
                    ->take(3)
                    ->get();
                    
        $testimonials = \App\Models\Testimonial::with('country')
                    ->where('iStatus', 1)
                    ->where('isDelete', 0)
                    ->latest()
                    ->get();
        
        return view('frontview.index', compact( 'latestBlogs','testimonials','meta'));
    }

    public function about()
    {
        $meta = MetaData::where('id', 2)->first();
        
        return view('frontview.about', compact('meta'));
    }

    public function visaDetail($slug)
    {

        $visa = VisaMaster::where('strSlug', $slug)
                ->where('iStatus', 1)
                ->where('isDelete', 0)
                ->firstOrFail();

        $visaServices = VisaServices::where('iVisaId', $visa->iVisaId)
                        ->where('iStatus', 1)
                        ->where('isDelete', 0)
                        ->orderBy('iVisaServiceId', 'asc')
                        ->get();

            // Fetch active countries
        $countries = CountryMaster::where('iStatus', 1)
                    ->where('isDelete', 0)
                    ->orderBy('iCountryId', 'asc')
                    ->get(['iCountryId', 'strCountryName', 'strPhoto','strSlug']);


        return view('frontview.visa-detail', compact('visa', 'visaServices', 'countries'));
    }

    public function getCountryDetail($slug)
    {
        $country = CountryMaster::where('strSlug', $slug)
            ->where('iStatus', 1)
            ->where('isDelete', 0)
            ->firstOrFail();

        $services = CountryServices::where('iCountryId', $country->iCountryId)
            ->where('iStatus', 1)
            ->where('isDelete', 0)
            ->get();
            
        $queAns = \App\Models\CountryQueAns::where('country_id', $country->iCountryId)
                ->where('iStatus', 1)
                ->where('isDelete', 0)
                ->get();

        // return only partial view (no layout)
        return response()->view('frontview.partials.country-detail', compact('country', 'services', 'queAns'));
    }


    public function countryDetails($slug)
    {
        $country = CountryMaster::where('strSlug', $slug)
                    ->where('isDelete', 0)
                    ->where('iStatus', 1)
                    ->firstOrFail();

        // fetch related services
        $services = CountryServices::where('iCountryId', $country->iCountryId)
                    ->where('isDelete', 0)
                    ->where('iStatus', 1)
                    ->get();
                    
                    // fetch related Q&A
        $queAns = \App\Models\CountryQueAns::where('country_id', $country->iCountryId)
                    ->where('isDelete', 0)
                    ->where('iStatus', 1)
                    ->get();
                    
                    // 1. Try to get MetaData by slug
        $meta = MetaData::whereRaw('LOWER(pagename) = ?', [strtolower($slug)])->first();
        
        // 2. If no MetaData found, fallback to country’s own meta fields
        if (!$meta) {
            $meta = (object) [
                'strMetaTitle'       => $country->strMetaTitle ?? $country->strCountryName,
                'strMetaKeyword'     => $country->strMetaKeyword ?? '',
                'strMetaDescription' => $country->strMetaDescription ?? '',
                'strHead'            => $country->strHead ?? '',
                'strFooter'          => $country->strFooter ?? '',
            ];
        }

        return view('frontview.country-detail', compact('country', 'services', 'queAns', 'meta'));
    }

    public function blog()
    {
        $meta = MetaData::where('id', 48)->first();
        
         $blogs = Blog::where('isDelete', 0)
                ->orderBy('iBlogId', 'desc')
                ->paginate(6); 

        return view('frontview.blog', compact('blogs','meta'));
    }

    public function blogDetails($slug)
    {
        

        $blog = Blog::where('strSlug', $slug)->firstOrFail();
         // 1. Try to get MetaData by slug
        $meta = MetaData::whereRaw('LOWER(pagename) = ?', [strtolower($slug)])->first();
    
        // 2. If no MetaData found, fallback to blog’s own meta fields
        if (!$meta) {
            $meta = (object) [
                'strMetaTitle'       => $blog->strMetaTitle ?? $blog->strBlogTitle,
                'strMetaKeyword'     => $blog->strMetaKeyword ?? '',
                'strMetaDescription' => $blog->strMetaDescription ?? '',
                'strHead'            => '',
                'strFooter'          => '',
            ];
        }


        // Get 3 latest blogs except the current one
        $latestBlogs = Blog::where('iBlogId', '!=', $blog->iBlogId)
                        ->orderBy('created_at', 'desc')
                        ->take(3)
                        ->get();
                        

        return view('frontview.blog-detail', compact('blog', 'latestBlogs','meta'));
    }

     public function ContactUs()
    {
        $meta = MetaData::where('id', 49)->first();
        
        return view('frontview.contact-us', compact('meta'));
    }
   

    public function contactsubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'mobile'  => 'required|digits:10',
            'message' => 'required|string',
            'captcha' => 'required|captcha',
        ], [
            'captcha.captcha' => 'Invalid captcha code.',
        ]);

        $data = [
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->mobile,
            'message'    => $request->message,
            'course'     => $request->course ?? null, 
            'iStatus'    => 1,
            'isDelete'   => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::table('inquiry')->insert($data);

        // Send mail
        $recipient = DB::table('sendemaildetails')
                    ->where('id', 4)
                   ->value('ToMail');
    // if you have multiple rows, you might filter with where condition, e.g. ->where('type','contact')->value('email');

    if ($recipient) {
        Mail::to($recipient)->send(new ContactInquiryMail($data));
    }

        return redirect()->route('FrontThankyou')->with('success', 'Your inquiry has been submitted.');
    }


    // public function contactsubmit(Request $request)
    // {
    //     // Validate inputs
    //     $request->validate(
    //         [
    //             'name'    => 'required|string|max:255',
    //             'email'   => 'required|email|max:255',
    //             'mobile'  => 'required|digits:10',
    //             'message' => 'required|string',
    //             'captcha' => 'required|captcha',
    //         ],
    //         [
    //             'captcha.captcha' => 'Invalid captcha code.',
    //         ]
    //     );

    //     // Prepare data for insertion
    //     $data = [
    //         'name'       => $request->name,
    //         'email'      => $request->email,
    //         'phone'      => $request->mobile,
    //         'message'    => $request->message,
    //         'iStatus'    => 1,
    //         'isDelete'   => 0,
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ];

    //     // Insert into inquiry table
    //     DB::table('inquiry')->insert($data);

    //     // Fetch email template and details
    //     $SendEmailDetails = DB::table('sendemaildetails')->where('id', 11)->first();

    //     if ($SendEmailDetails) {
    //         $root = $_SERVER['DOCUMENT_ROOT'];
    //         $filePath = $root . '/mailers/contacteinquirymail.html';

    //         if (file_exists($filePath)) {
    //             $file = file_get_contents($filePath);

    //             // Replace placeholders
    //             $file = str_replace('#name', e($data['name']), $file);
    //             $file = str_replace('#mobile', e($data['phone']), $file);
    //             $file = str_replace('#email', e($data['email']), $file);
    //             $file = str_replace('#message', nl2br(e($data['message'])), $file);
    //             $file = str_replace('#date', now()->format('d-m-Y h:i A'), $file);

    //             // Email setup
    //             $toMail = "kushshelat1209@gmail.com";
    //             $subject = $SendEmailDetails->strSubject;
    //             $message = $file;
    //             $header = "From:" . $SendEmailDetails->strFromMail . "\r\n";
    //             $header .= "MIME-Version: 1.0\r\n";
    //             $header .= "Content-type: text/html\r\n";

    //             // Send email (uncomment in production)
    //             mail($toMail, $subject, $message, $header);
    //         }
    //     }

    //     return redirect()->route('FrontThankyou');
    // }

    
    public function duolingo()
    {
        $meta = MetaData::where('id', 4)->first();
           
        return view('frontview.duolingo', compact('meta'));
    }

     public function spokenenlish()
    {
        $meta = MetaData::where('id', 6)->first();
        
        return view('frontview.spoken-english', compact('meta'));
    }

    public function pte()
    {
        $meta = MetaData::where('id', 5)->first();
        
        return view('frontview.pte', compact('meta'));
    }

    public function ilts()
    {
        $meta = MetaData::where('id', 3)->first();
        
        return view('frontview.ilts', compact('meta'));
    }


    public function thankyou()
    {
        return view('frontview.thankyou');
    }
    public function reloadCaptcha()
    {
            return response()->json(['captcha' => captcha_img()]);
    }

}
