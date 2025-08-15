@extends('template')

@section('content')
    <div class="row container">
        <a href="{{url('/tasks')}}" class="btn btn-primary ">Taski</a>
        <a href="{{url('/logout')}}" class="btn btn-info ">Wyloguj</a>
    </div>
    <div  id="TaskForm">
        <h3>{{$task->title}}</h3> 
        <h4>Opis:</h4>
        <p>
            {{$task->body}}
        </p>
        <br/>
        <strong>Status:</strong> {{$status[$task->status]}}<br/>
        <strong>Data Zakończenia:</strong> {{date("Y-m-d", strtotime($task->end))}} 
    </div> 
@endsection       