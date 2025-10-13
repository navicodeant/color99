@extends('admin.layouts.default')
@section('title', 'Jantari')
@section('content')
<style>
        .label {
            padding: 10px;
            border: 1px solid #ccc;
        }

        .center {
            text-align: center;
            padding: 10px;
            color: white;
        }

        .center h5 {
            margin-bottom: 0px;
        }

        .center p {
            margin-bottom: 0px;
        }

        .table a:hover {
            text-decoration: none;
        }
    </style>
    <div class="main-panel">
        <div class="content-wrapper custom-wraper">
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body dashboard-tabs p-2">
                            <form>
                                <input type="hidden" name="id" value="{{ \Request::get('id') }}" />
                                <div class="row">
                                    <div class="col-md-8">
                                        <select name="partner" class="form-control form-group">
                                            <option value="">All Partner</option>
                                            @foreach ($data['partner'] as $p)
                                                <option {{ $p->id == \Request::get('partner') ? 'selected' : '' }}
                                                    value="{{ $p->id }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <button class="btn btn-primary btn-block">Search</button>
                                    </div>
                                </div>
                            </form>
                            @foreach ($games as $g)
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h4 class="p-2">{{ $g->game_name }}</h4>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <h5 class="p-2">Total : {{ $g['total'] }}</h5>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col">Time Left - <h5 class="countdown"></h5>
                                            </div>
                                            <div class="col text-right">Period -
                                                {{ date('Ymd', strtotime($data['timer']->start)) }}{{ $data['timer']->period }}
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered custom mb-3">
                                                <tr>
                                                    @foreach ($g->bet['numbers'] as $n)
                                                        <td
                                                            style="background: linear-gradient(to right, {{ $n->color }}, {{ $n->color2 }});color:white;">
                                                            <form action="{{ route('result.store') }}" method="post"
                                                                onsubmit="return confirm('are you sure you want to declared result')">
                                                                @csrf
                                                                <input type="hidden" value="{{ $g->id }}"
                                                                    name="game_id" />
                                                                <input type="hidden" value="{{ $data['timer']->id }}"
                                                                    name="timer_id" />
                                                                <input type="hidden" value="{{ $n->number }}"
                                                                    name="number" />
                                                                <button style="color:white;" class="btn btn-clear">
                                                                    <span
                                                                        style="color:white;font-size:12px;">{{ $n->number }}</span>
                                                                    <h5 style="margin-bottom:0px;">{{ $n->total }}</h5>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            </table>
                                            <div class="row">
                                                <div class="col center" style="background-color:green;">
                                                    <h5>{{ $g->bet['green'] }}</h5>
                                                    <p>Green</p>
                                                </div>
                                                <div class="col center" style="background-color:#6739b6;">
                                                    <h5>{{ $g->bet['violet'] }}</h5>
                                                    <p>Violet</p>
                                                </div>
                                                <div class="col center" style="background-color:red;">
                                                    <h5>{{ $g->bet['red'] }}</h5>
                                                    <p>Red</p>
                                                </div>
                                            </div>
                                            <div class="row mt-5">
                                                <div class="col text-center">
                                                    <h2>Result Last Result</h2>

                                                    @if ($g->bet['last'])
                                                        <h1>{{ $g->bet['last']->number }}</h1>
                                                    @endif
                                                </div>
                                                <div class="col text-center">
                                                    <h2>Result Coming Soon</h2>

                                                    @if ($g->bet['result'])
                                                        <h1>{{ $g->bet['result']->number }}</h1>
                                                    @else
                                                        <h1>**</h1>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>


        </div>
    </div>
@endsection