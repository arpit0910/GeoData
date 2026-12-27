<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;
use App\Services\PublicExplorer;
use App\Services\PublicPlanCatalog;
use App\Models\WebsiteQuery;

class HomeController extends Controller
{
    public function index(PublicPlanCatalog $catalog)
    {
        $faqs = Faq::where('visibility', 'website')->where('status', 1)->orderBy('order')->get();
        return view('website.home', compact('faqs') + app(PublicExplorer::class)->data() + $this->preview() + $catalog->data());
    }

    public function catalogue(PublicPlanCatalog $catalog)
    {
        return view('website.catalogue', app(PublicExplorer::class)->data() + $catalog->data());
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
        ] + ($slug === 'stocks-mutual-funds' ? $this->preview() : []) + ($upcoming ? [] : app(PublicExplorer::class)->data($slug === 'stocks-mutual-funds') + $catalog->data($solution)));
    }

    private function preview(): array
    {
        try {
            $benchmarks = app(\App\Services\PublicMarketPreview::class)->benchmarks();
        } catch (\Throwable $error) {
            report($error);
            $benchmarks = collect();
        }
        return compact('benchmarks');
    }

    public function landing(PublicPlanCatalog $catalog)
    {
        return $this->index($catalog);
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
            'message' => 'required|string|max:10000',
            'company' => 'nullable|string|max:100',
            'monthly_calls' => 'nullable|integer|min:0|max:999999999999',
            'company_fax' => 'prohibited',
            'products' => 'nullable|array|max:4',
            'products.*' => ['string', 'distinct', \Illuminate\Validation\Rule::in(array_keys(config('solutions')))],
            'use_case' => 'nullable|string|max:240',
            'topic' => 'nullable|in:General enquiry,Technical support,Enterprise sales,Product interest',
        ]);

        $details = array_filter([
            $request->topic !== 'General enquiry' ? $request->topic : null,
            $request->filled('company') ? 'Company: '.$request->company : null,
            $request->filled('products') ? 'Products: '.collect($request->products)->map(fn ($slug) => config('solutions.'.$slug.'.name'))->implode(', ') : null,
            $request->filled('use_case') ? 'Use case: '.$request->use_case : null,
            $request->filled('monthly_calls') ? 'Monthly API calls: '.$request->monthly_calls : null,
        ]);

        WebsiteQuery::create([
            'name' => $request->input('first-name') . ' ' . $request->input('last-name'),
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => ($details ? implode("\n", $details)."\n\n" : '').$request->message,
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
