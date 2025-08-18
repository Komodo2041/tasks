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
        
         @livewire('searcher', ['tasks' => $tasks, 'status' => $status, 'authId' => $authId, 'pagination' => $pagination]);
        <div class="row">
            <a href="{{url('/addtask')}}" class="btn btn-primary">Dodaj Task</a>
        </div>
    </div> 
@endsection('content')