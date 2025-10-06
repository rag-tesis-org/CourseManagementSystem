<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Couchbase\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ('admin' == $request->user()->role->value){
            return response()->json(Course::all());

        }elseif($request->user()->role->value == 'teacher'){
            $courses = Course::where('teacher_id',"=",$request->user()->id)->get();
            return response()->json($courses);
        }else{
            return response()->json(['error' => "You're not authorized to access this page"], 403);
        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        if ('student' != $request->user()->role->value) {
            $course = $request->validate([
                'title' => 'required',
                'description' => 'required',
                'category_id' => 'required',
            ]);
            $course = Course::create([...$course,'teacher_id' => auth()->id()]);
            return response()->json($course,201);
        } return ('you cant create course');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        if (auth()->user()->role->value == 'student') {
            return response()->json([
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'price' => $course->price,
            ]);
        }elseif (auth()->id() == $course->teacher_id || auth()->user()->role->value == 'admin'){
            return response()->json($course);
        }
        return response()->json(['error' => "You're not authorized to access this page"], 403);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        if($request->user()->role->value == 'teacher' && auth()->id() == $course->teacher_id){
            $request->validate([
                'title' => 'nullable|string',
                'description' => 'nullable',
                'category_id' => 'nullable|string',
            ]);
            $course->update([...$request->all(), 'teacher_id' => auth()->id()]);
            return response()->json($course);
        }elseif ($request->user()->role->value == 'admin'){
            $request->validate([
                'title' => 'nullable|string',
                'description' => 'nullable',
                'category_id' => 'nullable|string',
                'teacher_id' => 'nullable|string',
                'price' => 'nullable|numeric',
                'is_published' => 'nullable|boolean',
            ]);
            $course->update($request->all());
            return response()->json($course);
        }
        return response()->json(['error' => "You're not authorized to access this page"], 403);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course, Request $request)
    {
        if($request->user()->role->value == 'teacher' && $request->user()->id == $course->teacher_id){
            $course->delete();
            return response()->json(['Message' => "Your course deleted successfully"], 403);
        }elseif ($request->user()->role->value == 'admin'){
            $course->delete();
            return response()->json(['Message' => "Your course deleted successfully"], 403);
        }
        return ('you cant delete this course');
    }
}
