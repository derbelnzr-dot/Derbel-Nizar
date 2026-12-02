<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-categories');
        $tags = Tag::withCount('posts')->orderBy('name')->get();

        return view('admin.tags.index', compact('tags'));
    }

    public function create(): View
    {
        Gate::authorize('manage-categories');

        return view('admin.tags.create');
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        Gate::authorize('manage-categories');
        Tag::create($request->validated());

        return redirect()->route('admin.tags.index')->with('success', 'Tag créé.');
    }

    public function edit(Tag $tag): View
    {
        Gate::authorize('manage-categories');

        return view('admin.tags.edit', compact('tag'));
    }

    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        Gate::authorize('manage-categories');
        $tag->update($request->validated());

        return redirect()->route('admin.tags.index')->with('success', 'Tag mis à jour.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        Gate::authorize('manage-categories');
        $tag->delete();

        return redirect()->route('admin.tags.index')->with('success', 'Tag supprimé.');
    }
}
