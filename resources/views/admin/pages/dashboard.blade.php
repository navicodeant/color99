@extends('admin.layouts.default')
@section('title', 'Dashboard')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">

            <div class="row">
                <div class="col-md-12 grid-margin">
                    <div class="d-flex justify-content-between flex-wrap">
                        <div class="d-flex align-items-end flex-wrap">
                            <div class="mr-md-3 mr-xl-5">
                                <h2>Welcome back,</h2>
                                <div class="d-flex">
                                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard</p>
                                </div>
                            </div>

                        </div>
                        <div class="d-flex justify-content-between align-items-end flex-wrap">
                            <form id="dateform">
                                <input type="date" name="date"
                                    value="{{ \Request::get('date') ? \Request::get('date') : date('Y-m-d') }}"
                                    class="form-control" id="date" />
                            </form>
                            <a href="{{ route('jantari.index') }}" class="btn btn-primary mt-2 mt-xl-0">Today Jantari</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body dashboard-tabs p-0">
                            <ul class="nav nav-tabs px-4" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview"
                                        role="tab" aria-controls="overview" aria-selected="true">Overview</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="sales-tab" data-toggle="tab" href="#sales" role="tab"
                                        aria-controls="sales" aria-selected="false">Color Prediction</a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a class="nav-link" id="delhi-tab" data-toggle="tab" href="#delhi" role="tab"
                                        aria-controls="delhi" aria-selected="false">Delhi Game</a>
                                </li> --}}
                            </ul>
                            <div class="tab-content py-0 px-0">
                                <div class="tab-pane fade show active" id="overview" role="tabpanel"
                                    aria-labelledby="overview-tab">
                                    <div class="d-flex flex-wrap justify-content-xl-between">

                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-currency-usd mr-3 icon-lg text-danger"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Today Add Money</small>
                                                <h5 class="mr-2 mb-0">{{ $data['add_money'] }}</h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-eye mr-3 icon-lg text-success"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Today Withdraw</small>
                                                <h5 class="mr-2 mb-0">{{ $data['withdraw'] }}</h5>
                                            </div>
                                        </div>
                                        <!-- <div class="d-flex py-3 border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                              <i class="mdi mdi-flag mr-3 icon-lg text-danger"></i>
                              <div class="d-flex flex-column justify-content-around">
                                <small class="mb-1 text-muted">Total Bidding</small>
                                <h5 class="mr-2 mb-0">{{ $data['totalBid'] }}</h5>
                              </div>
                            </div>
                            <div class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                              <i class="mdi mdi-download mr-3 icon-lg text-warning"></i>
                              <div class="d-flex flex-column justify-content-around">
                                <small class="mb-1 text-muted">Today Winning</small>
                                <h5 class="mr-2 mb-0">{{ $data['win'] }}</h5>
                              </div>
                            </div>
                            <div class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                              <i class="mdi mdi-eye mr-3 icon-lg text-success"></i>
                              <div class="d-flex flex-column justify-content-around">
                                <small class="mb-1 text-muted">Total P/L</small>
                                <h5 class="mr-2 mb-0">{{ $data['totalBid'] - $data['win'] }}</h5>
                              </div>
                            </div> -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="sales" role="tabpanel" aria-labelledby="sales-tab">
                                    <div class="d-flex flex-wrap justify-content-xl-between">
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-download mr-3 icon-lg text-warning"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Total Badding</small>
                                                <h5 class="mr-2 mb-0">{{ $data['totalBid'] }}</h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-eye mr-3 icon-lg text-success"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Total Win</small>
                                                <h5 class="mr-2 mb-0">{{ $data['win'] }}</h5>
                                            </div>
                                        </div>

                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-download mr-3 icon-lg text-warning"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Last Slot Badding</small>
                                                <h5 class="mr-2 mb-0">{{ $data['total_amount'] }}</h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-eye mr-3 icon-lg text-success"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Last Slot Win</small>
                                                <h5 class="mr-2 mb-0">{{ $data['win_amount'] }}</h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-currency-usd mr-3 icon-lg text-danger"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Last P/L</small>
                                                <h5 class="mr-2 mb-0">{{ $data['total_amount'] - $data['win_amount'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex py-3 border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-flag mr-3 icon-lg text-danger"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Total P/L</small>
                                                <h5 class="mr-2 mb-0">{{ $data['totalBid'] - $data['win'] }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="delhi" role="tabpanel" aria-labelledby="delhi-tab">
                                    <div class="d-flex flex-wrap justify-content-xl-between">

                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-download mr-3 icon-lg text-warning"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Total Badding</small>
                                                <h5 class="mr-2 mb-0">{{ $data['total_amount_matka'] }}</h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-eye mr-3 icon-lg text-success"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Total Win</small>
                                                <h5 class="mr-2 mb-0">{{ $data['total_win_amount_matka'] }}</h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-currency-usd mr-3 icon-lg text-danger"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Last Game Bidding</small>
                                                <h5 class="mr-2 mb-0">{{ $data['last_total_amount_matka'] }}</h5>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-eye mr-3 icon-lg text-success"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Last Game Win</small>
                                                <h5 class="mr-2 mb-0">{{ $data['win_amount_matka'] }}</h5>
                                            </div>
                                        </div>

                                        <div
                                            class="d-flex py-3 border-md-right flex-grow-1 align-items-center justify-content-center p-3 item">
                                            <i class="mdi mdi-flag mr-3 icon-lg text-danger"></i>
                                            <div class="d-flex flex-column justify-content-around">
                                                <small class="mb-1 text-muted">Total P/L</small>
                                                <h5 class="mr-2 mb-0">{{ $data['total_profit_loss_matka'] }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-title">Recent Wallet Activity</p>
                            <div class="table-responsive">
                                <table id="recent-purchases-listing" class="table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Registered Number</th>
                                            <th>Transection Number</th>
                                            <th>By</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data['recent'] as $item)
                                            <tr>
                                                <td>{{ date('d/m/Y h:m a', strtotime($item->created_at)) }}</td>
                                                <td>{{ $item->user->name }}</td>
                                                <td>{{ $item->user->mobile }}</td>
                                                <td>{{ $item->number }}</td>
                                                <td>
                                                    @if ($item->payment_by == 'paytm')
                                                        Paytm
                                                    @endif
                                                    @if ($item->payment_by == 'upi')
                                                        UPI
                                                    @endif
                                                    @if ($item->payment_by == null)
                                                        Admin
                                                    @endif
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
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
        $('#date').change(function() {
            $('#dateform').submit();
        })
    </script>
@endsection
