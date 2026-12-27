<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;
use App\Services\PublicPlanCatalog;
use App\Models\WebsiteQuery;

class HomeController extends Controller
{
    public function index(PublicPlanCatalog $catalog)
    {
        $faqs = Faq::where('visibility', 'website')->where('status', 1)->orderBy('order')->get();
        return view('website.home', compact('faqs') + $catalog->data());
    }

    public function solution(string $slug, PublicPlanCatalog $catalog)
    {
        $solution = config('solutions')[$slug] ?? null;
        abort_unless($solution, 404);

        $upcoming = $solution['upcoming'] ?? false;
        return view('website.solution', [
            'slug' => $slug,
            'solution' => $solution,
            'upcoming' => $upcoming,
        ] + ($upcoming ? [] : $catalog->data($solution)));
    }

    public function landingV1()
    {
        $faqs = Faq::where('visibility', 'website')->where('status', 1)->orderBy('order')->get();
        return view('website.landing-v1', compact('faqs'));
    }

    public function landingV2()
    {
        $faqs = Faq::where('visibility', 'website')->where('status', 1)->orderBy('order')->get();
        return view('website.landing-v2', compact('faqs'));
    }

    public function landingV3()
    {
        $faqs = Faq::where('visibility', 'website')->where('status', 1)->orderBy('order')->get();
        return view('website.landing-v3', compact('faqs'));
    }

    public function about()
    {
        return view('website.about');
    }

    public function contact()
    {
        return view('website.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'first-name' => 'required|string|max:100',
            'last-name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        WebsiteQuery::create([
            'name' => $request->input('first-name') . ' ' . $request->input('last-name'),
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you for your message! Our team will get back to you shortly.');
    }

    public function docs()
    {
        return view('website.docs');
    }

    public function status()
    {
        try {
            $connected = (bool) \Illuminate\Support\Facades\DB::selectOne('SELECT 1 AS connected');
        } catch (\Throwable $error) {
            report($error);
            $connected = false;
        }

        return view('website.status', compact('connected'));
    }

    public function privacy()
    {
        return view('website.privacy');
    }

    public function terms()
    {
        return view('website.terms');
    }

    public function faq()
    {
        $faqs = Faq::where('visibility', 'website')->where('status', 1)->orderBy('order')->get();
        return view('website.faq', compact('faqs'));
    }
}
