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
                                <h2>UPI</h2>
                                <div class="d-flex">
                                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Setting</p>
                                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;UPI</p>
                                </div>
                            </div>

                        </div>
                        <div class="d-flex justify-content-between align-items-end flex-wrap">

                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body dashboard-tabs p-3">
                            @if (old('success'))
                                <div class="alert alert-success">{{ old('success') }}</div>
                            @endif
                            @if (old('error'))
                                <div class="alert alert-danger">{{ old('error') }}</div>
                            @endif
                            <form action="{{ route('upi.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $upi ? $upi->id : '' }}" />
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" value="{{ $upi ? $upi->upi : '' }}" autofocus="true"
                                        name="upi" class="form-control" placeholder="Enter Upi" />
                                </div>
                                <div class="form-group">
                                    <label>QR Code Photo</label>
                                    <input type="file" name="file" class="form-control" placeholder="Enter Upi" />
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary btn-block">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="{{ $upi->qr }}" class="img-fluid" />
                </div>
            </div>
        </div>
    </div>
@endsection
