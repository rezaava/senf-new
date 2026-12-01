<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CourseController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(Auth::user()->hasRole('admin'), 403);
    }

    public function list($id = null)
    {
        if ($id) {
            $course = Course::findOrFail($id);

            return view('dashboard.course.show', compact('course'));
        }

        $courses = Course::latest()->paginate(15);

        return view('dashboard.course.index', compact('courses'));
    }

    public function new()
    {
        $this->checkAdmin();

        return view('dashboard.course.form');
    }

    public function newPost(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'film' => 'required|file|mimes:mp4,mov,avi,mkv,webm|max:512000',
            'desc' => 'required|string',
        ]);

        $file = $request->file('film');
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(('uploads/courses'), $fileName);

        Course::create([
            'title' => $validated['title'],
            'film' => 'uploads/courses/' . $fileName,
            'desc' => $validated['desc'],
        ]);

        return redirect()->route('course.list')
            ->with('success', 'دوره با موفقیت ایجاد شد.');
    }

    public function edit($id)
    {
        $this->checkAdmin();

        $course = Course::findOrFail($id);

        return view('dashboard.course.form', compact('course'));
    }

    public function editPost(Request $request, $id)
    {
        $this->checkAdmin();

        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'film' => 'nullable|file|mimes:mp4,mov,avi,mkv,webm|max:512000',
            'desc' => 'required|string',
        ]);

        if ($request->hasFile('film')) {
            $oldFile = ($course->film);

            if (File::exists($oldFile)) {
                File::delete($oldFile);
            }

            $file = $request->file('film');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(('uploads/courses'), $fileName);

            $course->film = 'uploads/courses/' . $fileName;
        }

        $course->title = $validated['title'];
        $course->desc = $validated['desc'];
        $course->save();

        return redirect()->route('course.list')
            ->with('success', 'دوره با موفقیت ویرایش شد.');
    }

    public function delete($id)
    {
        $this->checkAdmin();

        $course = Course::findOrFail($id);

        $file = ($course->film);

        if (File::exists($file)) {
            File::delete($file);
        }

        $course->delete();

        return redirect()->route('course.list')
            ->with('success', 'دوره با موفقیت حذف شد.');
    }
}