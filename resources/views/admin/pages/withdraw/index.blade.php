@extends('admin.layouts.default')
@section('title', 'Withdraw')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">

            <div class="row">
                <div class="col-md-12 grid-margin">
                    <div class="d-flex justify-content-between flex-wrap">
                        <div class="d-flex align-items-end flex-wrap">
                            <div class="mr-md-3 mr-xl-5">
                                <h2>Withdraw</h2>
                                <div class="d-flex">
                                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Withdraw</p>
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
                            <form>
                                <div class="row form-group">
                                    <div class="col-md-4">
                                        <input type="hidden" name="type" value="{{ Request::get('type') }}" />
                                        <input type="text" class="form-control" name="search"
                                            placeholder="Search Mobile Number">
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-control" name="type">
                                            <option value="">All Payment Method</option>
                                            @foreach ($method as $m)
                                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-primary"><i class="mdi mdi-magnify menu-icon"></i></button>
                                    </div>
                                </div>
                            </form>
                            @if (old('success'))
                                <div class="alert alert-success">{{ old('success') }}</div>
                            @endif
                            @if (old('error'))
                                <div class="alert alert-danger">{{ old('error') }}</div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <tr>
                                        <th><input id="checkAll" type="checkbox" /></th>
                                        <th>Name</th>
                                        <th>Registerd Number</th>
                                        <th>Payment Method</th>
                                        <th>Transfer Number</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Assign By</th>
                                        <th>Action</th>
                                    </tr>
                                    @foreach ($get as $item)
                                        @if ($item->user)
                                            <tr>
                                                <td>
                                                    @if(!$item->assign && !$item->deleted_at && $item->approved == "0")
                                                    <input name="approved" class="checkbox_approval" type="checkbox" value="{{$item->id}}" />
                                                    @endif
                                                </td>
                                                <td>{{ $item->user ? $item->user->name : '' }}</td>
                                                <td>{{ $item->user ? $item->user->mobile : '' }}</td>
                                                <td>{{ $item->method ? $item->method->name : '' }}</td>
                                                <td>
                                                    @if ($item->mobile)
                                                        {{ $item->mobile }}
                                                    @else
                                                        <p><b>Name - </b> {{ $item->bank->name }}</p>
                                                        <p><b>A/C - </b> {{ $item->bank->account }}</p>
                                                        <p><b>IFSC - </b> {{ $item->bank->ifsc }}</p>
                                                    @endif
                                                </td>
                                                <td>{{ $item->wallet ? $item->wallet->amount : '' }}</td>
                                                <td>{{ Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a') }}
                                                </td>
                                                <td>
                                                    {{$item->assign ? $item->assign->name:""}}
                                                </td>
                                                <td>
                                                    @if ($item->approved == '0')
                                                        <a href="{{ route('withdraw.edit', $item->id) }}"
                                                            class="btn btn-success left btn-sm"><i
                                                                class="mdi menu-icon mdi-checkbox-marked-circle"></i></a>
                                                    @endif
                                                    <form method="POST"
                                                        action="{{ route('withdraw.destroy', $item->id) }}">
                                                        @csrf
                                                        <input type="hidden" value="delete" name="_method" />
                                                        <button class="btn btn-danger btn-sm left"><i
                                                                class="mdi mdi-delete menu-icon"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </table>
                            </div>
                            {{ $get->appends(['type' => \Request::get('type')])->links() }}
                        </div>
                    </div>
                </div>
            </div>
            <form action="{{route('withdrawalAsign')}}" id="allaproved">
                <div class="row form-group all">
                        <div class="col-md-3">
                            <input type="text" placeholder="Please Enter name" id="name" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success">Assign</button>
                        </div>
                    </div>
                </form>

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

    $("#checkAll").click(function(){
        $('input:checkbox').not(this).prop('checked', this.checked);
        var favorite = [];
        $.each($("input[name='approved']:checked"), function(){
            favorite.push($(this).val());
        });
        if(favorite.length>0)
        {
            $('.all').show();
        }else{
            $('.all').hide();
        }
    });

    $('.checkbox_approval').click(function(){
        var favorite = [];
        $.each($("input[name='approved']:checked"), function(){
            favorite.push($(this).val());
        });
        if(favorite.length>0)
        {
            $('.all').show();
        }else{
            $('.all').hide();
        }
    })

    $('.all').hide();

    $(".all").click(function(e){
        e.preventDefault();
        var favorite = [];
        $.each($("input[name='approved']:checked"), function(){
            favorite.push($(this).val());
        });
        var name = $("#name").val();
        console.log({data:favorite, name:name});
        var url = $('#allaproved').attr('action');
        console.log(url);
        if(name)
        {
            $.post(url, {data:favorite, name:name}).then((res) => {
                console.log(res);
                if(res.message)
                {
                    location.reload(true);
                }
            })
        }
    });
</script>
@endsection
