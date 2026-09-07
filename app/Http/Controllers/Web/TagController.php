<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Tag;

class TagController extends Controller
{
    public function show(Tag $tag)
    {
        $products = Product::with(['images', 'category'])
            ->whereHas('tags', function ($query) use ($tag) {
                $query->where('tag_id', $tag->id);
            })
            ->where('status', 'published')
            ->paginate(20);

        return view('tags.show', compact('tag', 'products'));
    }
}