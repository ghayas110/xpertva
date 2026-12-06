<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // Misspelled categories that Google has already crawled. The posts
        // themselves should be moved to the right category in the admin;
        // this sends the old filter URL to the right one meanwhile.
        $aliases = ['Webssite Deveelopment' => 'Website Development'];
        if (isset($aliases[$request->category])) {
            return redirect()->route('blog.index', array_filter([
                'category' => $aliases[$request->category],
                'q' => $request->q,
            ]), 301);
        }

        $query = Blog::query()->listed()->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('content', 'like', "%{$q}%")
                  ->orWhere('tags', 'like', "%{$q}%");
            });
        }

        // 9 per page left 6 posts with zero internal links pointing at them —
        // reachable only via the sitemap. A larger page keeps the whole
        // archive one click from the index.
        $blogs = $query->paginate(24)->withQueryString();
        $categories = Blog::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values();

        return view('blog.index', compact('blogs', 'categories'));
    }

    public function show($slug)
    {
        // Posts merged into another one answer with a permanent redirect so
        // their links and any ranking pass to the surviving post.
        if ($target = config('content.blog_redirects', [])[$slug] ?? null) {
            return redirect()->route('blog.show', $target, 301);
        }

        $blog = Blog::where('slug', $slug)->firstOrFail();

        $related = Blog::listed()->where('id', '!=', $blog->id)
            ->where(function ($q) use ($blog) {
                $q->where('category', $blog->category);
                if ($blog->tags) {
                    foreach (array_filter(array_map('trim', explode(',', $blog->tags))) as $tag) {
                        $q->orWhere('tags', 'like', "%{$tag}%");
                    }
                }
            })
            ->latest()
            ->take(3)
            ->get();

        // Reading time — average 220 words/minute
        $wordCount = str_word_count(strip_tags($blog->content));
        $readingMinutes = max(1, (int) ceil($wordCount / 220));

        return view('blog.show', compact('blog', 'related', 'readingMinutes', 'wordCount'));
    }
}
