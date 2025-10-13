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
                <h2>Setting</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Add Setting</p>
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
              <form method="post" action="{{route('banner.store')}}" enctype="multipart/form-data"
              >
              @csrf
              <input type="hidden" value="{{$data->id ?? ''}}" name="id" >              
              
                <div class="form-group">
                  <label>Title</label>
                  <input type="text" value="{{$data->min_amount ?? '' }}" name="min_amount" class="form-control" placeholder="Enter Min Amount" min="0"  />
                  @error('min_amount')
                    <span>{{ $message }}</span>
                  @enderror
                </div>
                
                <div class="form-group">
                  @csrf
                  <label>Image</label>
                  <input type="file" name="text" class="form-control" value="{{$data->text ?? '' }}" placeholder="Enter enter text" min="0"  />
                  @error('text')
                    <span>{{ $message }}</span>
                  @enderror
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
                 <th>Text</th>
                 <th>Action</th>
               </tr>
               @foreach($setting as $g)
                <tr>
                  <td>{{$g->min_amount}}</td>
                  <td>
                    <a href="{{ url('upload/banner', $g->text) }}" target="_blank" class="btn btn-info btn-sm left mb-1">View</a>
                    <form method="POST" action="{{route('setting.destroy', $g->id)}}">
                      @csrf
                        <input type="hidden" value="delete" name="_method"/>
                        <button class="btn btn-danger btn-sm left mb-1"><i class="mdi mdi-delete menu-icon"></i></button>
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