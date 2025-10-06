<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if($user->role->value == 'teacher')
        {
            $courseIds = $user->courses()->pluck('id');
            $lessons = Lesson::whereIn('course_id',$courseIds)->pluck('course_id','title');
            return response()->json($lessons);
        }
        elseif($user->role->value == 'student')
        {
            $courseIds = $user->enrollments()->pluck('course_id');
            $lessons = Lesson::whereIn('course_id',$courseIds)->pluck('course_id','title');
            return response()->json($lessons);
        }else{
            return response()->json(Lesson::all());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user()->role->value;
        if($user != 'student'){
            $request->validate([
                'title' => 'required|string',
                'content' => 'required|string',
                'course_id' => 'required|string',
            ]);
            $lesson = Lesson::create($request->all());
            return response()->json($lesson,201);
        }return ("you are not authorized to access this page");
    }

    /**
     * Display the specified resource.
     */
    public function show(Lesson $lesson)
    {
        if(Auth::user()->role->value != 'admin'){
            return response()->json([
                'id'=> $lesson->id,
                'course_id'=> $lesson->course_id,
                'title'=> $lesson->title,
                'content'=> $lesson->content
            ]);
        }
        return response()->json($lesson);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lesson $lesson)
    {
        if(auth()->user()->role->value =='teacher' && auth()->id() == $lesson->course->teacher_id){
            $request->validate([
                'title' => 'string',
                'content' => 'string',
                'course_id' => 'string',
                'price'=>'nullable|numeric',
            ]);
            $lesson->update($request->all());
            return response()->json($lesson);
        }elseif (auth()->user()->role->value =='admin'){
            $request->validate([
                'title' => 'string',
                'content' => 'string',
                'course_id' => 'string',
                'price'=>'nullable|numeric',
            ]);
            $lesson->update($request->all());
            return response()->json($lesson);
        }
        return ('you are not authorized to access this page');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson)
    {
        if(auth()->user()->role->value =='teacher' && auth()->id() == $lesson->course->teacher_id){
            $lesson->delete();
            return response()->json('Lesson deleted');
        }elseif (auth()->user()->role->value =='admin'){
            $lesson->delete();
            return response()->json('Lesson deleted');
        }
        return ("you are not authorized to delete this lesson");
    }
}
