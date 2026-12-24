<?php
namespace App\Http\Controllers;

use App\Models\{Alumni, Announcement, Facility, Job, Post, Setting, StudyProgram};
use Illuminate\Http\Request;

class PublicController extends Controller
{
    private array $pages = [
        'berita' => [Post::class, 'Berita', 'title'],
        'pengumuman' => [Announcement::class, 'Pengumuman', 'title'],
        'lowongan' => [Job::class, 'Lowongan kerja', 'title'],
        'alumni' => [Alumni::class, 'Direktori alumni', 'name'],
    ];

    public function home()
    {
        return view('home', [
            'profile' => Setting::pluck('body', 'name'),
            'jobs' => Job::whereDate('deadline', '>=', today())->latest('id')->take(3)->get(),
            'posts' => Post::latest('id')->take(3)->get(),
            'announcements' => Announcement::latest('id')->take(3)->get(),
            'programs' => StudyProgram::all(),
            'facilities' => Facility::all(),
        ]);
    }

    public function list(Request $request, string $page)
    {
        [$model, $title, $column] = $this->pages[$page];
        $q = $request->string('q')->toString();
        $items = $model::when($q, fn ($query) => $query->whereLike($column, "%$q%"))
            ->latest('id')->paginate(9)->withQueryString();
        return view('list', compact('items', 'title', 'page', 'q'));
    }

    public function show(string $page, string $slug)
    {
        $item = $this->pages[$page][0]::where('slug', $slug)->firstOrFail();
        return view('show', compact('item'));
    }
}
