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

        return back()->with('success', 'Thanks! Ashgrove will follow up within one business day.');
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
            'vinyasa-drop-in' => [
                'title' => 'Vinyasa Drop-In & Packs',
                'summary' => 'Flow classes with capacity caps and teacher notes on every session.',
                'body' => 'Ashgrove logs attendance and next-class focus so packs do not evaporate without a plan.',
                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80',
            ],
            'restorative-evenings' => [
                'title' => 'Restorative Evenings',
                'summary' => 'Slow, prop-supported classes for nervous-system reset after long Austin days.',
                'body' => 'Restorative series include prop inventories and dim-light room notes for consistent setup.',
                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80',
            ],
            'prenatal-series' => [
                'title' => 'Prenatal Series',
                'summary' => 'Trimester-aware sequencing with clearance notes on the client file.',
                'body' => 'Prenatal packages require intake forms before the first mat — no improvisation mid-class.',
                'image' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-sessions' => [
                'title' => 'Private Sessions',
                'summary' => '1:1 or duet practices tailored to injury history and goals.',
                'body' => 'Privates book against teacher coverage with written homework stored on the client record.',
                'image' => 'https://images.unsplash.com/photo-1575052814086-f385e572e7e0?auto=format&fit=crop&w=1600&q=80',
            ],
            'weekend-workshops' => [
                'title' => 'Weekend Workshops',
                'summary' => 'Theme intensives — hips, breath, or inversion prep — with capped enrollment.',
                'body' => 'Workshops sell as products with waitlists and refund windows tracked in ERP.',
                'image' => 'https://images.unsplash.com/photo-1588286840104-8957b019727f?auto=format&fit=crop&w=1600&q=80',
            ],
            'studio-membership' => [
                'title' => 'Studio Membership',
                'summary' => 'Unlimited or capped monthly plans with freeze rules in writing.',
                'body' => 'Memberships renew with reminders before the last week so front desk is not guessing.',
                'image' => 'https://images.unsplash.com/photo-1552196563-55cd4e45efb3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
