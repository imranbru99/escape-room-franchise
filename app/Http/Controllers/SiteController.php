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

        return back()->with('success', 'Thanks! Cipherlane will follow up within one business day.');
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
            'public-room-booking' => [
                'title' => 'Public Room Booking',
                'summary' => 'Timed public slots with clue pacing.',
                'body' => 'Cipherlane tickets map to room capacity and reset windows.',
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-buyout' => [
                'title' => 'Private Buyout',
                'summary' => 'Exclusive room access for parties and crews.',
                'body' => 'Buyouts lock the room, host, and photo package on one job.',
                'image' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbb8d9b?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-team-build' => [
                'title' => 'Corporate Team Build',
                'summary' => 'Facilitated escapes with post-game debrief.',
                'body' => 'Corporate builds add facilitation time and invoice-ready notes.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
            'room-reset-ops' => [
                'title' => 'Room Reset Ops',
                'summary' => 'Checklist-driven resets between groups.',
                'body' => 'Reset ops keep prop placement and tech checks consistent.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'prop-inventory' => [
                'title' => 'Prop Inventory',
                'summary' => 'Tracked props, batteries, and spare locks.',
                'body' => 'Inventory SKUs prevent mid-shift missing puzzle pieces.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'franchise-discovery' => [
                'title' => 'Franchise Discovery',
                'summary' => 'Discovery calls for multi-location operators.',
                'body' => 'Franchise discovery covers territory, buildouts, and ops training.',
                'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}