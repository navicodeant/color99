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
                <h2>Payment Method</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Payment Method</p>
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
              <form method="post" action="{{route('payment-method.store')}}">
                <div class="form-group">
                  @csrf
                  <label>Name</label>
                  <input type="text" name="name" class="form-control" placeholder="Enter Method Name" />
                </div>
                <div class="form-group">
                  <label>Mobile Number</label>
                  <input type="tel" name="number" class="form-control" placeholder="Enter Mobile Number" />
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
             <table class="table">
               <tr>
                 <th>Name</th>
                 <th>Mobile</th>
                 <th>Action</th>
               </tr>
               @foreach($get as $g)
                <tr>
                  <td>{{$g->name}}</td>
                  <td>{{$g->number}}</td>
                  <td>
                    <form method="POST" action="{{route('payment-method.destroy', $g->id)}}">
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