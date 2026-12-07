<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('blogs')->orderBy('name')->get();
        $unassignedBlogsCount = Blog::whereNull('author_id')->count();

        return view('authors.index', compact('authors', 'unassignedBlogsCount'));
    }

    public function store(Request $request)
    {
        $data = $this->validateAuthor($request);
        $data['slug'] = $this->generateUniqueSlug(($data['slug'] ?? null) ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo_file')) {
            $data['photo'] = $request->file('photo_file')->store('authors', 'public');
        }
        unset($data['photo_file']);

        Author::create($data);

        return redirect()->route('authors.index')->with('success', 'Author created successfully.');
    }

    public function update(Request $request, Author $author)
    {
        $data = $this->validateAuthor($request, $author);
        $data['slug'] = $this->generateUniqueSlug(($data['slug'] ?? null) ?: $data['name'], $author->id);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo_file')) {
            if ($author->photo && Storage::disk('public')->exists($author->photo)) {
                Storage::disk('public')->delete($author->photo);
            }
            $data['photo'] = $request->file('photo_file')->store('authors', 'public');
        }
        unset($data['photo_file']);

        $author->update($data);

        return redirect()->route('authors.index')->with('success', 'Author updated successfully.');
    }

    public function destroy(Author $author)
    {
        if ($author->photo && Storage::disk('public')->exists($author->photo)) {
            Storage::disk('public')->delete($author->photo);
        }

        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Author deleted. Associated blog posts were preserved as unassigned.');
    }

    private function validateAuthor(Request $request, ?Author $author = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('authors', 'slug')->ignore($author?->id),
            ],
            'designation' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'string', 'max:500'],
            'photo_file' => ['nullable', 'image', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'max:500', 'regex:/^https:\/\/(www\.)?linkedin\.com\/.+/i'],
            'twitter_url' => ['nullable', 'url', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'author';
        $slug = $base;
        $counter = 2;

        while (
            Author::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
