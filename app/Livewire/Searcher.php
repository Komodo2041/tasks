<?php

namespace App\Livewire;

use Livewire\Component;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class Searcher extends Component
{

    public $tasks;
    public $status;
    public $authId;
    public $pagination;
    public $name = "";
    public $onPage = 10;
    public $stat = "";
    public $page = 1;

    public function save() {

    }

    public function resetcomp() {
        $this->name = "";
        $this->stat = "";
    }

    public function changePag($p) {
        $this->page = $p;
         
    }

    public function render()
    {
        // $Name 
        $allCount = DB::table("tasks")->select('tasks.*')->leftJoin('observers', 'tasks.id', '=', 'observers.task_id')
                 ->where('tasks.user_id', Auth::id())->where(function($query) {
                    if ($this->name) {
                         $query->where("tasks.title", "like", "%".$this->name."%")->orWhere("tasks.body", "like", "%".$this->name."%");
                     }

                 })->where(function($query) {
                      if ($this->stat) {
                          $query->where("tasks.status", $this->stat);
                      }
                 })->orWhere('observers.user_id', Auth::id())->groupBy('tasks.id')->get()->count();
             
        $totalPages = ceil($allCount / $this->onPage);
        $offset = ($this->page - 1) * ($this->onPage);        
 

        $tasks = DB::table("tasks")->select('tasks.*')->leftJoin('observers', 'tasks.id', '=', 'observers.task_id')
                 ->where('tasks.user_id', Auth::id())->where(function($query) {
                    if ($this->name) {
                        $query->where("tasks.title", "like", "%".$this->name."%")->orWhere("tasks.body", "like", "%".$this->name."%");
                    }
                 })->where(function($query) {
                      if ($this->stat) {
                          $query->where("tasks.status", $this->stat);
                      }
                 })->orWhere('observers.user_id', Auth::id())->groupBy('tasks.id')
                 ->orderBy('tasks.id', 'DESC')->offset($offset)->limit($this->onPage)->get();
        $paginate = [
           'actPage' => $this->page,
           'total' => $totalPages,
        ];  
        $this->tasks = $tasks;
        $this->pagination = $paginate;
        return view('livewire.searcher' );
    }
}
