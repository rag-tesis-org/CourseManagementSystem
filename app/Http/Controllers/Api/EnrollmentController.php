<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\EnrollmentResource;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        switch ($user->role->value){
            case 'student':
                $enrollment = Enrollment::query()->where('user_id',"=",$user->id)->get();
                return response()->json(EnrollmentResource::collection($enrollment));

            case 'teacher':
                $courseIds = $user->courses()->pluck('id');
                $enrollments = Enrollment::query()->whereIn('course_id', $courseIds)->get();
                return response()->json(EnrollmentResource::collection($enrollments));

            case 'admin':
                return response()->json(Enrollment::all());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user()->role->value;
        if($user == 'student'){
            $request->validate([
                'course_id' => 'required',
            ]);
            $enrollment = Enrollment::create([...$request->all(), 'user_id'=> auth()->id(), 'enrolled_at'=>now()]);
            return response()->json(new EnrollmentResource($enrollment));
        }elseif ($user == 'admin'){
            $request->validate([
                'course_id' => 'required',
                'user_id'=> 'required',
            ]);
            $enrollment = Enrollment::create([...$request->all(), 'enrolled_at'=>now()]);
            return response()->json(new EnrollmentResource($enrollment),201);
        }
        return ('you cant add enrollment');

    }

    /**
     * Display the specified resource.
     */
    public function show(Enrollment $enrollment)
    {
        return response()->json($enrollment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $user = auth()->user()->role->value;
        if($user == 'admin'){
            $request->validate([
                'course_id' => 'required',
                'user_id' => 'required',
            ]);
            $enrollment->update([...$request->all(),'enrolled_at'=>now()]);
            return response()->json(new EnrollmentResource($enrollment));
        }return ('you cant add enrollment');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        $user = auth()->user()->role->value;
        if($user == 'student' && auth()->id() == $enrollment->user_id){
            $enrollment->delete();
            return response()->json('enrollment deleted');
        }elseif ($user == 'admin'){
            $enrollment->delete();
            return response()->json('enrollment deleted');
        }
        return ('you cant delete enrollment');
    }
}
