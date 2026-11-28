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

        return back()->with('success', 'Thanks! Gilded Oak will follow up within one business day.');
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
            'curated-furniture' => [
                'title' => 'Curated Furniture',
                'summary' => 'Case goods, seating, and tables with condition photos on every SKU.',
                'body' => 'Gilded Oak logs maker marks and repair history so the floor ticket matches the inventory record.',
                'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e35a6?auto=format&fit=crop&w=1600&q=80',
            ],
            'estate-buyouts' => [
                'title' => 'Estate Buyouts',
                'summary' => 'Room-by-room walkthroughs with written lots before haul-away.',
                'body' => 'Estate packages include lot lists, hold windows, and payout notes stored on the client file.',
                'image' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80',
            ],
            'silver-china' => [
                'title' => 'Silver & China',
                'summary' => 'Flatware, hollowware, and service sets graded for polish and completeness.',
                'body' => 'Silver lots note monograms and missing pieces before they hit the case.',
                'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80',
            ],
            'restoration-referrals' => [
                'title' => 'Restoration Referrals',
                'summary' => 'Trusted finish and upholstery partners booked against your piece timeline.',
                'body' => 'Referrals leave work orders and target dates on the lot — not a verbal promise.',
                'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80',
            ],
            'local-delivery' => [
                'title' => 'Local Delivery',
                'summary' => 'White-glove moves for large pieces across Asheville and nearby towns.',
                'body' => 'Delivery jobs track crew, truck slot, and placement notes on the order.',
                'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-sourcing' => [
                'title' => 'Private Sourcing',
                'summary' => 'Wish-list hunting with written budgets and veto rules.',
                'body' => 'Sourcing retainers include photo approvals before purchase so surprises stay optional.',
                'image' => 'https://images.unsplash.com/photo-1567016436184-4679d4a589f2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
