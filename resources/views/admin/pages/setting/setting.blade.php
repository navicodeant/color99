@extends('admin.layouts.default')
@section('title', 'Setting')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">

            <div class="row">
                <div class="col-md-12 grid-margin">
                    <div class="d-flex justify-content-between flex-wrap">
                        <div class="d-flex align-items-end flex-wrap">
                            <div class="mr-md-3 mr-xl-5">
                                <h2>Setting</h2>
                                <div class="d-flex">
                                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Add Setting</p>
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
                        @if ($data)
                            <div class="card-body dashboard-tabs p-3">
                                @if (old('success'))
                                    <div class="alert alert-success">{{ old('success') }}</div>
                                @endif
                                @if (old('error'))
                                    <div class="alert alert-danger">{{ old('error') }}</div>
                                @endif
                                <form method="post" action="{{ route('setting.store') }}">
                                    @csrf
                                    <input type="hidden" value="{{ $data->id ?? '' }}" name="id">
                                    @if ($data->id != 27)
                                        @if (
                                            $data->id != 5 &&
                                                $data->id != 12 &&
                                                $data->id != 13 &&
                                                $data->id != 51 &&
                                                $data->id != 52 &&
                                                $data->id != 54 &&
                                                $data->id != 55 &&
                                                $data->id != 56 &&
                                                $data->id != 57 &&
                                                $data->id != 58 &&
                                                $data->id != 60)
                                            <div class="form-group">
                                                <label>Title</label>
                                                <input type="text" value="{{ $data->min_amount ?? '' }}"
                                                    name="min_amount" class="form-control" placeholder="Enter Min Amount"
                                                    min="0" />
                                                @error('min_amount')
                                                    <span>{{ $message }}</span>
                                                @enderror
                                            </div>
                                        @endif
                                        @if ($data->id == 60)
                                            <div class="form-group">
                                                <label>Color</label>
                                                <input type="color" value="{{ $data->min_amount ?? '' }}"
                                                    name="min_amount" class="form-control">
                                            </div>
                                        @endif




                                        @if ($data->id != 9 && $data->id != 53 && $data->id != 60)
                                            <div class="form-group">
                                                @csrf
                                                <label>Text</label>
                                                <input type="text" name="text" class="form-control"
                                                    value="{{ $data->text ?? '' }}" placeholder="Enter enter text"
                                                    min="0" />
                                                @error('text')
                                                    <span>{{ $message }}</span>
                                                @enderror
                                            </div>
                                        @endif
                                    @else
                                        <div class="form-group">
                                            <label>Start From</label>
                                            <input type="time" value="{{ $data->min_amount ?? '' }}" name="min_amount"
                                                class="form-control" placeholder="Enter Min Amount" min="0" />
                                            @error('min_amount')
                                                <span>{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            @csrf
                                            <label>End Time</label>
                                            <input type="time" name="text" class="form-control"
                                                value="{{ $data->text ?? '' }}" placeholder="Enter enter text"
                                                min="0" />
                                            @error('text')
                                                <span>{{ $message }}</span>
                                            @enderror
                                        </div>
                                    @endif
                                    @if (
                                        $data->id == 1 ||
                                            $data->id == 2 ||
                                            $data->id == 6 ||
                                            $data->id == 15 ||
                                            $data->id == 23 ||
                                            $data->id == 53 ||
                                            $data->id == 56 ||
                                            $data->id == 57 ||
                                            $data->id == 58)
                                        <div class="form-group">
                                            <label>Hindi Message</label>
                                            <input type="text" name="message_hi" value="{{ $data->message_hi ?? '' }}"
                                                class="form-control" />
                                        </div>

                                        <div class="form-group">
                                            <label>Punjabi Message</label>
                                            <input type="text" name="message_pu" value="{{ $data->message_pu ?? '' }}"
                                                class="form-control" />
                                        </div>
                                    @endif
                                    <div class="form-group">
                                        <button class="btn btn-primary btn-block">Save</button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body dashboard-tabs p-2">
                            <div class="table-responsive">
                                <table class="tabl table-bordered table-hover">
                                    <tr>
                                        <th>Min Amount</th>
                                        <th>Type</th>
                                        <th>Text</th>
                                        <th>Action</th>
                                    </tr>
                                    @foreach ($setting as $g)
                                        <tr>
                                            <td>{{ $g->min_amount }}</td>
                                            <td>{{ $g->type }}</td>
                                            <td>{{ $g->text }}</td>
                                            <td>
                                                @if ($g->type != 'paytm_is' && $g->type != 'upi_is' && $g->type != 'diamond_bet_Off')
                                                    <a href="{{ route('setting.edit', $g->id) }}"
                                                        class="btn btn-info btn-sm left mb-1">Edit</a>
                                                @elseif($g->text == 'true')
                                                    <a href="{{ route('settingupdate', [$g->id, 'false']) }}"
                                                        class="btn btn-danger btn-sm">Off</a>
                                                @else
                                                    <a href="{{ route('settingupdate', [$g->id, 'true']) }}"
                                                        class="btn btn-success btn-sm">On</a>
                                                @endif

                                                {{-- <form method="POST" action="{{route('setting.destroy', $g->id)}}">
                      @csrf
                        <input type="hidden" value="delete" name="_method"/>
                        <button class="btn btn-danger btn-sm left"><i class="mdi mdi-delete menu-icon"></i></button>
                    </form> --}}
                                            </td>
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
@endsection
