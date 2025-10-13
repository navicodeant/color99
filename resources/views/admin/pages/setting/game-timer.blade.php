@extends('admin.layouts.default')
@section('title', 'Game Timer')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
      
      <div class="row">
        <div class="col-md-12 grid-margin">
          <div class="d-flex justify-content-between flex-wrap">
            <div class="d-flex align-items-end flex-wrap">
              <div class="mr-md-3 mr-xl-5">
                <h2>Game Timer</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Setting</p>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Game Timer</p>
                  </div>  
              </div>
              
            </div>
            <div class="d-flex justify-content-between align-items-end flex-wrap">
                @if($data['active']>0)
                  <a href="{{route('game-timer.create',['type'=>'0'])}}" class="btn btn-danger">Close All</a>
                @endif
                @if($data['deactive']>0)
                  <a href="{{route('game-timer.create',['type'=>'1'])}}" class="btn btn-success">Open All</a>
                @endif
            </div>
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-5 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-3">
              @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif
            <form action="{{route('game-timer.store')}}" method="POST">
              @csrf
              <input type="hidden" value="{{$data['edit'] ? $data['edit']->id:'' }}" name="id" />
                <div class="form-group">
                  <label>Game Name</label>
                  <select class="form-control" name="fk_game_name_id">
                      <option value="">Choose Game Name</option>
                      @foreach ($data['name'] as $item)
                        <option {{$data['edit'] && $data['edit']->fk_game_name_id == $item->id ? 'selected' : '' }} value="{{$item->id}}">{{$item->name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-group">
                    <label>Start Time</label>
                    <input type="time" value="{{$data['edit'] ? $data['edit']->start_time:'' }}" class="form-control" name="start_time" />
                  </div>
                <div class="form-group">
                    <label>End Time</label>
                    <input type="time" class="form-control" name="end_time" value="{{$data['edit'] ? $data['edit']->end_time:'' }}" />
                </div>
                <div class="form-group">
                    <label>Result Time</label>
                    <input type="time" class="form-control" name="result_time" value="{{$data['edit'] ? $data['edit']->result_time:'' }}" />
                </div>
                <div class="form-group">
                    <label>Max Amount</label>
                    <input type="tel" class="form-control" name="max_amount" value="{{$data['edit'] ? $data['edit']->max_amount:'' }}" />
                  </div>
                  <div class="form-group">
                    <label>Max Amount Time</label>
                    <input type="time" class="form-control" name="max_amount_time" value="{{$data['edit'] ? $data['edit']->max_amount_time:'' }}" />
                </div>
                
                <div class="form-group">
                  <button class="btn btn-primary btn-block">Save</button>
                </div>
              </form> 
            </div>
          </div>
        </div>
        <div class="col-md-7 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-0">
              <div class="table-responsive">
             <table class="table">
               <tr>
                 <th>Name</th>
                 <th>Result</th>
                 <th>Max Amount</th>
                 <th>Max Amount Time</th>
                 <th>Action</th>
               </tr>
               
               @foreach($data['timer'] as $d)
               
                <tr>
                  <td>{{$d->name?$d->name->name:''}}<br><small>{{Carbon\Carbon::parse($d->start_time)->format('h:i a')}} - {{Carbon\Carbon::parse($d->end_time)->format('h:i a')}}</small></td>
                  
                  <td>{{Carbon\Carbon::parse($d->result_time)->format('h:i a')}}</td>
                  <td>{{$d->max_amount}}</td>
                  <td>{{Carbon\Carbon::parse($d->max_amount_time)->format('h:i a')}}</td>
                  <td>
                    <a href="{{route('game-timer.edit', [$d->id, 'status'=>$d->status == '1'?'0':'1'])}}" class="btn {{$d->status == '1'?'btn-success':'btn-danger'}} btn-sm left">{{$d->status == '1'?'ON':'OFF'}}</a>
                    <a href="{{route('game-timer.index', ['id'=>$d->id])}}" class="btn btn-info btn-sm left"><i class="mdi mdi-pen menu-icon"></i></a>
                    
                    <form method="POST" action="{{route('game-timer.destroy', $d->id)}}">
                      @csrf
                        <input type="hidden" value="delete" name="_method"/>
                        <button class="btn btn-danger btn-sm left"><i class="mdi mdi-delete menu-icon"></i></button>
                      </form>
                  </td>
                </tr>
               @endforeach
             </table> 
              </div>
            </div>
          </div>
        </div>
      </div>
   
    
    </div>
    
  </div>
@endsection