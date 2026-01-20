<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\CreateCourse;
use App\Models\EnrollData;
use App\Models\final_quiz_questions;
use App\Models\FinalQuizPoints;
use App\Models\Learner_Answer;
use App\Models\LearnerPoint;
use App\Models\PaymentDetails;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;

class UserInfoController extends Controller
{
    public function home(){
        return view('home');
    }

    public function register(){
        return view('auth.registration');
    }

    public function login(){
        return view('auth.login');
    }

    public function dashboard(){

            //For Instructor's Dashboard

            $total_courses = CreateCourse::where('creator_id', Auth::user()->id)->count('id');
            $enrolled_students = EnrollData::where('creator_id', Auth::user()->id)->count('learner_id');
            $total_certify_students = CreateCourse::join('final_quiz_points', 'final_quiz_points.course_id', '=', 'create_courses.id')
                                    ->where('create_courses.creator_id', Auth::user()->id)
                                    ->where('final_quiz_points.elegible_for_certificate', 1)
                                    ->count('final_quiz_points.learner_id');
            $certify_students = DB::table('create_courses')
                            ->leftJoin('final_quiz_points', 'final_quiz_points.course_id', '=', 'create_courses.id')
                            ->where('create_courses.creator_id', Auth::id())
                            ->selectRaw('create_courses.id, COUNT(DISTINCT CASE WHEN final_quiz_points.elegible_for_certificate = 1 THEN final_quiz_points.learner_id END) as certified_count')
                            ->groupBy('create_courses.id')
                            ->get();
            
            $total_earnings = PaymentDetails::join('create_courses', 'create_courses.id', '=', 'payment_details.course_id')
                              ->where('create_courses.creator_id', '=', Auth::user()->id)->sum('payment_details.amount');

            $courses_summary = CreateCourse::join('enroll_data', 'enroll_data.course_id', '=', 'create_courses.id')
                            ->select('create_courses.id as course_id','create_courses.title', 'create_courses.course_type', DB::raw('COUNT(DISTINCT enroll_data.learner_id) as learner_count'))
                            ->where('create_courses.creator_id', Auth::user()->id)
                            ->groupBy('create_courses.id', 'create_courses.title', 'create_courses.course_type')
                            ->get();


            //For Learner's Dashboard

            $enrolled_courses = EnrollData::where('learner_id', Auth::user()->id)->count();
            $my_learning = CreateCourse::join('enroll_data', 'enroll_data.course_id', '=', 'create_courses.id')
                        ->select('create_courses.id','create_courses.title', 'create_courses.description', 'create_courses.thumbnail')
                        ->where('enroll_data.learner_id', Auth::user()->id)->get();


        
            $runing_courses = 0;
            foreach ($my_learning as $course) {
                $check_final_quiz = final_quiz_questions::where('course_id', $course->id)->count();
                $course->no_of_chapters = Chapter::where('course_id', $course->id)->count();
                $progress_calculation = $check_final_quiz > 0 ? 100 / ($course->no_of_chapters + 1) : 100 / $course->no_of_chapters;
                $progress = 0;
            
                
                $count_learner_answer = Learner_Answer::where('course_id', $course->id)
                                        ->where('learner_id', Auth::id())
                                        ->distinct('chapter_id')
                                        ->count('chapter_id');

                $final_quiz_submitted = FinalQuizPoints::where('learner_id', Auth::id())
                                        ->where('course_id', $course->id)
                                        ->first();

                for($i = 1; $i <= $course->no_of_chapters; $i++){
                    if($i <= $count_learner_answer){
                        $progress = $progress + $progress_calculation;
                    }
                }


                if ($check_final_quiz > 0 && $final_quiz_submitted) {
                    $progress = $progress + $progress_calculation;
                }


                $course->progress = $progress;
                
                if ($progress < 100){
                    $runing_courses = $runing_courses + 1;
                }
            }  
            
            $total_badges = LearnerPoint::where('learner_id', Auth::user()->id)->where('elegible_for_badge', 1)->count('elegible_for_badge');
            $total_certificates = FinalQuizPoints::where('learner_id', Auth::user()->id)->where('elegible_for_certificate', 1)->count('elegible_for_certificate');

            return response(view('dashboard', compact('total_courses', 'enrolled_students', 'enrolled_courses', 'courses_summary', 'my_learning', 'certify_students', 'runing_courses', 'total_badges', 'total_certificates', 'certify_students', 'total_certify_students', 'total_earnings')));
    }

    public function profile(){
        $user_data = UserInfo::where('id', Auth::user()->id)->get();
        return view('profile', compact('user_data'));
    }

    public function update_profile(Request $req){
        $path = $req->old_photo;
        if($req->hasFile('photo')){
            $path = $req->file('photo')->store('profile_pictures', 'public');        
        }
        UserInfo::where('id', Auth::user()->id)->update([
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'profile_photo' => $path ?? null,
            'address' => $req->address,
            'city' => $req->city,
            'state' => $req->state,
            'zip' => $req->zip
        ]);

        return redirect()->route('profile')->with('success', "Your profile has been updated successfuly.");
    }

    public function store(Request $req){
        // $credentials = $req->validate([
        //     'name' => 'required',
        //     'email' => 'required|email',
        //     'phone' => 'required',
        //     'password' => 'required',
        //     'join_as' => 'required'
        // ]);

        $email = $req->email;

        if(!UserInfo::where('email', $email)->exists()){
            $path = 'common_image/profile_user_icon.jpg';
                  
            UserInfo::create([
                'name' => $req->name,
                'email' => $req->email,
                'phone' => $req->phone,
                'password' => $req->password,
                'join_as' => $req->join_as,
                'profile_photo' => $path
            ]);
            return view('auth.login')->with('success', "You are successfuly registerd!");
        }
        else{
            return back()->with('info', "You are already registerd. Please login now.");
        }
    }

    public function login_user(Request $req){
        $credentials = [
            'email' => $req->email,
            'password' => $req->password
        ]; 

        if(Auth::attempt($credentials)){
            $req->session()->regenerate();
            return redirect()->route('dashboard')->with('success', "You are successfuly logedin!");
        }
        else{
            return back()->with('error', "Please enter correct login credentials");
        }
    }

    public function logout(Request $req){
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect('/')->with('success', 'You are successfully logedout');
    }
}
