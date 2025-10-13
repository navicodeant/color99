@extends('admin.layouts.default')
@section('title', 'Wallet')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
      
      <div class="row">
        <div class="col-md-12 grid-margin">
          <div class="d-flex justify-content-between flex-wrap">
            <div class="d-flex align-items-end flex-wrap">
              <div class="mr-md-3 mr-xl-5">
                <h2>Wallet</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Wallet</p>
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
                @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif
              <form>
                <div class="row">
                  <div class="col-md-3 form-group">
                    <input type="search" name="search" class="form-control" placeholder="Search Mobile, Name">
                  </div>
                  
                  <div class="col-md-1">
                    <button class="btn btn-primary"><i class="mdi mdi-magnify menu-icon"></i></button>
                  </div>
                </div>
              </form>
              <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    <h4>Debit Money</h4>
                    <form action="{{route('transection.store')}}" method="POST">
                        @csrf
                        <input type="hidden" value="" name="type" id="type">
                        <input type="hidden" value="" name="id" id="type">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="amount" placeholder="Enter Amount" />
                            </div>
                            <div class="col-md-3 method">
                              <select class="form-control" name="method">
                                <option>Other</option>
                                <option>PhonePe</option>
                                <option>Google Pay</option>
                                <option>Paytm</option>
                                <option>Airtal Money</option>
                                <option>Free Recharge</option>
                                <option>Upi</option>
                              </select>
                            </div>
                            <div class="col-md-3">
                                <input type="password" class="form-control" name="password" placeholder="Enter Wallet Password" />
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-info">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table">
                  <tr>
                    <th>Name</th>
                    <th>Mobile Number</th>
                    <th>Balance</th>
                    <th>Action</th>
                  </tr>
                  @foreach ($user as $item)
                      <tr>
                          <td>{{$item->name}}</td>
                          <td>{{$item->mobile}}</td>
                          <td>{{$item->balance($item->id)['balance']}}</td>
                          <td>
                              <button class="btn btn-primary action left btn-sm" user-id="{{$item->id}}" data-type="cr" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                                  Add Money
                              </button>
                          <button class="btn btn-danger action left btn-sm" user-id="{{$item->id}}" data-type="dr" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                                  Debit Money
                              </button>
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
@section('script')
    <script>
      $(".method").hide();
        $('.action').click(function(){
            var type = $(this).attr('data-type');
            var message = "";
            if(type == 'cr')
            {
              $(".method").show();
                message = 'Credit Money';
            }else{
                message = 'Debit Money';
            }
            $('input[name="type"]').val(type);
            $('input[name="id"]').val($(this).attr('user-id'));
            $('#collapseExample h4').html(message);
        });
    </script>
@endsection