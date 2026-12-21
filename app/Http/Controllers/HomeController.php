<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\Unit;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::current();
        $units = Unit::where('is_active', true)->orderBy('sort_order')->get();
        $portfolios = Portfolio::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();
        $articles = Article::where('is_published', true)->orderByDesc('published_at')->take(3)->get();

        return view('home', compact('settings', 'units', 'portfolios', 'faqs', 'articles'));
    }

    public function unit(string $slug)
    {
        $settings = SiteSetting::current();
        $unit = Unit::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('unit', compact('settings', 'unit'));
    }

    public function articles()
    {
        $settings = SiteSetting::current();
        $articles = Article::where('is_published', true)->orderByDesc('published_at')->paginate(12);

        return view('articles', compact('settings', 'articles'));
    }

    public function article(string $slug)
    {
        $settings = SiteSetting::current();
        $article = Article::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('article', compact('settings', 'article'));
    }

    public function sitemap(): Response
    {
        $units = Unit::where('is_active', true)->get();
        $articles = Article::where('is_published', true)->get();

        return response()
            ->view('sitemap', compact('units', 'articles'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ]);

        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
