@extends('admin.layouts.default')
@section('title', 'Bets')
@section('content')
<div class="main-panel">
    <div class="content-wrapper custom-wraper">
      <div class="row">
        <div class="col-md-12 grid-margin-1 stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-2">
                <form>
                    <div class="row form-group">
                        <div class="col-md-4">
                            <input type="date" class="form-control" name="from" value="{{\Request::get('from')?\Request::get('from'):date('Y-m-d')}}">
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control" name="to" value="{{\Request::get('to')?\Request::get('to'):date('Y-m-d')}}">
                        </div>
                        <div class="col-md-1">
                            <button class="btn btn-primary"><i class="mdi mdi-magnify menu-icon"></i></button>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <tr>
                        <th>Game Name</th>
                        <th>Total Betting</th>
                        <th>Total Winner</th>
                        <th>Profit/Loss</th>
                    </tr>
                    <?php 
                        $totalBet = 0;
                        $totalWin = 0;
                    ?>
                    @foreach ($getGame as $item)
                    <?php 
                        $totalBet = $totalBet+$item->data['total_amount'];
                        $totalWin = $totalWin+$item->data['win_amount'];
                    ?>
                        <tr>
                            <th>{{$item->name->name}}</th>
                            <td>{{$item->data['total_amount']}}</td>
                            <td>{{$item->data['win_amount']}}</td>
                            <td>{{$item->data['total_amount']-$item->data['win_amount']}}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <th>Total</th>
                        <th>{{$totalBet}}</th>
                        <th>{{$totalWin}}</th>
                    </tr>
                    <tr>
                        <th>Total Add Money</th>
                        <th>{{$data['add_money']}}</th>
                        <th>Total Withdraw</th>
                        <th>{{$data['withdraw']}}</th>
                    </tr>
                    <tr>
                        <th>Total P/L (Add Money - Withdraw)</th>
                        <th colspan="2">{{$data['add_money']-$data['withdraw']}}</th>
                    </tr>
                    
                </table>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
@endsection