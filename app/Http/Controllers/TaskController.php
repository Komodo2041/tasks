<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Observator;
use App\Models\User;
use DB;

class TaskController extends Controller
{
    
    public $onPage = 10;

    public $status = [
        "not started" => "Nie rozpoczęto",
        "in progress" => "W trakcie",
        "completed" => "Zakończono",
        "to improve" => "Poprawki",
    ];

    public function index(Request $request) {
        $msg = $request->session()->get("messageFlash");
        
        $allCount = DB::table("tasks")->select('tasks.*')->leftJoin('observers', 'tasks.id', '=', 'observers.task_id')
                 ->where('tasks.user_id', Auth::id())->orWhere('observers.user_id', Auth::id())->groupBy('tasks.id')->get()->count();
             
        $totalPages = ceil($allCount / $this->onPage);
        $page = (int) $request->input('page') ? (int) $request->input('page') : 1;
        $offset = ($page - 1) * ($this->onPage);        
 

        $tasks = DB::table("tasks")->select('tasks.*')->leftJoin('observers', 'tasks.id', '=', 'observers.task_id')
                 ->where('tasks.user_id', Auth::id())->orWhere('observers.user_id', Auth::id())->groupBy('tasks.id')
                 ->orderBy('tasks.id', 'DESC')->offset($offset)->limit($this->onPage)->get();
        $paginate = [
           'actPage' => $page,
           'total' => $totalPages,
        ]; 

        return view('tasks', ['tasks' => $tasks, 'msg' => $msg, 'status' => $this->status, 'authId' => Auth::id(), 'pagination' => $paginate]);
    }

    public function create(Request $request) {
 
        $errors = [];
        $task = new Task();
        if ($request->isMethod('post')) {
            $errors = $this->validateFields($request);
            if (!$errors) {
                $task->user_id = Auth::id();
                $task->title = $request->input('title');
                $task->body = $request->input('body');
                $task->status = $request->input('status');
                $task->end = $request->input('end');
                $task->save();
                $request->session()->flash('messageFlash', ['info' =>'Dodano Task' ]);
                return redirect('tasks');
            }
            $task->title = $request->input('title');
            $task->body = $request->input('body');
            $task->status = $request->input('status');
        }
        return view('addedit_task', ['task' => $task, 'errors' => $errors, 'type' => 'add', 'status' => $this->status]);
    }

    public function update($id, Request $request) {
        $task = Task::find($id);
        $errors = [];
        if (!$this->checkTask($task, $request)) {
            return redirect('/tasks');
        }
        if ($request->isMethod('post')) {
            $errors = $this->validateFields($request);
            if (!$errors) {
                $task->user_id = Auth::id();
                $task->title = $request->input('title');
                $task->body = $request->input('body');
                $task->status = $request->input('status');
                $task->end = $request->input('end');
                $task->update();
                $request->session()->flash('messageFlash', ['info' =>'Edytowano Task' ]);
                return redirect('tasks');
            }
            $task->title = $request->input('title');
            $task->body = $request->input('body');
            $task->status = $request->input('status');
        }
        return view('addedit_task', ['task' => $task, 'errors' => $errors, 'type' => 'edit', 'status' => $this->status]);

    }

    public function show($id, Request $request) {
        
        $task = Task::find($id);
        if (!$this->checkTask($task, $request, 1)) {
            return redirect('/tasks');
        }
        return view('show_task', ['task' => $task, 'status' => $this->status ]);
    }

    public function delete($id, Request $request) {
        $task = Task::find($id);
        if (!$this->checkTask($task, $request)) {
            return redirect('/tasks');
        }
        $task->delete();
        $request->session()->flash('messageFlash', ['info' =>'Usunięto task' ]);
        return redirect('tasks');
    }

    private function checkTask($task, Request $request, $perm = 0) {
        if (!$task) {
            $request->session()->flash('messageFlash', ['error' =>'Nie znaleziono taska' ]);
            return false;
        }
        if ($task->user_id != Auth::id()) {
            if ($perm == 1) {
                $res = Observator::getUsersInTask($task->id);
                if (in_array(Auth::id(), $res)) {
                    return true;
                }
                $request->session()->flash('messageFlash', ['error' =>'Brak dostepu do taska' ]);
                return false;
            }
            $request->session()->flash('messageFlash', ['error' =>'Brak dostepu do taska' ]);
            return false;
        } 
        return true;
    }

    public function changeObserver($id, Request $request) {
        $task = Task::find($id);
        if (!$this->checkTask($task, $request)) {
            return redirect('/tasks');
        }
        $users = User::where('id', '!=', Auth::id())->get();
         
        if ($request->isMethod('post')) {
            Observator::where('task_id', $id)->delete();
            foreach ($request->input('obs') AS $ob) {
                if ((int) $ob) {
                    Observator::create(['user_id' => $ob, 'task_id' => $id ]);
                } 
            }
            $request->session()->flash('messageFlash', ['info' =>'Zmieniono obserwatorów dla taska' ]);
            return redirect('/tasks');            
        }
 
        $res = Observator::getUsersInTask($id); 
         
        return view('observer_task', ['task' => $task, 'users' => $users, 'obs' => $res]);
    }

    private function validateFields(Request $request ) {
        $errors = [];
        if (!$request->input('title')) {
            $errors[] = "Nie podano Tytułu";
        } 
        if (!$request->input('body')) {
            $errors[] = "Nie podano Opisu";
        }
        if (!$request->input('status')) {
            $errors[] = "Nie podano Statusu";
        } elseif (!isset($this->status[$request->input('status')])) {
            $errors[] = "Podano Błędny status";
        }
        if (!$request->input('end')) {
            $errors[] = "Nie podano Daty zakończenia";
        } else {
           $part = explode("-", $request->input('end'));
           
           if (!checkdate((int)$part[1], (int)$part[2], (int)$part[0])) {
              $errors[] = "Błędny format daty";
           }
        }        
     
        return $errors;
    }    

}
