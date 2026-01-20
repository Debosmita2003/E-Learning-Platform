<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\CreateCourse;
use App\Models\EnrollData;
use App\Models\final_quiz_options;
use App\Models\final_quiz_questions;
use App\Models\FinalQuizAnswers;
use App\Models\FinalQuizPoints;
use App\Models\Learner_Answer;
use App\Models\LearnerPoint;
use App\Models\Option;
use App\Models\PaymentDetails;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class StudentController extends Controller
{
    public function show_course_list(){
        $course_list = CreateCourse::join('chapters', 'chapters.course_id', '=', 'create_courses.id')
                       ->distinct()->get(['create_courses.*']);
        return view('student_views.course_list', compact('course_list'));
    }



    public function learner_answer(Request $req, $cid, $chid){
        $chapter_data = Chapter::select('id', 'course_id')->where('course_id', $cid)->where('id', $chid)->first();
        $question_ids = Question::select('id')->where('chapter_id', $chid)->get();
        return $this->store_learner_answer($chapter_data, $question_ids, $req);
    }


    public function store_learner_answer($chapter_data, $question_ids, $req){
        foreach($question_ids as $qid){
            // if (isset($req->learner_ans[$qid->id])) {
                Learner_Answer::updateOrCreate([
                    'learner_id' => Auth::user()->id,
                    'course_id' => $chapter_data->course_id,
                    'chapter_id' => $chapter_data->id,
                    'question_id' => $qid->id,
                ],
                [
                    'learner_ans' => $req->learner_ans[$qid->id] ?? null
                ]
            );
        // }
        }
        return redirect()->route('show_courses', ['cid' => $chapter_data->course_id]);
    }



    public function show_courses(Request $req, $cid)
    {
        
        $course_data = CreateCourse::select('title', 'course_type')->where('id', $cid)->get(); 
        // Get chapters for the course
        $course_content = Chapter::where('course_id', $cid)->get();

        // Get questions and options related to the course via chapters
        $questions_options = Question::join('options', 'questions.id', '=', 'options.question_id')
            ->join('chapters', 'questions.chapter_id', '=', 'chapters.id')
            ->where('chapters.course_id', $cid)
            ->select(
                'questions.chapter_id',
                'questions.id as question_id',
                'questions.question_text',
                'options.option_text'
            )
            ->get()
            ->groupBy('question_id')
            ->map(function ($items) {
                return [
                    'chapter_id' => $items->first()->chapter_id,
                    'question_text' => $items->first()->question_text,
                    'options' => $items->pluck('option_text')->toArray()
                ];
            });
            
        
        $learner_answers = Learner_Answer::select('learner_ans', 'question_id', 'chapter_id')
        ->where('learner_id', Auth::user()->id)
        ->where('course_id', $cid)
        ->get();

        
        $total_point = 0; 
        $chapter_id = null;
        
        $chapter_points = [];

        foreach ($learner_answers as $la) {
            $correct_answer = Option::join('questions', 'questions.id', '=', 'options.question_id')
                ->select('options.option_text', 'questions.points')
                ->where('question_id', $la->question_id)
                ->where('is_correct', 1)
                ->first();
            

                if (strcasecmp($la->learner_ans, $correct_answer->option_text) == 0){
                // Accumulate points by chapter
                if (!isset($chapter_points[$la->chapter_id])) {
                    $chapter_points[$la->chapter_id] = 0;
                }
                $chapter_points[$la->chapter_id] += $correct_answer->points;
            }
            else{
                if (!isset($chapter_points[$la->chapter_id])) {
                    $chapter_points[$la->chapter_id] = 0;
                }
                $chapter_points[$la->chapter_id] += 0;
            }
        }

        // Save points per chapter
        foreach ($chapter_points as $chapter_id => $total_point) {
           
            $total_marks = Question::where('course_id', $cid)->where('chapter_id', $chapter_id)->sum('points');
            $condition_for_getting_badge = (int) round(60 / 100 * $total_marks);
            $CheckBadge = Chapter::select('check_badge')->where('id', $chapter_id)->value('check_badge');

            $checkEligible = $total_point >= $condition_for_getting_badge && $CheckBadge == 1 ? 1 : 0;
            LearnerPoint::updateOrCreate(
                [
                    'learner_id' => Auth::user()->id,
                    'course_id' => $cid,
                    'chapter_id' => $chapter_id,
                ],
                [
                    'total_points' => $total_point,
                    'elegible_for_badge' => $checkEligible
                ]
            );

            // $badge_eligibility = LearnerPoint::join('chapters', 'learner_points.chapter_id', '=', 'chapters.id')
            //                         ->select('learner_points.elegible_for_badge')
            //                         ->where('chapters.check_badge', '=', '1')
            //                         ->where('learner_points.learner_id', '=', Auth::user()->id)->first();
            
            // if($badge_eligibility->check_badge == 1){
            //     $successMessage = 'Congratulations! You have earned a Badge.';
            // } else {
            //     $successMessage = 'Your Answer has been submitted successfully';
            // }
        }

        $check_enroll = EnrollData::select('id')->where('course_id', $cid)->where('learner_id', Auth::user()->id)->first();
        $course_material = CreateCourse::select('course_content')->where('id', $cid)->first();
        $first_chapter_of_a_course = Chapter::select('id')->where('course_id', $cid)->first();
        
        
        $unlockedChapterIds = [optional($first_chapter_of_a_course)->id];
        $chapterIds = $course_content->pluck('id')->values(); // get chapter IDs in order

        foreach ($chapter_points as $chapterId => $points) {
            $total_marks = Question::where('course_id', $cid)->where('chapter_id', $chapterId)->sum('points');
            $condition_for_unlocking = (int) round(40 / 100 * $total_marks);
         
            if ($points >= $condition_for_unlocking) {
                $index = $chapterIds->search($chapterId);
                if ($index !== false && $index + 1 < $chapterIds->count()) {
                    $nextChapterId = $chapterIds[$index + 1];
                    $unlockedChapterIds[] = $nextChapterId;
                }
            }
        }

        $unlockedChapterIds = array_unique($unlockedChapterIds); // remove duplicates

        // Get questions and options for final quiz
        $final_quiz_questions_options = final_quiz_questions::join('final_quiz_options', 'final_quiz_questions.id', '=', 'final_quiz_options.question_id')
            ->where('final_quiz_questions.course_id', $cid)
            ->select(
                'final_quiz_questions.id as question_id',
                'final_quiz_questions.question_text',
                'final_quiz_options.option_text'
            )
            ->get()
            ->groupBy('question_id')
            ->map(function ($items) {
                return [
                    'question_text' => $items->first()->question_text,
                    'options' => $items->pluck('option_text')->toArray()
                ];
            });


            $unlock_final_quiz = 0;
            $count_chapters_of_a_course = Chapter::where('course_id', $cid)->count('id');
            $count_submitted_chapters_answers = Learner_Answer::where('course_id', $cid)->distinct()->count('chapter_id');

            if($count_chapters_of_a_course == $count_submitted_chapters_answers){
                $unlock_final_quiz = 1;
            }
            
            return view('student_views.course_content', compact('course_data', 'course_content', 'course_material', 'questions_options', 'final_quiz_questions_options', 'check_enroll', 'unlock_final_quiz', 'unlockedChapterIds'));
    }
    

    public function enroll($cid){
        $creator_id = CreateCourse::select('creator_id')->where('id', $cid)->value('creator_id');

            EnrollData::create([
                'course_id' => $cid,
                'learner_id' => Auth::user()->id,
                'creator_id' => $creator_id
            ]);
            return back();
    }


    public function search(Request $req){
        $search = $req->search;
        $course_list = CreateCourse::join('chapters', 'chapters.course_id', '=', 'create_courses.id')->where('create_courses.title', 'Like', '%' .$search. '%')->
        where(function ($q){
            $q->whereNotNull('create_courses.course_content')
            ->orWhereNotNull('chapters.content');
        })->distinct()->get(['create_courses.*']);
        return view('student_views.course_list', compact('course_list'));
    }


    public function show_leader_board(){
        $leader_board_data = LearnerPoint::join('user_infos', 'learner_points.learner_id', '=', 'user_infos.id')
                             ->select('user_infos.profile_photo', 'user_infos.name', DB::raw('sum(learner_points.total_points) as score'))
                             ->groupBy('user_infos.profile_photo', 'user_infos.name')
                             ->orderByDesc('score')
                             ->get();
        return view('student_views.leader_board', compact('leader_board_data'));
    }

    public function show_badges(){
        $badge_info = LearnerPoint::join('chapters', 'learner_points.chapter_id', '=', 'chapters.id')
                                    ->join('create_courses', 'learner_points.course_id', 'create_courses.id')
                                    ->select('chapters.chapter_title', 'create_courses.title', 'chapters.badge')
                                    ->where('learner_points.elegible_for_badge', '=', 1)
                                    ->where('chapters.check_badge', '=', '1')
                                    ->where('learner_points.learner_id', '=', Auth::user()->id)->get();

        return view('student_views.badges', compact('badge_info'));
    }

    public function final_quiz_answer(Request $req, $cid){
        $question_ids = final_quiz_questions::select('id')->where('course_id', $cid)->get();
        return $this->store_final_quiz_answer($question_ids, $cid, $req);
    }

    public function store_final_quiz_answer($question_ids, $cid, $req){
        foreach($question_ids as $qid){
            // if (isset($req->learner_ans[$qid->id])) {
                    FinalQuizAnswers::updateOrCreate([
                        'learner_id' => Auth::user()->id,
                        'course_id' => $cid,
                        'question_id' => $qid->id,
                    ],
                    [
                        'learner_ans' => $req->learner_ans[$qid->id] ?? null
                    ]
                );
            // }
        }

        $learner_answers = FinalQuizAnswers::select('learner_ans', 'question_id', 'course_id')
        ->where('learner_id', Auth::user()->id)
        ->where('course_id', $cid)
        ->get();
        
        $total_point = 0;
        $course_points = [];

        foreach ($learner_answers as $la) {
            $correct_answer = final_quiz_options::join('final_quiz_questions', 'final_quiz_questions.id', '=', 'final_quiz_options.question_id')
                ->select('final_quiz_options.option_text', 'final_quiz_questions.points')
                ->where('question_id', $la->question_id)
                ->where('is_correct', 1)
                ->first();
            

                if (strcasecmp($la->learner_ans, $correct_answer->option_text) == 0){
                
                if (!isset($course_points[$la->course_id])) {
                    $course_points[$la->course_id] = 0;
                }
                $course_points[$la->course_id] += $correct_answer->points;
            }
        }

        $total_marks = final_quiz_questions::where('course_id', $cid)->sum('points');
        $condition_for_getting_certificate = (int) round(90 / 100 * $total_marks);

        foreach ($course_points as $course_id => $total_point) {
            $checkElegible = $total_point >= $condition_for_getting_certificate ? 1 : 0;
            FinalQuizPoints::updateOrCreate(
                [
                    'learner_id' => Auth::user()->id,
                    'course_id' => $cid,
                ],
                [
                    'elegible_for_certificate' => $checkElegible,
                    'total_points' => $total_point
                ]
            );
        }


        $certificate_eligibility = FinalQuizPoints::select('elegible_for_certificate')
                            ->where('learner_id', '=', Auth::user()->id)
                            ->where('course_id', '=', $cid)
                            ->first();

        if($certificate_eligibility->elegible_for_certificate == 1){
            return redirect()->route('show_courses', ['cid' => $cid])->with('success', 'Congratulations! You have earned a Certificate for completing this course.');
        }
        else{
            return redirect()->route('show_courses', ['cid' => $cid])->with('success', 'You have successfuly completed this course.');
        }
    }

    public function show_certificates(){
        $certificate_data = CreateCourse::join('user_infos', 'create_courses.creator_id', '=', 'user_infos.id')
                            ->join('final_quiz_points', 'final_quiz_points.course_id', 'create_courses.id')
                            ->select('create_courses.title', 'user_infos.name', 'create_courses.thumbnail', 'final_quiz_points.created_at')
                            ->where('final_quiz_points.elegible_for_certificate', '=', '1')
                            ->where('final_quiz_points.learner_id', '=', Auth::user()->id)
                            ->get();
        return view('student_views.certificates',compact('certificate_data'));
    }


    public function payment($cid){

        $course = CreateCourse::select("title", "thumbnail", "course_type")->where("id", $cid)->get();

        Stripe::setApiKey(env('STRIPE_SECRET'));   //Connects to Stripe using Secret key from .env file

        $intent = PaymentIntent::create([     // Creating a payment intent in Stripe to tell Stripe I want to pay this amount in INR for this course
            'amount' => 1000,
            'currency' => 'inr',
            'description' => 'Test Payment From Infosecgig Academy',
            'automatic_payment_methods' => ['enabled' => true],
        ]); 

        return view('student_views.payment', [
            'clientSecret' => $intent->client_secret,     // Stripe gives me a client_secret which I send to the frontend so the payment form can work
            'stripeKey' => env('STRIPE_KEY'),
            'cid' => $cid,
            'course' => $course
        ]);
    }


    public function make_payment($cid, Request $req){
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $intentId = $req->input('payment_intent_id');
        $intent = PaymentIntent::retrieve($intentId);

        if($intent->status == "succeeded"){
            $creator_id = CreateCourse::select('creator_id')->where('id', $cid)->value('creator_id');
            $course_type = CreateCourse::select('course_type')->where('id', $cid)->value('course_type');

            if($course_type == 'Paid'){
                $check_payment = PaymentDetails::create([
                    'course_id' => $cid,
                    'learner_id' =>Auth::user()->id,
                    'course_type' => $course_type,
                    'amount' => 1000
                ]);

                if($check_payment){
                        EnrollData::create([
                        'course_id' => $cid,
                        'learner_id' => Auth::user()->id,
                        'creator_id' => $creator_id
                    ]);
                }
                
                return redirect()->route('show_courses', ['cid' => $cid])->with('success', 'Payment Successful!');
            }
        }

        else{
            return redirect()->back()->with('error', 'Payment failed. Please try again.');
        }
    }
    
}