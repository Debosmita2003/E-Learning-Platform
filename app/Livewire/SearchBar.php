<?php

namespace App\Livewire;

use App\Models\CreateCourse;
use Livewire\Component;

class SearchBar extends Component
{

    public $search = "";

    public function render()
    {
        $course_list = [];
        if(strlen($this->search) >= 1){
            $course_list = CreateCourse::join('chapters', 'chapters.course_id', '=', 'create_courses.id')->where('title', 'Like', '%' .$this->search. '%')->
            where(function($q){
                $q->whereNotNull('course_content')
                ->orWhereNotNull('chapters.content');
            })->distinct()->limit(4)->get(['create_courses.*']);
        }
        return view('livewire.search-bar', compact('course_list'));
    }
}
