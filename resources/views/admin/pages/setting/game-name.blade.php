@extends('admin.layouts.default')
@section('title', 'Game Name')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
      
      <div class="row">
        <div class="col-md-12 grid-margin">
          <div class="d-flex justify-content-between flex-wrap">
            <div class="d-flex align-items-end flex-wrap">
              <div class="mr-md-3 mr-xl-5">
                <h2>Game Name</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Setting</p>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Game Name</p>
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
              <form action="{{route('game-name.store')}}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{$game ? $game->id : ''}}" />
                <div class="form-group">
                  <label>Name</label>
                  <input type="text" value="{{$game ? $game->name : ''}}" autofocus="true" name="name" class="form-control" placeholder="Enter Game Name" />
                </div>
                <div class="form-group">
                  <label>Name in Hindi</label>
                  <input type="text" value="{{$game ? $game->name_hi : ''}}" autofocus="true" name="name_hi" class="form-control" placeholder="Enter Game Name hindi" />
                </div>
                <div class="form-group">
                  <label>Name in Punjabi</label>
                  <input type="text" value="{{$game ? $game->name_pu : ''}}" autofocus="true" name="name_pu" class="form-control" placeholder="Enter Game Name punjabi" />
                </div>

                <div class="form-group">
                  <label>Short Name</label>
                  <input type="text" value="{{$game ? $game->short_name : ''}}" autofocus="true" name="short_name" class="form-control" placeholder="Enter Short Name" />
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
             <table class="table table-bordered table-hover">
               <tr>
                 <th>Name</th>
                 <th>Action</th>
               </tr>
               @foreach ($get as $item)
                  <tr>
                    <td>
                      <p>{{$item->name}} ({{$item->short_name}})</p>
                      <p>{{$item->name_hi}}</p>
                      <p>{{$item->name_pu}}</p>
                    </td>
                    <td>
                      <a href="{{route('game-name.index', ['id'=>$item->id])}}" class="btn btn-info btn-sm left"><i class="mdi mdi-pen menu-icon"></i></a>
                    <form method="POST" action="{{route('game-name.destroy', $item->id)}}">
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
@endsection