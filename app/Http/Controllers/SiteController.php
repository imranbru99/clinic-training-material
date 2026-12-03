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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Clinic Training Material',
                'category' => 'Healthcare',
                'blurb' => 'Chart, Clinician, Fee, Location, Amount, Tax',
                'body' => 'Marrowandco records Clinic Training Material for Clinic Training Material in Madrid.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Clinic Training Material',
                'category' => 'Healthcare',
                'blurb' => 'Patient, Chart, Visits, Consent, Contact, Source',
                'body' => 'Marrowandco records Accounts · Clinic Training Material for Clinic Training Material in Madrid.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Marrowandco',
                'category' => 'Healthcare',
                'blurb' => 'Reference, Chase on, Receipt sent, Money note, Issued, Tax',
                'body' => 'Marrowandco records Money · Marrowandco for Clinic Training Material in Madrid.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Madrid',
                'category' => 'Healthcare',
                'blurb' => 'Skill, Review, Crew note, Language, Shift, Hours this week',
                'body' => 'Marrowandco records Crew · Madrid for Clinic Training Material in Madrid.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Clinic Training Material',
                'category' => 'Healthcare',
                'blurb' => 'Supplier SKU, Supplier contact, Ships from, Supply note, Tax number, Currency',
                'body' => 'Marrowandco records Suppliers · Clinic Training Material for Clinic Training Material in Madrid.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Marrowandco',
                'category' => 'Healthcare',
                'blurb' => 'Owner, Location, Follow up, File reference, Next step, Extra note',
                'body' => 'Marrowandco records Diary · Marrowandco for Clinic Training Material in Madrid.',
                'image' => '',
            ],
        ];
    }
}
