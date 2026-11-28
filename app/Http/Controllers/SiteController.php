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

        return back()->with('success', 'Thanks! Gripwise will follow up within one business day.');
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
            'ot-evaluation' => [
                'title' => 'OT Evaluation',
                'summary' => 'Task-centered evaluation with measurable goals for ADLs or work.',
                'body' => 'Gripwise maps the exact tasks you need back — opening jars, keyboarding, tool grip — before building the plan.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'hand-therapy' => [
                'title' => 'Hand Therapy',
                'summary' => 'Post-injury and post-op hand therapy with graded loading.',
                'body' => 'Sessions document ROM, edema, and grip metrics so progress is visible week to week.',
                'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80',
            ],
            'adl-training' => [
                'title' => 'ADL Training',
                'summary' => 'Practice for dressing, bathing, kitchen, and home management tasks.',
                'body' => 'We rehearse in clinic with tools that match your home setup, then send a realistic home program.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'workplace-adapt' => [
                'title' => 'Workplace Adaptation',
                'summary' => 'Desk, tool, and schedule adaptations for return-to-work goals.',
                'body' => 'Workplace visits produce written recommendations employers and case managers can act on.',
                'image' => 'https://images.unsplash.com/photo-1581595220892-b24562b8b30b?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-splinting' => [
                'title' => 'Custom Splinting',
                'summary' => 'Thermoplastic splints fitted and adjusted across healing stages.',
                'body' => 'Splint materials and remakes are logged so inventory and billing stay honest.',
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80',
            ],
            'caregiver-coach' => [
                'title' => 'Caregiver Coaching',
                'summary' => 'Coaching for partners and family supporting home programs.',
                'body' => 'Caregivers leave with short checklists — not a flood of conflicting tips.',
                'image' => 'https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
