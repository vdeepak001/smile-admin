<?php

namespace App\Livewire\College\Course;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public ?Course $selectedCourse = null;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function viewDetails($courseId)
    {
        $this->selectedCourse = Course::with(['topics' => function($query) {
            $query->where('active_status', true);
        }])->findOrFail($courseId);
        
        $this->dispatch('open-modal', 'view-course-details-modal');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $collegeId = Auth::user()->collegeAccount->college_id;

        $courses = Course::whereHas('colleges', function ($query) use ($collegeId) {
            $query->where('college_course.college_id', $collegeId);
        })
        ->when($this->search, function ($query) {
            $query->where(function ($q) {
                $q->where('course_name', 'like', '%' . $this->search . '%')
                  ->orWhere('course_code', 'like', '%' . $this->search . '%');
            });
        })
        ->paginate($this->perPage);

        return view('livewire.college.course.index', [
            'courses' => $courses,
        ]);
    }
}
