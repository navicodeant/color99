@extends('admin.layouts.default')
@section('title', 'Add Money')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
      
      <div class="row">
        <div class="col-md-12 grid-margin">
          <div class="d-flex justify-content-between flex-wrap">
            <div class="d-flex align-items-end flex-wrap">
              <div class="mr-md-3 mr-xl-5">
                <h2>Add Money</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Add Money</p>
                  </div>  
              </div>
              
            </div>
            <div class="d-flex justify-content-between align-items-end flex-wrap">
              
              {{-- <button class="btn btn-primary mt-2 mt-xl-0">Today Jantari</button> --}}
            </div>
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-2">
              <form>
                <div class="row">
                  <div class="col-md-3 form-group">
                    <input type="search" name="name" class="form-control" placeholder="Search Mobile, Name">
                  </div>
                  <div class="col-md-1">
                    <button class="btn btn-primary"><i class="mdi mdi-magnify menu-icon"></i></button>
                  </div>
                  <div class="col-md-6"></div>
                  <div class="col-md-2">
                    <a class="btn btn-success" href="{{route('transection')}}">Credit/Debit Money</a>
                  </div>
                </div>
              </form>
              @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <tr>
                    <th>C.No</th>
                    <th>Name</th>
                    <th>Mobile Number</th>
                    <th>Transection No</th>
                    <th>Amount</th>
                    <th>Added By</th>
                    <th>Last Balance</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                  @foreach($get as $g)
                  @if($g->user)
                    <tr>
                      <td>{{$g->user?$g->user->user_id:''}}</td>
                      <td>{{$g->user->name}}</td>
                      <td>{{$g->user->mobile}}</td>
                      <td>
                        @if($g->payment_by == "upi")
                          {{$g->payment_status}}
                        @else
                        {{$g->number}}
                        @endif
                      </td>
                      <td>{{$g->amount}}</td>
                      <td style="text-transform: capitalize">{{$g->payment_by}}</td>
                    <td>{{$g->balance($g->user->id)['balance']}}</td>
                      <td>{{Carbon\Carbon::parse($g->created_at)->format('d/m/Y h:i a')}}</td>
                      <td>

                        @if($g->status == "process")
                          <a href="{{route('money.edit', $g->id)}}" class="btn btn-success left btn-sm"><i class="mdi menu-icon mdi-checkbox-marked-circle"></i></a>
                            @endif
                            <form method="POST" action="{{route('money.destroy', $g->id)}}">
                              @csrf
                                <input type="hidden" value="delete" name="_method"/>
                                <button class="btn btn-danger btn-sm left"><i class="mdi mdi-delete menu-icon"></i></button>
                            </form>
                      </td>
                    </tr>
                    @endif
                  @endforeach
                </table> 
              </div>
              {{ $get->appends(['name' => \Request::get('name')])->links() }}
            </div>
          </div>
        </div>
      </div>
   
    
    </div>
    
  </div>
@endsection