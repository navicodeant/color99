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
              @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif
              <form method="GET">
                @csrf
                <div class="row">
                  <div class="col-md-4">
                      
                  <div class="form-group">
                    <select name="name" id="" value="{{\Request::get('name')}}" class="form-control">
                      <option value="">Choose Game Name</option>
                      @foreach($game as $g)
                        <option  value="{{ $g->id ?? '' }}">{{ $g->name ?? '' }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <input type="date" class="form-control" name="date">
                      </div>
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
            @foreach($data as $c)
            
                <div class="row" style="background: white;padding: 10px;">
                    <div class="col-md-6 text-success">{{$c['start']}}</div>
                    <div class="col-md-6 text-right text-danger" style="font-weight:bold">
                    {{$c['result']?$c['result']['fk_number_id']:'--'}}
                  </div>
                </div>
                @if($c->totalDeleted>0)
                  <div class="text-right">
                    <a href="{{route('restoreBetting', ['user_id'=>$id, 'schedule'=>$c->id])}}" class="btn btn-success">{{$c->totalDeleted}} Bet Restore</a>
                  </div>
                @endif
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th>Time</th>
                            <th>Amount</th>
                            <th>Number</th>
                        </tr>
                        @php
                        $total = 0;
                        @endphp
                        @foreach($c->betting as $d)
                        @php
                          $total = $total+(float)$d['amount'];
                        @endphp
                            <tr class="{{$d->deleted_at?'table-danger':''}}">
                                <td>{{$d['bidding_time']}}</td>
                                <td>{{$d['amount']}}</td>
                                <td>{{$d['fk_number_id']}}<small> ({{$d['type']}})</small></td>
                            </tr>
                        @endforeach
                        <tr>
                          <td>total</td>
                          <td>{{$total}}</td>
                        </tr>
                        
                    </table>
                </div>
                        
            @endforeach
              <!-- <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <thead>
                    <th>#</th>
                    <th>Game</th>
                    <th>Type</th>
                    <th>Number</th>
                    <th>Amount</th>
                    <th>Date/Time</th>
                    <th>Status</th>
                  </thead>
                  <tbody>
                    @foreach($data as $key => $u)  
                      <tr>
                        <td>{{$u->start}}</td>
                        <td></td>
                      <tr>
                    @endforeach
                  </tbody>
                </table>
              </div> -->

            </div>
          </div>
        </div>
     
      </div>
    </div>
  </div>
@endsection