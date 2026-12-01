<?php

namespace App\Http\Controllers;

use App\Models\OperatorTimeOff;
use App\Models\OperatorWorkingHour;
use App\Models\Organ;
use App\Models\OrganService;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        return view('dashboard.calender.operator');
    }
    
    public function data(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date|after_or_equal:start',
        ]);
    
        $operatorId = Auth::id();
    
        $start = Carbon::parse($request->start)->startOfDay()->subDays(2);
        $end   = Carbon::parse($request->end)->endOfDay()->addDays(2);
    
        $workHours = OperatorWorkingHour::where('user_id', $operatorId)->get();
    
        $reservations = Reservation::with('costumer', 'services.organService.service')
            ->where('operator_id', $operatorId)
            ->whereBetween('start_at', [$start, $end])
            ->whereIn('status', ['paid', 'pending'])
            ->get();
    
        $timeOffs = OperatorTimeOff::where('user_id', $operatorId)
            ->whereBetween('start_at', [$start, $end])
            ->get();
    
        return response()->json([
            'work_hours'   => $workHours,
            'reservations' => $reservations,
            'time_offs'    => $timeOffs,
        ]);
    }
    
    public function time_off(Request $request)
    {
        $request->validate([
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after:start_at',
            'reason'   => 'nullable|string|max:255',
        ]);
        $operatorId = Auth::id();

        $hasReservation = Reservation::where('operator_id', $operatorId)
    ->whereIn('status', ['pending', 'paid'])
    ->where('start_at', '<', $request->end_at)
    ->where('end_at', '>', $request->start_at)
    ->exists();

if ($hasReservation) {
    return response()->json(['success' => false, 'message' => 'در این بازه نوبت رزروشده وجود دارد.'], 422);
}
    
    
        $timeOff = new OperatorTimeOff();
        $timeOff->user_id = $operatorId;
        $timeOff->start_at = $request->start_at;
        $timeOff->end_at = $request->end_at;
        $timeOff->reason = $request->reason;
        $timeOff->save();
    
        return response()->json(['success' => true, 'data' => $timeOff]);
    }

    public function organ_index(Organ $organ)
    {
        $user = User::find(Auth::user()->id);
        $organ = Organ::find($user->OrganManaging()->first()->id);
        $organServices = OrganService::with('service')->where('organ_id', $organ->id)->get();
    
        return view('dashboard.calender.organ', compact('organServices'));
    }
}
