@extends('admin.layouts.default')
@section('title', 'Result')
@section('content')
<style>
.label {
    font-size: 10px;
    margin: 5px;
}

.label-success {
    background-color: green;
    color: white;
    padding: 5px;
    border-radius: 5px;
}

.label-warning {
    background-color: #ffcc00;
    color: black;
    padding: 5px;
    border-radius: 5px;
}
.circle{
    height:10px;
    width:10px;
    border-radius:50%;
}
</style>
<div class="main-panel">
    <div class="content-wrapper">
      
      <div class="row">
        <div class="col-md-12 grid-margin">
          <div class="d-flex justify-content-between flex-wrap">
            <div class="d-flex align-items-end flex-wrap">
              <div class="mr-md-3 mr-xl-5">
                <h2>Result</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Result</p>
                  </div>  
              </div>
              
            </div>
            <div class="d-flex justify-content-between align-items-end flex-wrap">
              
            </div>
          </div>
        </div>
      </div>
      
      @if(old('success'))
        <div class="alert alert-success">{{old('success')}}</div>
      @endif
      @if(old('error'))
        <div class="alert alert-danger">{{old('error')}}</div>
      @endif
      <div class="row">
        
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-0">
              <div class="table-responsive">
              <table class="table">
                            <tr>
                                <th>Period</th>
                                <th>Game</th>
                                <th>Price</th>
                                <th>Number</th>
                                <th>Color</th>
                                <th>Total Bet</th>
                                <th>Total Win</th>
                                <th>Profit/Loss</th>
                            </tr>
                            @foreach ($result as $item)
                            <tr>
                                <td>
                                    {{date('Ymd', strtotime($item->slot->start))}}{{$item->slot?$item->slot->period:''}}

                                    </td>
                                    <td>{{$item->game->game_name}}</td>
                                <td>{{$item->price}}</td>
                                <td>
                                    {{$item->number}}
                                    @if($item->fk_user_id)
                                    <label class="label label-success">Menually</label>
                                    @else
                                    <label class="label label-warning">Auto</label>
                                    @endif
                                </td>
                                <td>
                                    @if($item->color == $item->color2)
                                    <div class="circle" style="background:{{$item->color}}"></div>
                                    @else
                                    <div class="row">
                                        <div class="circle" style="background:{{$item->color=='violet'?'#6739b6':$item->color}}"></div>
                                        <div class="circle" style="background:{{$item->color2=='violet'?'#6739b6':$item->color2}}"></div>
                                    </div>
                                    @endif
                                </td>
                                <td>{{$item->totalBet}}</td>
                                <td>{{$item->totalWin}}</td>
                                <td>{{$item->totalBet - $item->totalWin}}</td>
                            </tr>
                            @endforeach
                        </table>
                        {{ $result->links('pagination::bootstrap-4') }}
              
            </div>
          </div>
        </div>
      </div>
   
    
    </div>
    
  </div>
@endsection