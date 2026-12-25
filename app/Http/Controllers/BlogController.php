<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // Categories merged by the 2026_12_09 tidy_blog_categories migration
        // (keep the two lists the same). Google has crawled the old filter
        // URLs, so each one 301s to the category its posts moved to.
        $aliases = [
            'Webssite Deveelopment' => 'Website Development',
            'Amazon VA Services'    => 'Amazon Virtual Assistant',
            'PPC'                   => 'Amazon PPC',
            'Amazon, E-commerce'    => 'Amazon',
        ];
        if (isset($aliases[$request->category])) {
            return redirect()->route('blog.index', array_filter([
                'category' => $aliases[$request->category],
                'q' => $request->q,
            ]), 301);
        }

        // A category with a hub page is served there instead of as a filter
        // view: one indexable URL collects the signal, rather than a
        // noindex,follow ?category= listing that Google is told to ignore.
        // With a search term the filter view still wins -- that combination
        // is a subset of the hub, not the same page.
        if ($request->filled('category') && ! $request->filled('q')) {
            foreach ((array) config('content.blog_categories', []) as $slug => $meta) {
                if (($meta['name'] ?? null) === $request->category) {
                    return redirect()->route('blog.category', $slug, 301);
                }
            }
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

        // A page past the end (/blog?page=99) is a real 404, not an empty
        // listing that now names itself as canonical (a soft 404 to Google).
        if ($blogs->currentPage() > 1 && $blogs->isEmpty()) {
            abort(404);
        }
        $categories = Blog::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values();

        return view('blog.index', compact('blogs', 'categories'));
    }

    /*
     | Hub page for one blog category (/blog/category/{slug}).
     |
     | Only categories in config('content.blog_categories') have one; the rest
     | stay as ?category= filters. Keys there hold no dots, but the array is
     | read whole and indexed so a name with one could never silently miss.
     */
    public function category($slug)
    {
        $meta = (array) config('content.blog_categories', []);
        $meta = $meta[$slug] ?? null;

        if (! $meta) {
            abort(404);
        }

        $posts = Blog::listed()
            ->where('category', $meta['name'])
            ->latest()
            ->paginate(24);

        if ($posts->currentPage() > 1 && $posts->isEmpty()) {
            abort(404);
        }

        // An empty hub would be a soft 404: it names itself canonical and
        // offers nothing. If every post moved out of the category, it is gone.
        if ($posts->total() === 0) {
            abort(404);
        }

        return view('blog.category', compact('posts', 'meta', 'slug'));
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
