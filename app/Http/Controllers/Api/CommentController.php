<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Comment::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'body' => 'required',
        ]);
        $comment = Comment::create([...$request->all(),'user_id'=>auth()->id()]);
        return response()->json($comment,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        return response()->json($comment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        if(auth()->user()->role->value == 'admin' || auth()->id() == $comment->getAttribute('user_id')){
            $request->validate([
                'course_id' => 'required',
                'body' => 'required',
            ]);
            $comment->update([$request->all(),'user_id'=>auth()->id()]);
            return response()->json($comment);
        }return response()->json(['message' => 'you are not allowed to change this comment'], 401);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        if(auth()->user()->role->value == 'admin' || auth()->id() == $comment->getAttribute('user_id')){
            $comment->delete();
            return response()->json('Deleted Successfully');
        }return response()->json(['message' => 'you are not allowed to delete this comment']);
    }
}
