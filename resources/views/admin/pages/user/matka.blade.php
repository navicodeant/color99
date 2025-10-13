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
                <h2>User Detail</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;User</p>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Show Detail</p>
                  </div>  
              </div>
              
            </div>
            <div class="d-flex justify-content-between align-items-end flex-wrap">
              
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-header">
              <h3>Search By Game Name</h3>
            </div>  
            <div class="card-body dashboard-tabs p-3">
             {{--  @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif --}}
              <form method="GET">
                @csrf
                <div class="row">
                  <div class="col-md-4">
                      
                  <div class="form-group">
                    <select name="game" id="" value="{{\Request::get('name')}}" class="form-control">
                      <option value="">Choose Game Name</option>
                      @foreach($game as $g)
                        <option {{\Request::get('game') == $g->id?"selected":''}} value="{{ $g->id ?? '' }}">{{ $g->name->name ?? '' }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <input type="date" value="{{\Request::get('date')?\Request::get('date'):date('Y-m-d')}}" name="date" class="form-control"/>
                </div>
                <div class="col-md-4">  
                  <div class="form-group">
                    <button class="btn btn-primary btn-block">Search</button>
                  </div>
                  </div>
                </div>
              </form> 
  
              </div>
          </div>
        </div>
     
      </div>
      
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-header">
              <h3>Game List</h3>
            </div>  
            <div class="card-body dashboard-tabs p-3">
             
              <div class="table-responsive">
                @foreach($data as $d)
                <h4 class="well" style="background: #f5f5f5;padding:10px;">{{$d->name->name}}</h4>
                @if(count($d->betting)>0)
                  <table class="table">
                    <thead>
                      <th>#</th>
                      <th>Type</th>
                      <th>Number</th>
                      <th>Amount</th>
                      <th>Date</th>
                      <th>Status</th>
                    </thead>
                    <tbody>
                      @foreach($d->betting as $key => $u)  
                        <tr>
                          <td>{{ ++$key }}</td>  
                          <td>
                            @if($u->type == 'j')
                              Jodi
                            @elseif($u->type == 'a')
                              Ander
                            @else 
                              Bahar
                            @endif
                          </td>
                          <td>
                            @if($u->type == 'j')
                              {{ $u->number->number<10?'0'.$u->number->number: $u->number->number }}
                            @elseif($u->type == 'a')
                              {{ $u->number->number ?? '' }}
                            @else 
                              {{ $u->number->number ?? '' }}
                            @endif
                          </td>
                          <td>{{ $u->amount }}</td>
                          <td>{{$u->bidding_time}}</td>
                          <td>
                            @if($u->status == 'win')
                            <span class="text-success">Win</span>
                            @elseif($u->status == "loss")
                            <span class="text-danger">Loss</span>
                            @else
                            <span >--</span>
                            @endif
                          </td>
                        </tr>
                      @endforeach

                    </tbody>
                  </table>
                  @else
                  <table class="table">
                      <tr>
                        <td align="center">No Betting Found</td>
                      </tr>
                  </table>
                  @endif
                @endforeach
              </div>

            </div>
          </div>
        </div>
     
      </div>
    </div>
  </div>
@endsection