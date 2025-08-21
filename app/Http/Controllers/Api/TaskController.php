<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
 

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        if (Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')])) {
            $id =  Auth::id(); 
            $tasks = DB::table("tasks")->select('tasks.*')->leftJoin('observers', 'tasks.id', '=', 'observers.task_id')
                    ->where('tasks.user_id', $id)->orWhere('observers.user_id', $id)->groupBy('tasks.id')
                    ->orderBy('tasks.id', 'DESC')->paginate(10);
            return $tasks;   
        } else {
            return response('Unauthenticated.', 401);
        }
       
    }
 
}
