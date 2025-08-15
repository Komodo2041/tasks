<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Observator extends Model
{
    use HasFactory;

    protected $table = "observers";

    protected $fillable = [
        'user_id',
        'task_id'
    ];    
 
    public function task() {
        return $this->belongTo('App\Models\Task');
    }

    public static function getUsersInTask($taskId) {
        $observers = Observator::where('task_id', $taskId)->get();
        $res = [];
        foreach ($observers as $ob) {
            $res[] = $ob->user_id;
        }
        return $res;
    }

}
