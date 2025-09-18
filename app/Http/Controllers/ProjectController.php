<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    // ✅ Display list of tags
    public function index()
    {
        $tags = Tag::latest()->get();
        return view('tags.index', compact('tags'));
    }

    // ✅ Show form to create a new tag
    public function create()
    {
        return view('tags.create');
    }

    // ✅ Store new tag in database
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:tags,name'
        ]);

        Tag::create($data);

        return redirect()->route('tags.index')->with('success', 'Tag created successfully!');
    }

    // ✅ Show a single tag (optional)
    public function show(Tag $tag)
    {
        return view('tags.show', compact('tag'));
    }

    // ✅ Show edit form
    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    // ✅ Update tag
    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'name' => 'required|unique:tags,name,' . $tag->id
        ]);

        $tag->update($data);

        return redirect()->route('tags.index')->with('success', 'Tag updated successfully!');
    }

    // ✅ Delete tag
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('tags.index')->with('success', 'Tag deleted successfully!');
    }
}
