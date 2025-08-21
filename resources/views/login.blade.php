@extends('template')

@section('content')
    <div  id="loginForm">
        @if('errors')
            <div class="error">
                @foreach ($errors AS $er)
                   {{$er}}<br/>
                @endforeach
            </div>     
        @endif
        @if ($type=="login")
           <h3>Zaloguj się</h3>
        @else
           <h3>Rejestracja</h3>
        @endif  
        <br/>
        <form method="POST" action="">
            @csrf
        @if ($type=="register")
            <div class="form-group">
                <label>Nazwa Użytkownika</label>
                <input type="text" name="name" class="form-control" value="{{$fields['name']}}" >    
            </div>        
        @endif

        <div class="form-group">
            <label>Login</label>
            <input type="text" name="email" class="form-control" value="{{$fields['email']}}" >    
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control"  value="{{$fields['password']}}">
        </div>
 
        @if ($type=="register")
            <div class="form-group">
                <label>Repeat Password</label>
                <input type="password" name="password2" class="form-control" value="{{$fields['password2']}}">
            </div> 
            <div class="form-group">
                <a href="{{url('/')}}" class= "btn btn-warning" >Zaloguj się</a> 
           </div>         
        @else 
           <div class="form-group">
                Nie masz konta, zarejestruj się <a href="{{url('/register')}}" class= "btn btn-warning" >Zarejestruj się</a> 
           </div>
        @endif
  
        <button type="submit" class="btn btn-primary">
            @if ($type=="login")
                Zaloguj się
            @else
                Zarejestruj się
            @endif
        </button>
        </form>
    </div>    
@endsection('content')