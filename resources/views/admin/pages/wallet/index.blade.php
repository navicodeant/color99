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
                                <h2> Wallet >
                                    {{ \Crypt::decrypt(\Request::get('transection')) == 'add_money' ? 'Add Money' : '' }}
                                    {{ \Crypt::decrypt(\Request::get('transection')) == 'withdraw' ? 'Withdraw' : '' }}
                                    {{ \Crypt::decrypt(\Request::get('transection')) == 'game_play' ? 'Game Play' : '' }}
                                    {{ \Crypt::decrypt(\Request::get('transection')) == 'win' ? 'Winner' : '' }}</h2>
                                <div class="d-flex">
                                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Wallet</p>
                                </div>
                            </div>

                        </div>
                        <div class="d-flex justify-content-between align-items-end flex-wrap">
                            <a class="btn btn-success" href="{{ route('transection') }}">Credit/Debit Money</a>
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
                                @if (\Request::get('by') != null)
                                    <input type="hidden" value="{{ \Request::get('by') }}" name="by" />
                                @endif
                                <div class="row">
                                    <div class="col-md-2 form-group">
                                        <input type="search" name="search" class="form-control"
                                            placeholder="Search Mobile, Name">
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <select class="form-control" name="game_by">
                                            <option value="">Choose Game By</option>
                                            <option {{ \Request::get('game_by') == 'dm' ? 'selected' : '' }} value="dm">
                                                Diamond
                                                Win</option>
                                            <option {{ \Request::get('game_by') == 'delhi' ? 'selected' : '' }}
                                                value="delhi">
                                                Delhi Game</option>
                                        </select>
                                    </div>
                                    <div class="col-md-1 form-group">
                                        <select class="form-control" name="type">
                                            <option value="">Choose Type</option>
                                            <option {{ \Request::get('type') == 'debit' ? 'selected' : '' }}
                                                value="debit">Dr
                                            </option>
                                            <option {{ \Request::get('type') == 'credit' ? 'selected' : '' }}
                                                value="credit">Cr
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <select class="form-control" name="transection">
                                            <option value="">Transection</option>
                                            <option
                                                {{ \Crypt::decrypt(\Request::get('transection')) == 'add_money' ? 'selected' : '' }}
                                                value="{{ Crypt::encrypt('add_money') }}">Add Money</option>
                                            <option
                                                {{ \Crypt::decrypt(\Request::get('transection')) == 'withdraw' ? 'selected' : '' }}
                                                value="{{ Crypt::encrypt('withdraw') }}">Withdraw</option>
                                            <option
                                                {{ \Crypt::decrypt(\Request::get('transection')) == 'game_play' ? 'selected' : '' }}
                                                value="{{ Crypt::encrypt('game_play') }}">Game Play</option>
                                            <option
                                                {{ \Crypt::decrypt(\Request::get('transection')) == 'win' ? 'selected' : '' }}
                                                value="{{ Crypt::encrypt('win') }}">Winner</option>
                                            <option
                                                {{ \Crypt::decrypt(\Request::get('transection')) == 'debit' ? 'selected' : '' }}
                                                value="{{ Crypt::encrypt('debit') }}">Debit</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <input type="date" name="date" class="form-control"
                                            placeholder="Search Mobile, Name" value="{{ \Request::get('date') }}">
                                    </div>
                                    @if (\Crypt::decrypt(\Request::get('transection')) == 'add_money')
                                        <div class="col-md-2">
                                            <select class="form-control" name="method">
                                                <option value="">All</option>
                                                <option>Other</option>
                                                <option>PhonePe</option>
                                                <option>Google Pay</option>
                                                <option>Paytm</option>
                                                <option>Airtal Money</option>
                                                <option>Free Recharge</option>
                                                <option>Upi</option>
                                            </select>
                                        </div>
                                    @endif
                                    <div class="col-md-1">
                                        <button class="btn btn-primary"><i class="mdi mdi-magnify menu-icon"></i></button>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                @if (\Crypt::decrypt(\Request::get('transection')) == 'win')
                                    <button type="button" link="{{ route('wallet.duplicate') }}"
                                        class="btn btn-success all">Approve</button>
                                @endif
                                <table class="table table-bordered table-hover">

                                    @if (\Crypt::decrypt(\Request::get('transection')) == 'win')
                                        <tr>
                                            <th><label><input type="checkbox" id="checkAll">All</label>
                                            <th>Name</th>
                                            <th>Mobile Number</th>
                                            <th>Type</th>
                                            <th>Game</th>
                                            <th>Number</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        @foreach ($get as $item)
                                            <tr>
                                                <td>
                                                    @if ($item->status == 'process')
                                                        <input type="checkbox" name="approved" value="{{ $item->id }}"
                                                            class="checkbox_approval" />
                                                    @endif
                                                </td>
                                                <td>{{ $item->user->name ?? '' }}</td>
                                                <td>{{ $item->user->mobile ?? '' }}</td>
                                                <td>
                                                    @if ($item->game_use == 'dm')
                                                        @if ($item->bidding)
                                                            @if ($item->bidding->type == 'j')
                                                                Jodi
                                                            @endif
                                                            @if ($item->bidding->type == 'a')
                                                                Andar
                                                            @endif
                                                            @if ($item->bidding->type == 'b')
                                                                Bahar
                                                            @endif
                                                        @endif
                                                    @else
                                                        @if ($item->biddingMatka)
                                                            @if ($item->biddingMatka->type == 'j')
                                                                Jodi
                                                            @endif
                                                            @if ($item->biddingMatka->type == 'a')
                                                                Andar
                                                            @endif
                                                            @if ($item->biddingMatka->type == 'b')
                                                                Bahar
                                                            @endif
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item->game_use == 'delhi')
                                                        {{ $item->biddingMatka && $item->biddingMatka->game && $item->biddingMatka->game->name ? $item->biddingMatka->game->name->name : '' }}
                                                </td>
                                            @else
                                                Diamond Win
                                        @endif
                                        <td>
                                            @if ($item->game_use == 'delhi')
                                                @if ($item->biddingMatka)
                                                    @if ($item->biddingMatka->type == 'j')
                                                        {{ $item->biddingMatka->fk_number_id < 10 ? '0' . $item->biddingMatka->fk_number_id : $item->biddingMatka->fk_number_id }}
                                                        ({{ $item->biddingMatka->amount }})
                                                    @else
                                                        {{ $item->biddingMatka->fk_number_id }}
                                                        ({{ $item->biddingMatka->amount }})
                                                    @endif
                                                @endif
                                            @else
                                                @if ($item->bidding)
                                                    @if ($item->bidding->type == 'j')
                                                        {{ $item->bidding->fk_number_id < 10 ? '0' . $item->bidding->fk_number_id : $item->bidding->fk_number_id }}
                                                    @else
                                                        {{ $item->bidding->fk_number_id }}
                                                    @endif
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ $item->amount }}</td>

                                        <td>
                                            @if ($item->biddingMatka)
                                                {{ Carbon\Carbon::parse($item->biddingMatka->bidding_time)->format('d/m/Y h:i a') }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status == 'process')
                                                <a href="{{ route('wallet.show', $item->id) }}"
                                                    class="btn btn-primary btn-sm"><i
                                                        class="mdi mdi-check menu-icon"></i></a>
                                                <form action="{{ route('wallet.destroy', $item->id) }}" method="post"
                                                    onsubmit="return confirm('are you sure you want to delete');">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger"><i
                                                            class="mdi mdi-delete"></i></button>
                                                </form>
                                            @endif

                                        </td>
                                        </tr>
                                    @endforeach
                                    @endif
                                    @if (\Crypt::decrypt(\Request::get('transection')) == 'game_play')
                                        <tr>
                                            <th>Name</th>
                                            <th>Mobile Number</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        @foreach ($get as $item)
                                            <tr>
                                                <td>{{ $item->user->name ?? '' }}</td>
                                                <td>{{ $item->user->mobile ?? '' }}</td>
                                                <td>
                                                    {{ $item->transection }}
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a') }}
                                                </td>
                                                <td>
                                                    @if ($item->status == 'process')
                                                        <a href="{{ route('wallet.show', $item->id) }}"
                                                            class="btn btn-primary btn-sm"><i
                                                                class="mdi mdi-check menu-icon"></i></a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    @if (\Crypt::decrypt(\Request::get('transection')) == 'withdraw')
                                        <tr>
                                            <th>C.No</th>
                                            <th>Name</th>
                                            <th>Mobile Number</th>
                                            <th>Method</th>
                                            <th>Transfer</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        @foreach ($get as $item)
                                            <tr>
                                                <td>{{ $item->user ? $item->user->user_id : '' }}</td>
                                                <td>{{ $item->user->name ?? '' }}</td>
                                                <td>{{ $item->user->mobile ?? '' }}</td>
                                                <td>
                                                    {{ $item->request && $item->request->method ? $item->request->method->name : '' }}
                                                </td>
                                                <td>
                                                    @if ($item->request && !$item->request->bank_id)
                                                        {{ $item->request ? $item->request->mobile : '' }}
                                                    @else
                                                        @if ($item->request)
                                                            <p><b>Name - </b> {{ $item->request->bank->name }}</p>
                                                            <p><b>A/C - </b> {{ $item->request->bank->account }}</p>
                                                            <p><b>IFSC - </b> {{ $item->request->bank->ifsc }}</p>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a') }}
                                                </td>
                                                <td>
                                                    @if ($item->status == 'process')
                                                        <a href="{{ route('wallet.show', $item->id) }}"
                                                            class="btn btn-primary btn-sm"><i
                                                                class="mdi mdi-check menu-icon"></i></a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    @if (
                                        \Crypt::decrypt(\Request::get('transection')) == 'add_money' ||
                                            \Crypt::decrypt(\Request::get('transection')) == 'debit')
                                        <tr>
                                            <th>C.No</th>
                                            <th>Name</th>
                                            <th>Mobile Number</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <!-- <th>Balance</th> -->
                                            @if (\Crypt::decrypt(\Request::get('transection')) == 'add_money')
                                                <th>Receive By</th>
                                            @endif
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                        @foreach ($get as $item)
                                            <tr>
                                                <td>{{ $item->user ? $item->user->user_id : '' }}</td>
                                                <td>{{ $item->user->name ?? '' }}</td>
                                                <td>{{ $item->user->mobile ?? '' }}</td>
                                                <td>
                                                    {{ $item->transection }}
                                                    <small>({{ $item->payment_by ? $item->payment_by : 'admin' }})</small>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                @if (\Crypt::decrypt(\Request::get('transection')) == 'add_money')
                                                    <td>{{ $item->payment_status }}</td>
                                                @endif
                                                <td>{{ Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a') }}
                                                </td>
                                                <td>
                                                    @if ($item->status == 'process')
                                                        <a href="{{ route('wallet.show', $item->id) }}"
                                                            class="btn btn-primary btn-sm"><i
                                                                class="mdi mdi-check menu-icon"></i></a>
                                                    @else
                                                        <form action="{{ route('wallet.destroy', $item->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('are you sure you want to delete this transection');">
                                                            @csrf
                                                            @method('delete')
                                                            <button type="submit" class="btn btn-danger btn-sm"><i
                                                                    class="mdi mdi-delete menu-icon"></i></button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    {{-- <tr>
                    <th>C.No</th>
                    <th>Name</th>
                    <th>Mobile Number</th>
                    <th>Type</th>
                    @if (\Crypt::decrypt(\Request::get('transection')) == 'win')
                      <th>Number</th>
                    @endif
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                  @foreach ($get as $item)
                    <tr>
                      <td>{{$item->user?$item->user->user_id:''}}</td>
                                <td>{{$item->user->name ?? ''}}</td>
                                <td>{{$item->user->mobile ?? ''}}</td>
                                <td>
                                    @if (\Crypt::decrypt(\Request::get('transection')) != 'win')
                                    @if (\Crypt::decrypt(\Request::get('transection')) == 'withdraw')
                                    {{$item->request?$item->reqeust->method->name:''}}
                                    @else
                                    {{$item->transection}}
                                    @endif
                                    @else
                                    @if ($item->bidding)
                                    @if ($item->bidding->type == 'j')
                                    Jodi
                                    @endif
                                    @if ($item->bidding->type == 'a')
                                    Andar
                                    @endif
                                    @if ($item->bidding->type == 'b')
                                    Bahar
                                    @endif
                                    @endif
                                    @endif
                                </td>
                                @if (\Crypt::decrypt(\Request::get('transection')) == 'win')
                                <td>
                                    @if ($item->bidding)
                                    @if ($item->bidding->type == 'j')
                                    {{$item->bidding->fk_number_id<10?'0'.$item->bidding->fk_number_id:$item->bidding->fk_number_id}}
                                    @else
                                    {{$item->bidding->fk_number_id}}
                                    @endif
                                    @endif
                                </td>
                                @endif
                                <td>{{$item->amount}}</td>
                                <td>{{Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a')}}</td>
                                <td>
                                    @if ($item->status == 'process')
                                    <a href="{{route('wallet.show', $item->id)}}" class="btn btn-primary btn-sm"><i
                                            class="mdi mdi-check menu-icon"></i></a>
                                    @endif
                                </td>
                                </tr>
                                @endforeach --}}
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

@section('script')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $("#checkAll").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
            var favorite = [];
            $.each($("input[name='approved']:checked"), function() {
                favorite.push($(this).val());
            });
            console.log(favorite.length);
            if (favorite.length > 0) {
                $('.all').show();
            } else {
                $('.all').hide();
            }
        });

        $('.all').hide();

        $('.checkbox_approval').click(function() {
            var favorite = [];
            $.each($("input[name='approved']:checked"), function() {
                favorite.push($(this).val());
            });
            if (favorite.length > 0) {
                $('.all').show();
            } else {
                $('.all').hide();
            }
        })


        $(".all").click(function() {
            var favorite = [];
            $.each($("input[name='approved']:checked"), function() {
                favorite.push($(this).val());
            });
            console.log(favorite);
            var url = $(this).attr('link');
            console.log(url);
            $.post(url, {
                favorite
            }).then((res) => {
                console.log(res);
                if (res.success == "Saved") {
                    location.reload(true);
                }
            })
        });
    </script>
@endsection
