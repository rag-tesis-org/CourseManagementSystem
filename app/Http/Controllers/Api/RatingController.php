<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ratings = Rating::with(['user:id,name', 'course:id,title'])
            ->select('id', 'user_id', 'course_id', 'score')
            ->get();
        if (auth()->user()->role->value != 'admin') {

            $data = $ratings->map(function ($rating) {
                return [
                    'user_name' => $rating->user->name,
                    'course_title' => $rating->course->title,
                    'score' => $rating->score,
                ];
            });
            return response()->json($data);
        }else{
            return response()->json($ratings);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'score' => 'required',
        ]);
        if ($request->score < 1 || $request->score > 5) {
            return response()->json(['message' => 'score must be between 1 and 5'], 422);
        }
        $rate = Rating::create([...$request->all(),'user_id'=>auth()->id()]);
        return response()->json($rate);
    }

    /**
     * Display the specified resource.
     */
    public function show(Rating $rating)
    {
        return response()->json($rating);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rating $rating)
    {
        $request->validate([
            'course_id' => 'required',
            'score' => 'required',
        ]);
        $rating->update([...$request->all(),'user_id'=>auth()->id()]);
        return response()->json($rating,201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rating $rating)
    {
        $rating->delete();
        return response()->json(['message' => 'Deleted Successfully']);
    }
}
