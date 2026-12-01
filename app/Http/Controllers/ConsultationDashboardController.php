<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ConsultationDashboardController extends Controller
{
    public function index()
    {
        $user = User::find(Auth::user()->id);
        $organ = $user->organSelected;

        if (!$organ) {
            return redirect()->back()->with('fail', 'صنف معتبر نمی‌باشد');
        }

        $consultations = Consultation::with(['user', 'organService.service'])
            ->where('organ_id', $organ->id)
            ->latest()
            ->get();

        return view('dashboard.consultations.index', compact('consultations'));
    }
}