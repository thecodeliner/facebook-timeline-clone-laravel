<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store(Request $request){

        $validated = $request->validate([

            'content'  => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'user_id' => auth()->id(), // logged in user id

            'content'    => $validated['content'],
            'image'   => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Post created successfully!');
    }

    }

