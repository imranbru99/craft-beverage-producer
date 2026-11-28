<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Amberline will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'rtd-can-run' => [
                'title' => 'RTD Can Run',
                'summary' => 'Scheduled small-batch can fills with lot codes and COA notes.',
                'body' => 'Amberline stages can-line windows so retailers get dated lots, not leftover mystery pallets.',
                'image' => 'https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label' => [
                'title' => 'Private Label',
                'summary' => 'Recipe lock, label art, and case packs for retailer brands.',
                'body' => 'Private-label jobs store art proofs and ingredient lots on one production file.',
                'image' => 'https://images.unsplash.com/photo-1551538827-9c037cb4f32a?auto=format&fit=crop&w=1600&q=80',
            ],
            'keg-program' => [
                'title' => 'Keg Program',
                'summary' => 'Clean kegs, fill schedules, and deposit tracking for on-premise accounts.',
                'body' => 'Keg programs log deposits, returns, and fill windows so bars always know what is in rotation.',
                'image' => 'https://images.unsplash.com/photo-1566633806327-68e152aaf26d?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-event' => [
                'title' => 'Tasting Event',
                'summary' => 'On-site sampling with staffed pours and order capture.',
                'body' => 'Tasting days reserve staff, samples, and follow-up wholesale quotes.',
                'image' => 'https://images.unsplash.com/photo-1618885472179-5e474019f2a9?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-fulfill' => [
                'title' => 'Wholesale Fulfill',
                'summary' => 'Pallet picks, cold-chain notes, and invoice-ready manifests.',
                'body' => 'Wholesale fulfillments batch SKUs with ship windows tracked in ERP.',
                'image' => 'https://images.unsplash.com/photo-1584225064785-c62a8b43d148?auto=format&fit=crop&w=1600&q=80',
            ],
            'co-pack-day' => [
                'title' => 'Co-Pack Day',
                'summary' => 'Shared can-line blocks for partner brands under Amberline SOPs.',
                'body' => 'Co-pack days document hygiene checklists and yield variance before invoices close.',
                'image' => 'https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
