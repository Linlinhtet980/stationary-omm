<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::with('category')->withCount('items')->latest()->paginate(10);

        return view('admin.types.index', compact('types'));
    }

    public function create()
    {
        $categories = Category::active()->get();

        return view('admin.types.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Type::create($this->validated($request));

        return redirect()->route('admin.types.index')->with('success', 'Type created.');
    }

    public function edit(Type $type)
    {
        $categories = Category::active()->get();

        return view('admin.types.edit', compact('type', 'categories'));
    }

    public function update(Request $request, Type $type)
    {
        $type->update($this->validated($request));

        return redirect()->route('admin.types.index')->with('success', 'Type updated.');
    }

    public function destroy(Type $type)
    {
        if ($type->items()->exists()) {
            return back()->with('error', 'Remove or reassign this type\'s products before deleting it.');
        }

        $type->delete();

        return back()->with('success', 'Type removed.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
