@extends('template')

@section('content')
    @if ($msg)
        <div class="row">
            @foreach ($msg AS $key => $value)
                @if ($key == "error")
                    <div class="alert alert-success" role="alert">
                        {{$value}}
                    </div>
                @endif  
                @if ($key == "info")  
                    <div class="alert alert-danger" role="alert">
                        {{$value}}
                    </div>
                @endif    
            @endforeach
        </div>    
    @endif 

    <div class="row">
        <a href="{{url('/logout')}}" class="btn btn-info">Wyloguj</a>
    </div>
    <div class="row">
        <h4>Taski</h4>
        <table class="table">
            <tr>
                <th>Tytuł</th>
                <th>Status</th>
                <th>Data</th>
                <th>Opcje</th>
            </tr>
            @forelse ($tasks AS $task)
            <tr>
                <td>{{$task->title}}</td>
                <td>{{$status[$task->status]}}</td>
                <td>{{date("Y-m-d", strtotime($task->end))}}</td>
                <td>
                    <a href="{{url('/showtask', [$task->id]) }}"><i class="fa fa-object-group" title="show" aria-hidden="true"></i></a>
                    @if ($task->user_id == $authId)
                        <a href="{{url('/edittask', [$task->id]) }}"><i class="fa fa-edit" title="edit" aria-hidden="true"></i></a>
                        <a href="{{url('/observertask', [$task->id]) }}"><i class="fa fa-group" title="obserwatorzy" aria-hidden="true"></i></a>
                        <a href="{{url('/delete', [$task->id]) }}" class="deleteTask"><i class="fa fa-times" aria-hidden="true"  title="delete"></i></a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Brak Tasków</td>
            </tr>    
            @endforelse 
        </table>

        <ul class="pagination">
            @for ($i = 1; $i <= $pagination['total']; $i++)
                <li class="page-item @if ($i == $pagination['actPage']) active @endif "><a href="{{url('/tasks/?page='.$i)}}"  >{{$i}}</a></li>
            @endfor
        </ul>    

        <div class="row">
            <a href="{{url('/addtask')}}" class="btn btn-primary">Dodaj Task</a>
        </div>
    </div> 
@endsection('content')