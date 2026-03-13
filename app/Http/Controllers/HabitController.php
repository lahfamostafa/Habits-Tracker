<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Models\habit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $habits = Auth::user()->habits()
            ->when($request->has('is_active'),function ($query) use ($request){
                $query->where('is_active',$request->boolean('is_active'));
            })->get();


        // $habits = User::habits();
        return response()->json([
            'success' => true,
            'data' => ['habits' => $habits],
            'message' => 'liste des habits'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabitRequest $request){
        $habit = Habit::create([
            'title' => $request->title,
            'description' => $request->description,
            'frequency' => $request->frequency,
            'target_days' => $request->target_days,
            'color' => $request->color,
            'user_id' => Auth::id()
        ]);

        return response()->json([
                'success' => true,
                'data' => [
                    'user' => Auth::user(),
                    'habit'=> $habit,
                ],
                'message' => 'habit créé avec success'
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(habit $habit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(habit $habit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Habit $habit)
    {
        $validate = $request->validate([
            'title' => 'string|max:255',
            'description' => 'string|max:1000',
            'frequency' => 'in:daily,weekly,monthly',
            'target_days' => 'integer|min:1|max:31',
            'color' => 'string|max:50',
            'is_active' => 'sometimes|boolean'
        ]);

        $habit->update($validate);
        if ($habit) {
            return response()->json([
                'success' => true,
                'data' => $habit,
                'message' => 'données modifié'
            ]);
        }else 
            return response()->json([
                'success' => false,
                'data' => $habit,
                'message' => 'données non modifié'
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habit $habit)
    {
        $habit->delete();
        return response()->json([
            'success' => true,
            'message' => 'données supprimé'
        ]);
    }
}
