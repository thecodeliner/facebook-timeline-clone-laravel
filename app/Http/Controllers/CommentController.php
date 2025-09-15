<?php

namespace App\Http\Controllers;

use App\Models\Comment;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $postId){
        $validate = $request->validate([

            'content'=> 'required',

        ]);

        Comment::create([
            'user_id' => Auth()->id(),
            'post_id' => $postId,
            'content' => $validate['content']

        ]);
        return back()->with('success', 'Comment added successfully!');

        //dd($postId, $request->all());
    }
}
