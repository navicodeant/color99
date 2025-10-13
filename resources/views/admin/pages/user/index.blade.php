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
                <h2>Users</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Users</p>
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
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <tr>
                    <th>Verify</th>
                    <th>C. ID</th>
                    <th>Ref. By</th>
                    <th>Name</th>
                    <th>Mobile Number</th>
                    <th>Balance</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                  @foreach ($get as $item)
                    <tr>
                      <td>
                        @if($item->mobile_verified_at != null)
                        <a href="{{route('user.edit', ['id'=>$item->id, 'status'=>'0'])}}" class="btn btn-sm btn-success"><spam><i class="mdi mdi-check"></i></spam></a>
                        @else
                        <a href="{{route('user.edit', ['id'=>$item->id, 'status'=>'1'])}}" class="btn btn-sm btn-danger"><i class="mdi mdi-close"></i></a>
                        @endif
                      </td>
                      <td>{{$item->user_id}}</td>
                      <td>
                        @if($item->referralBy)
                        <a href="{{route('user.index', ['referral'=>$item->referralBy->user->id])}}">
                          <p>{{$item->referralBy?$item->referralBy->user->name:'--'}}</p>
                          <p><small>{{$item->referralBy?$item->referralBy->user->mobile:'--'}}</small>
                        </a>
                        @else
                        --
                          <!-- <button type="button" data-url="{{ route('user.update', 'id') }}" class="btn referral btn-xs btn-info" user-id="{{ $item->id }}" data-toggle="modal" data-target="#referralModel">
                            Add Referral
                          </button> -->
                        @endif
                      </td>
                      <td>{{$item->name}}</td>
                      <td>{{$item->mobile}}</td>
                      <td>{{$item->balance($item->id)['balance']}}</td>
                      <td>{{Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a')}}</td>
                      <td style="display:flex;">
                      <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Actions
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="max-height: 280px;overflow-y: auto;">
                        @if($item->is_active == "1")
                        <a href="{{route('user.status', [$item->id, '0'])}}" class="dropdown-item">Active</a>
                        @else
                        <a href="{{route('user.status', [$item->id, '1'])}}" class="dropdown-item">Deactive</a>
                        @endif
                        <a href="{{route('userHarf', [$item->id])}}" class="dropdown-item">Harup Game Show</a>
                        <a href="{{ route('user.show', $item->id) }}" class="dropdown-item">Diamond Win Bet</a>
                        <a href="{{ route('matkaGameHistory', $item->id) }}" class="dropdown-item">Delhi Bet</a>
                        <a href="{{ route('wallet.edit', $item->id) }}" class="dropdown-item">Wallet History</a>
                        <a class="dropdown-item chnagePassword" user-id="{{ $item->id }}" data-toggle="modal" data-target="#exampleModal" style="padding-bottom: 100px!important;">
                          Change Password
                        </a>
                        </div>
                      </div>
                        <!-- @if($item->is_active == "1")
                        &nbsp;<a href="{{route('user.status', [$item->id, '0'])}}" class="btn left btn-success btn-sm"><i class="mdi mdi-check"></i></a>
                        @else
                        &nbsp;<a href="{{route('user.status', [$item->id, '1'])}}" class="btn left btn-danger btn-sm"><i class="mdi mdi-close"></i></a>
                        @endif -->
                        <!-- &nbsp;<a href="{{route('userHarf', [$item->id])}}" class="btn left btn-dark btn-sm"><i class="mdi mdi-circle"></i></a> -->
                        <!-- &nbsp;<a href="{{ route('user.show', $item->id) }}" class="btn left btn-info btn-sm ml-2">DW Bet</a> -->
                        <!-- &nbsp;<a href="{{ route('matkaGameHistory', $item->id) }}" class="btn left btn-primary btn-sm ml-2">Delhi Bet</a> -->
                        <!-- &nbsp;<a href="{{ route('wallet.edit', $item->id) }}" class="btn left btn-dark  btn-sm ml-2">Wallet</a> -->
                          <!-- Button trigger modal -->
                        <!-- &nbsp;<button type="button" class="btn btn-primary  btn-sm ml-2 chnagePassword" user-id="{{ $item->id }}" data-toggle="modal" data-target="#exampleModal">
                          <i class="mdi mdi-key"></i>
                        </button> -->
                        &nbsp;
                        <form class="left" method="POST" action="{{ route('user.destroy', $item->id) }}" onsubmit="return confirm('are you sure you want to delete?')">
                          @method('delete')
                          @csrf
                          &nbsp;<button class="btn btn-danger btn-sm ml-2"><i class="mdi mdi-delete"></i></button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </table> 
              </div>
              {{ $get->appends(['search' => \Request::get('search')])->links() }}
            </div>
          </div>
        </div>
      </div>
   
    
    </div>
    
  </div>



@endsection

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Change user password</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{ route('userpassword') }}" method="POST">
          @csrf
          <input type="hidden" name="user_id" value="" class="userid">

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label for="">Password</label>
                <input type="password" class="form-control" autofocus name="password">
              </div>
            </div>
            <div class="col-md-12 text-center">
                <button type="submit" class="btn btn-sm btn-primary">Submit</button>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

@section('script')
  <script>
    $( document ).ready(function() {
      $('.chnagePassword').click(function() {
        var id = $(this).attr('user-id');
        $('.userid').val(id);
      });
  });
  </script>

@endsection

