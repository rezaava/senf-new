<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Request as ModelsRequest;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $todayReservationsCount = 0;
        $todayReservations = collect();
    
        if (Auth::user()->hasRole('manager')) {
            $organ = Auth::user()->organSelected;
            if ($organ) {
                $query = Reservation::with(['costumer', 'services.organService.service'])
                    ->where('organ_id', $organ->id)
                    ->whereDate('start_at', Carbon::today())
                    ->whereIn('status', ['pending', 'paid', 'done']);
    
                $todayReservationsCount = $query->count();
                $todayReservations = $query->orderBy('start_at')->get();
            }
        } elseif (Auth::user()->hasRole('operator')) {
            $query = Reservation::with(['costumer', 'services.organService.service'])
                ->where('operator_id', Auth::user()->id)
                ->whereDate('start_at', Carbon::today())
                ->whereIn('status', ['pending', 'paid', 'done']);
    
            $todayReservationsCount = $query->count();
            $todayReservations = $query->orderBy('start_at')->get();
        }
    
        
        return view('dashboard.index', compact('todayReservationsCount', 'todayReservations'));
    }
    public function role(){
        $admin = Role::create([
            'name'=>'admin',
            'display_name'=>'ادمین',
            'description'=>'ادمین اصلی سایت'
        ]);
        $organ = Role::create([
            'name'=>'manager',
            'display_name'=>'مدیر سالن',
            'description'=>'مدیر سالن'
        ]);
        $operator = Role::create([
            'name'=>'operator',
            'display_name'=>'اپراتور',
            'description'=>'اپراتور سالن'
        ]);
        $user = Role::create([
            'name'=>'user',
            'display_name'=>'کاربر',
            'description'=>'کاربر عادی سایت'
        ]);
        return 'ok';
    }
}
