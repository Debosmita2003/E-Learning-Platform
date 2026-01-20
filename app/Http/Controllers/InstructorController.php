<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\CreateCourse;
use App\Models\final_quiz_options;
use App\Models\final_quiz_questions;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{

    public function CourseCreate(){
        $courses = CreateCourse::where('creator_id', Auth::user()->id)->get();
        return view('instructor_views.create_course', compact('courses'));
    }

    public function create_course(Request $req){
        $checkBadge = $req->has('check_badge');
        $thumbnail_path = null;
        if($req->hasFile('thumbnail')){
            $thumbnail_path = $req->file('thumbnail')->store('thumbnails', 'public');
        }
        CreateCourse::create([
            'creator_id' => Auth::user()->id,
            'title' => $req->title,
            'description' => $req->description,
            'duration' => $req->duration,
            'check_badge' => $checkBadge,
            'thumbnail' => $thumbnail_path,
            'course_type' => $req->input('course_type', 'Free')
        ]);

        return redirect()->route('CourseCreate')->with('success', 'Your Course has been created successfuly');
    }



    public function CourseManage($cid){
        $course_data = CreateCourse::where('id', '=', $cid)->get();
        return view('instructor_views.manage_course', compact('course_data', 'cid'));
    }



    public function create_chapter(Request $req, $cid){

        $checkBadge = $req->has('check_badge');
        
        $thumbnail_path = $req->old_thumbnail;
        
        if ($req->hasFile('thumbnail')){
            $thumbnail_path = $req->file('thumbnail')->store('thumbnails', 'public');
        }

        $course_content_path = $req->old_course_content;

        if($req->hasFile('course_content')){
            $course_content_path = $req->file('course_content')->store('course_contents', 'public');
        }
        $check_create = CreateCourse::where('id', '=', $cid)->update([
            'title' => $req->title,
            'description' => $req->description,
            'duration' => $req->duration,
            'check_badge' => $checkBadge,
            'course_type' => $req->course_type,
            'thumbnail' => $thumbnail_path,
            'course_content' => $course_content_path
        ]);
        

        if($req->filled('chapter_title') && $req->filled('editor') && $req->has('questions') && is_array($req->input('questions'))){
            
            $badges_path = null;
            if($req->hasFile('badge_upload')){
                $badges_path = $req->file('badge_upload')->store('badges', 'public');
            }

            $checkBadgeChapter = $req->has('check_badge_chapter');
          
            $chapter = Chapter::create([
                'chapter_title' => $req->chapter_title,
                'course_id' => $cid,
                'content' => $req->editor,
                'check_badge' => $checkBadgeChapter,
                'badge' => $badges_path ?? null
            ]);
        
        
            // if ($req->has('questions') && is_array($req->input('questions'))) {
                $questions = $req->input('questions', []);
                $chapter_id = $chapter->id;
            
                foreach ($questions as $qData) {
                    if (!empty($qData['text'])) {
                        $questionText = $qData['text'];
                        $points = $qData['points'] ?? 0;
            
                        // Save the question
                        $question = Question::create([
                            'course_id' => $cid,
                            'chapter_id' => $chapter_id,
                            'question_text' => $questionText,
                            'points' => $points,
                        ]);
            
                        // Save options only if they exist and question was created
                        if (!empty($qData['options']) && is_array($qData['options'])) {
                            foreach ($qData['options'] as $option) {
                                if (!empty($option['text'])) {
                                    $optionText = $option['text'];
                                    $isCorrect = isset($option['is_correct']) ? 1 : 0;
            
                                    Option::create([
                                        'question_id' => $question->id,
                                        'course_id' => $cid,
                                        'chapter_id' => $chapter_id,
                                        'option_text' => $optionText,
                                        'is_correct' => $isCorrect,
                                    ]);
                                }
                            }
                        }
                    }
                }
            // }
            return redirect()->route('CourseCreate');
            // ->with('success', 'New Chapter has been added successfuly');
        }

        else{
            return redirect()->route('CourseManage', ['cid' => $cid]);
            // ->with('error', 'Please fill all the fields to add new chapter');
        }
    }

    public function ckeditor_upload(Request $req){
        if ($req->hasFile('upload')) {
            $file = $req->file('upload');
            $filename = time() . '_' . $file->getClientOriginalName();
    
            // Store in 'public/uploads' which maps to 'storage/app/public/uploads'
            $path = $file->storeAs('uploads', $filename, 'public'); // specify 'public' disk
    
            $url = Storage::url($path); // returns /storage/uploads/filename.ext
    
            return response()->json([
                'uploaded' => true,
                'url' => $url
            ]);
        }
    
        return response()->json([
            'uploaded' => false,
            'error' => ['message' => 'No file uploaded.']
        ]);
    }

    public function show_manage_chapter(Request $req, $cid)
    {
        // dd($req->input('questions_to_delete'));

        $chapters = Chapter::with(['questions.options']) // eager load related questions and options
            ->where('course_id', $cid)
            ->get();

        return view('instructor_views.manage_chapter', compact('chapters', 'cid'));
    }


    public function manage_chapter(Request $req, $cid)
    {

        $course_check_badge = CreateCourse::select('check_badge')->where('id', $cid)->value('check_badge');
        // Update each chapter (if needed — optional, since your current logic overwrites all chapters)
    
            foreach ($req->chapter_title as $chapterId => $title) {
                $checkBadge = isset($req->check_badge_chapter[$chapterId]) ? 1 : 0;

                if($course_check_badge == 1 && $checkBadge == 1){
                    $badge_path = $req->old_badge_chapter[$chapterId] ?? null;
            
                    if (isset($req->badge_upload[$chapterId]) && $req->file("badge_upload.$chapterId")) {
                        $badge_path = $req->file("badge_upload.$chapterId")->store('badges', 'public');
                    }
                }

                else{
                    $badge_path = null;
                }
                
                Chapter::where('id', $chapterId)->update([
                    'chapter_title' => $title,
                    'content' => $req->editor[$chapterId] ?? null, // assumes editor is an array per chapter
                    'check_badge' => $checkBadge,
                    'badge' => $badge_path
                ]);
            }

    
        $questions = $req->input('questions', []);

        foreach ($questions as $chapterId => $chapterQuestions) {
            foreach ($chapterQuestions as $qIndex => $qData) {
                if (isset($qData['id']) && is_numeric($qData['id']) && $qData['id'] > 0) {
                    // Update question
                    Question::where('id', $qData['id'])->update([
                        'question_text' => $qData['text'] ?? '',
                        'points' => $qData['points'] ?? 0,
                    ]);
        
                    // Now update its options (nested!)
                    if (!empty($qData['options'])) {
                        foreach ($qData['options'] as $oData) {
                            if (!empty($oData['id'])) {
                                Option::where('id', $oData['id'])->update([
                                    'option_text' => $oData['text'] ?? '',
                                    'is_correct' => isset($oData['is_correct']) ? 1 : 0,
                                ]);
                            }
                        }
                    }
                }
                else {
                    // Create new question
                    $question = Question::create([
                        'chapter_id' => $chapterId,
                        'question_text' => $qData['text'] ?? '',
                        'points' => $qData['points'] ?? 0,
                        'course_id' => $cid
                    ]);

                    // Create new options
                    if (!empty($qData['options'])) {
                        foreach ($qData['options'] as $oData) {
                            Option::create([
                                'question_id' => $question->id,
                                'course_id' =>$cid,
                                'option_text' => $oData['text'] ?? '',
                                'chapter_id' => $chapterId,
                                'is_correct' => isset($oData['is_correct']) ? 1 : 0,
                            ]);
                        }
                    }
                }
            }
        }  

        if ($req->has('questions_to_delete')) {
            foreach ($req->input('questions_to_delete') as $questionId) {
                // Optionally delete related options too
                Option::where('question_id', $questionId)->delete();

                // Then delete the question
                Question::find($questionId)?->delete();
            }
        }

        return redirect()->route('CourseCreate')->with('success', 'Your Chapter has been updated successfuly');

        return back()->with('error', 'Your Chapter has not been updated. Try again!');

    }


    public function final_quiz($cid){
        return view('instructor_views.final_quiz', compact('cid'));
    }

    public function store_final_quiz(Request $req, $cid)
    {
        $saved = false; // Track if anything is saved

        if ($req->has('questions') && is_array($req->input('questions'))) {

            $questions = $req->input('questions', []);

            foreach ($questions as $qData) {

                // Question must not be empty
                if (!empty($qData['text'])) {

                    $question = final_quiz_questions::create([
                        'course_id' => $cid,
                        'question_text' => $qData['text'],
                        'points' => $qData['points'] ?? 0,
                    ]);

                    $optionSaved = false;

                    // Save options
                    if (!empty($qData['options']) && is_array($qData['options'])) {
                        foreach ($qData['options'] as $option) {
                            if (!empty($option['text'])) {

                                final_quiz_options::create([
                                    'question_id' => $question->id,
                                    'course_id' => $cid,
                                    'option_text' => $option['text'],
                                    'is_correct' => isset($option['is_correct']) ? 1 : 0,
                                ]);

                                $optionSaved = true;
                            }
                        }
                    }
                    // If no options were saved, delete the question
                    if (!$optionSaved) {
                        $question->delete();
                    } else {
                        $saved = true; // At least one valid question saved
                    }
                }
            }
            if ($saved) {
                return redirect()->route('CourseCreate')
                    ->with('success', 'Your Final Quiz has been added successfully');
            }
        }
        return back()->with('error', 'Please fill at least one question with valid options.');
    }

}


