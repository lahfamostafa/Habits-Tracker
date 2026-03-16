<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

class HabitLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($habit)
    {
        $logs = HabitLog::where('habit_id',$habit)->get();
        if ($logs) {
            return response()->json([
                "success" => true,
                "data" => [$logs],
                'message' => 'voila vos logs'
            ]);
        }else 
            return response()->json([
                "success" => false,
                'message' => 'aucune logs'
            ]);   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request , $habit)
    {
        $habit = Habit::where('id',$habit)
            ->where('user_id',Auth::id())
            ->firstOrFail();

        $date = $request->input('date',Carbon::now()->toDateString());

        $exist = HabitLog::where('habit_id',$habit->id)
            ->where('date',$date)
            ->exists();

        if ($exist) {
            return response()->json([
                'success' => true,
                'message' => 'Habit deja compelté aujourd\'huit'
            ]);
        }

        $log = HabitLog::create([
            'habit_id' => $habit->id,
            'date' => $request->date,
            'note' => $request->note
        ]);

        return response()->json([
                'success' => true,
                'data' => $log,
                'message' => 'Habit compeltée'
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(HabitLog $habitLog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HabitLog $habitLog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HabitLog $habitLog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($habitId , $logId)
    {
        $habit = Habit::where('id',$habitId)->where('user_id',Auth::id())->firstOrFail();
        $deleted = $habit->logs()->where('id',$logId)->delete();
        if($deleted)
            return response()->json([
                'success'=>true,
                'message'=>'Habit log deleted'
            ]);
        else 
            return response()->json([
                'success'=>false,
                'message'=>'Habit log not found'
            ],404);
    }
}
