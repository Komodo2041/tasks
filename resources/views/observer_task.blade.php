@extends('template')

@section('content')
    <div class="row container">
        <a href="{{url('/tasks')}}" class="btn btn-primary ">Taski</a>
        <a href="{{url('/logout')}}" class="btn btn-info ">Wyloguj</a>
    </div>
    <div  id="TaskForm">
        <h3>{{$task->title}}</h3>
        <form method="POST" action="">
            @csrf
            <div class="form-group">
                <label>Obserwatorzy</label>
                <select class="form-control" name="obs[]" multiple style="min-height:100px;">
                    @foreach ($users as $user)
                       <option value="{{$user->id}}"
                         @if (in_array($user->id, $obs)) selected @endif >
                        {{$user->name}}
                    </option>
                    @endforeach
                </select>      
            </div>  
           <button type="submit" class="btn btn-primary">
                Zmień
            </button>              
        </form>    
 

    </div> 
@endsection       