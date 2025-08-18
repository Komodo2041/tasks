<div>
         <h4>Taski</h4>
        <form action=""  class="form-inline" method="post" wire:submit.prevent="save">
            <div class="form-group mx-sm-3 mb-2">
                Nazwa: <input type="text"  wire:model="name" value="{{$name}}" class="form-control inline" />
            </div>
            <div class="form-group mx-sm-3 mb-2">
                Status:
                <select wire:model="stat" value="{{$stat}}" class="form-control inline">
                    <option value="">-</option>
                    @foreach ($status AS $key => $value)
                        <option value="{{$key}}" @if ($stat == $key) @endif>{{$value}}</option>
                    @endforeach
                </select>    
            </div>
            <button class="btn btn-info" wire:click="resetcomp" >Reset</button>  
            <div  class="form-group mx-sm-3 mb-2">
                <input type="submit" name="submit" value="Szukaj" class="btn btn-primary" />  
            </div>
             
         </form>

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
                        <a href="{{url('/delete', [$task->id]) }}" class="deleteTask" onclick="deleteTask();"><i class="fa fa-times" aria-hidden="true"  title="delete"></i></a>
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
                <li class="page-item @if ($i == $pagination['actPage']) active @endif "><a href="#" wire:click="changePag({{$i}})"  >{{$i}}</a></li>
            @endfor
        </ul>  
</div>
