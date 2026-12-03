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
                'title' => 'Salon Marketing',
                'category' => 'Salon and wellness',
                'blurb' => 'Service, Stylist, Retail added, Priority, Channel, Condition',
                'body' => 'Boldloft records Salon Marketing for Salon Marketing in Riyadh.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Salon Marketing',
                'category' => 'Salon and wellness',
                'blurb' => 'Account, Contact, Opened, Quantity, Amount, Window end',
                'body' => 'Boldloft records Accounts · Salon Marketing for Salon Marketing in Riyadh.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Boldloft',
                'category' => 'Salon and wellness',
                'blurb' => 'Payer, Net, Paid, Receipt sent, Currency, Money note',
                'body' => 'Boldloft records Money · Boldloft for Salon Marketing in Riyadh.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Riyadh',
                'category' => 'Salon and wellness',
                'blurb' => 'Role title, Phone, Overtime ok, Badge, Emergency contact, Language',
                'body' => 'Boldloft records Crew · Riyadh for Salon Marketing in Riyadh.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Salon Marketing',
                'category' => 'Salon and wellness',
                'blurb' => 'Item, Lead days, Preferred, Contract until, Supply note, Currency',
                'body' => 'Boldloft records Suppliers · Salon Marketing for Salon Marketing in Riyadh.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Boldloft',
                'category' => 'Salon and wellness',
                'blurb' => 'Next step, Happened, Closed, What happened, Minutes, Visible to the team',
                'body' => 'Boldloft records Diary · Boldloft for Salon Marketing in Riyadh.',
                'image' => '',
            ],
        ];
    }
}
