@extends('admin.layouts.default')
@section('title', 'Result')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
      
      <div class="row">
        <div class="col-md-12 grid-margin">
          <div class="d-flex justify-content-between flex-wrap">
            <div class="d-flex align-items-end flex-wrap">
              <div class="mr-md-3 mr-xl-5">
                <h2>Result</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Result</p>
                  </div>  
              </div>
              
            </div>
            <div class="d-flex justify-content-between align-items-end flex-wrap">
              
            </div>
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-3">
              @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif
            <form method="post" action="{{route('matka-result.store')}}">
              @csrf
                <div class="form-group">
                  <select name="game_name" require class="form-control">
                    <option value="">Choose Game</option>
                    @foreach($game as $g)
                      <option value="{{$g->id}}">{{$g->name->name}}</option>
                    @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label>Result</label>
                  <input type="tel" name="number" value="" class="form-control" placeholder="Enter Declared Number" />
                </div>
                
                <div class="form-group">
                  <button class="btn btn-primary btn-block">Save</button>
                </div>
              </form> 
            </div>
          </div>
        </div>
        <div class="col-md-6 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-0">
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <tr>
                    <th>Date</th>
                    <th>Game</th>
                    <th>Number</th>
                    <th>Action</th>
                  </tr>
                  @foreach($result as $r)
                    <tr>
                      <td>
                        {{Carbon\Carbon::parse($r->created_at)->format('d/m/Y')}}
                      </td>
                      <td>{{$r->game?$r->game->name->name:''}}</td>
                      <td>{{$r->fk_number_id<10?'0'.$r->fk_number_id:$r->fk_number_id}}</td>
                      <td>
                      @if($r->is_active == '0')
                        <a href="{{route('matka-result.show', $r->id)}}" class="btn btn-success left btn-sm">Declare</a>
                          <form method="POST" action="{{route('matka-result.destroy', $r->id)}}">
                            @csrf
                              <input type="hidden" value="delete" name="_method"/>
                              <button class="btn btn-danger btn-sm left"><i class="mdi mdi-delete menu-icon"></i></button>
                            </form>
                        @else
                          <a href="{{route('matka-result.restore', $r->id)}}" onclick="confirm('are you sure you want to restore result')" class="btn btn-danger left btn-sm">Restore</a>
                        @endif
                      </td>
                      
                    </tr>
                  @endforeach
                </table> 
              </div>
              {{ $result->links() }}
              
            </div>
          </div>
        </div>
      </div>
   
    
    </div>
    
  </div>
@endsection