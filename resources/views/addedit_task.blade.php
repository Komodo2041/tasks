@extends('template')

@section('content')
    <div class="row container">
        <a href="{{url('/tasks')}}" class="btn btn-primary ">Taski</a>
        <a href="{{url('/logout')}}" class="btn btn-info ">Wyloguj</a>
    </div>
    <div  id="TaskForm">
        @if('errors')
            <div class="error">
                @foreach ($errors AS $er)
                   {{$er}}<br/>
                @endforeach
            </div>     
        @endif
        @if ($type=="add")
           <h3>Dodaj Task</h3>
        @else
           <h3>Edytuj Task</h3>
        @endif  
        <br/>
        <form method="POST" action="">
            @csrf
            <div class="form-group">
                <label>Tytuł</label>
                <input type="text" name="title" class="form-control" value="{{$task['title']}}" >    
            </div>  
            <div class="form-group">
                <label>Opis</label>
                <textarea name="body" class="form-control" >{{$task['body']}}</textarea>  
            </div>  
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" style="width:200px;">
                    @foreach ($status AS $key => $value)
                        <option value="{{$key}}" @if ($task['status'] == $key) @endif>{{$value}}</option>
                    @endforeach
                </select>    
            </div>
            <div class="form-group">
                <label>Data zakończenia</label>
                <input type="text" name="end" class="form-control" id="datepicker" value="{{$task['end']}}" style="width:200px;" >    
            </div>                
           <button type="submit" class="btn btn-primary">
                @if ($type=="add")
                    Dodaj
                @else
                    Edytuj
                @endif
            </button>           
        </form>
    </div>
@endsection          