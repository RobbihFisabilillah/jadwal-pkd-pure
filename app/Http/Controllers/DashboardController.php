<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Schedule;
use App\Services\SchedulerService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected $scheduler;

    public function __construct(SchedulerService $scheduler)
    {
        $this->scheduler = $scheduler;
    }

    public function index()
    {
        $this->scheduler->generateBaseSchedule();

        $employees = Employee::all();
        $rawSchedules = Schedule::orderBy('date', 'asc')->get();

        Carbon::setLocale('id');

        $schedulesByMonth = $rawSchedules->groupBy(function($item) {
            return Carbon::parse($item->date)->translatedFormat('F Y');
        });

        return view('dashboard', compact('employees', 'schedulesByMonth'));
    }
}