@extends('admin.layouts.default')
@section('title', 'Jantari')
@section('content')
<div class="main-panel">
    <div class="content-wrapper custom-wraper">
      <div class="row">
        <div class="col-md-12 grid-margin-1 stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-2">
              <form>
              <div class="row">
                  <div class="col-md-4">
                    <select class="form-control" name="game">
                      <option value="">Choose Game</option>
                      @foreach($data['game'] as $item)
                        @if($item->name)
                          <option {{$item->id == Request::get('game')?"selected":""}} value="{{$item->id}}">{{$item->name->name}}</option>
                        @endif
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-3">
                  <input type="date" name="date" value="{{Request::get('date')?Request::get('date'):date('Y-m-d')}}" class="form-control">
                  </div>
                  {{-- <div class="col-md-2">
                    <select class="form-control">
                      <option>Max Bet</option>
                    </select>
                  </div>
                  <div class="col-md-2">
                    <select class="form-control">
                      <option>Min Bet</option>
                    </select>
                  </div>
                  <div class="col-md-1">
                    <input type="tel" class="form-control" placeholder="Amount"/>
                  </div> --}}
                  <div class="col-md-4">
                    <select class="form-control" name="user">
                      <option value="">User</option>
                      @foreach ($data['user'] as $item)
                        <option {{$item->id == \Request::get('user')?"selected":""}} value="{{$item->id}}">{{$item->name}}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-1">
                    <button class="btn btn-primary"><i class="mdi mdi-magnify menu-icon"></i></button>
                  </div>
              </div>
            </form>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 grid-margin-1 stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-2">
              <div class="row">
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-6">
                      <h4 class="p-2">Jodi</h4>
                    </div>
                    <div class="col-md-6 text-right">
                      <h5 class="p-2">Total : {{$data['jodi']->sum('total')}}</h5>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered custom">
                        @foreach($data['jodi_set'] as $j)
                          <tr>
                            @foreach($j as $item)
                              <td><span>{{$item->number<10?'0'.$item->number:$item->number}}</span>{{$item->total?$item->total:'0'}}</td>
                            @endforeach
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
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-2">
              <div class="row">
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-6">
                      <h4 class="p-2">Andar</h4>
                    </div>
                    <div class="col-md-6 text-right">
                      <h5 class="p-2">Total : {{$data['andar']->sum('total')}}</h5>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered custom">
                        <tr>
                          @foreach($data['andar'] as $item)
                            <td><span>{{$item->number}}</span>{{$item->total?$item->total:'0'}}</td>
                          @endforeach
                        </tr>
                    </table>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <h4 class="p-2">Bahar</h4>
                    </div>
                    <div class="col-md-6 text-right">
                      <h5 class="p-2">Total : {{$data['bahar']->sum('total')}}</h5>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered custom">
                        <tr>
                          @foreach($data['bahar'] as $item)
                            <td><span>{{$item->number}}</span>{{$item->total?$item->total:'0'}}</td>
                          @endforeach
                        </tr>
                    </table>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection