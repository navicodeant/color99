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
                <h2>Change Master password</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Setting</p>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Master Password</p>
                  </div>  
              </div>
              
            </div>
            <div class="d-flex justify-content-between align-items-end flex-wrap">
              
            </div>
          </div>
        </div>
      </div>
      
      <div class="row ">
        <div class="col-md-6 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-3">
              @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif
              <form action="{{route('masterpassword')}}" method="POST">
                @csrf
                <div class="form-group">
                  <label></label>
                  <input type="password" value="" name="old" class="form-control" placeholder="Enter Old Password" />
                  @error('old')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
                <div class="form-group">
                  <label></label>
                  <input type="password" value="" name="new" class="form-control" placeholder="Enter New Password" />
                  @error('new')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
                <div class="form-group">
                  <label></label>
                  <input type="password" value="" name="confirm" class="form-control" placeholder="Enter Confirm Password" />
                  @error('confirm')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
                
                <div class="form-group">
                  <button class="btn btn-primary btn-block">Save</button>
                </div>
              </form> 
            </div>
          </div>
        </div>
     
      </div>
    </div>
  </div>
@endsection