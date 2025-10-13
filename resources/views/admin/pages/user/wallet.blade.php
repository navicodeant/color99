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
                            @if (old('success'))
                                <div class="alert alert-success">{{ old('success') }}</div>
                            @endif
                            @if (old('error'))
                                <div class="alert alert-danger">{{ old('error') }}</div>
                            @endif
                            <form>
                                <div class="row">

                                    <div class="col-md-3 form-group">
                                        <select class="form-control" name="type">
                                            <option value="">Choose Type</option>
                                            <option {{ \Request::get('type') == 'debit' ? 'selected' : '' }} value="debit">Dr
                                            </option>
                                            <option {{ \Request::get('type') == 'credit' ? 'selected' : '' }} value="credit">Cr
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <select class="form-control" name="transection">
                                            <option value="">Transection</option>
                                            <option {{ \Request::get('transection') == 'add_money' ? 'selected' : '' }}
                                                value="add_money">Add Money</option>
                                            <option {{ \Request::get('transection') == 'withdraw' ? 'selected' : '' }}
                                                value="withdraw">Withdraw</option>
                                            <option {{ \Request::get('transection') == 'game_play' ? 'selected' : '' }}
                                                value="game_play">Game Play</option>
                                            <option {{ \Request::get('transection') == 'win' ? 'selected' : '' }}
                                                value="win">Winner</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <input type="date" name="date" class="form-control"
                                            placeholder="Search Mobile, Name" value="{{ \Request::get('date') }}">
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-primary"><i class="mdi mdi-magnify menu-icon"></i></button>
                                    </div>
                                    <div class="col-md-2">
                                        <a class="btn btn-success" href="{{ route('transection') }}">Credit/Debit Money</a>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table class="table">
                                    <tr>
                                        <th>#Tran.ID</th>
                                        <th>Description</th>
                                        <th>Payment By</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                    @foreach ($get as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>
                                                @if ($item->type == 'withdraw')
                                                    Withdraw
                                                @endif
                                                @if ($item->type == 'add_money')
                                                    Add Money
                                                @endif
                                                @if ($item->type == 'game_play')
                                                    Play Game
                                                @endif
                                                @if ($item->type == 'debit')
                                                    Debit
                                                @endif
                                                @if ($item->type == 'win')
                                                    Winner
                                                @endif
                                                @if ($item->type == 'lucky7')
                                                    Lucky7
                                                @endif
                                                @if ($item->type == 'harf')
                                                    Harf
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->type == 'lucky7')
                                                    Lucky7
                                                @endif
                                                @if ($item->game_use == 'dm' && $item->type != 'harf' && $item->type != 'lucky7')
                                                    Diamond Win
                                                @endif
                                                @if ($item->game_use == 'delhi')
                                                    Delhi
                                                @endif
                                                @if ($item->type == 'harf')
                                                    Harf
                                                @endif
                                            </td>
                                            <td>{{ $item->transection }}</td>
                                            <td>{{ $item->amount }}</td>
                                            <td>{{ Carbon\Carbon::parse($item->created_at)->format('M d, Y h:i a') }}</td>
                                            <td>
                                                @if ($item->transection == 'debit')
                                                    <a href="{{ route('calculateWallet', $item->id) }}"
                                                        class="btn btn-primary btn-sm">Calculate</a>
                                                @endif
                                                {{-- @if ($item->game_use == 'delhi' && $item->transection == 'debit')
                          <a href="{{route('cancelBet', $item->id)}}" onClick="return confirm('are you sure you want to cancel bet')" class="btn btn-danger btn-sm">Cancel Bet</a>
                        @endif --}}
                                                @if ($item->status == 'process')
                                                    <a href="{{ route('wallet.show', $item->id) }}"
                                                        class="btn btn-primary btn-sm"><i
                                                            class="mdi mdi-check menu-icon"></i></a>
                                                @endif
                                            </td>
                                            <td></td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                            {{ $get->appends(['search' => \Request::get('search'), 'type' => \Request::get('type'), 'date' => \Request::get('date'), 'transection' => \Request::get('transection')])->links() }}
                        </div>
                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection
