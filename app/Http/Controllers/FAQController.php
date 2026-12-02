<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FAQController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403);
        }
        $faqs = FAQ::latest()->get();

        return view('dashboard.faq.index', compact('faqs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        $faq = new FAQ();
        $faq->title = $request->title;
        $faq->answer = $request->answer;
        $faq->save();

        return response()->json([
            'status' => true,
            'message' => 'سؤال با موفقیت ثبت شد.',
            'faq' => $faq,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        $faq = FAQ::findOrFail($id);
        $faq->title = $request->title;
        $faq->answer = $request->answer;
        $faq->save();

        return response()->json([
            'status' => true,
            'message' => 'سؤال با موفقیت ویرایش شد.',
            'faq' => $faq,
        ]);
    }

    public function destroy($id)
    {
        $faq = FAQ::findOrFail($id);
        $faq->delete();

        return response()->json([
            'status' => true,
            'message' => 'سؤال با موفقیت حذف شد.',
        ]);
    }
}