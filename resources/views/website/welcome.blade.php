@extends('website.layouts.default')
@section('title', 'Welcome to Luckywin90')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 download">
                <p>गेम खेलने के लिए अभी एप्लीकेशन डाउनलोड करे सबसे फ़ास्ट रिजल्ट और फ़ास्ट रिस्पांस के लिए आज ही डाउनलोड करे
                </p>
                <a class="blob-btn" href="{{ url('luckywin90.apk') }}">
                    Download Now
                    <span class="blob-btn__inner">
                        <span class="blob-btn__blobs">
                            <span class="blob-btn__blob"></span>
                            <span class="blob-btn__blob"></span>
                            <span class="blob-btn__blob"></span>
                            <span class="blob-btn__blob"></span>
                        </span>
                    </span>
                </a>
            </div>
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="card-body">
                        <div class="card-header">
                            <h5 class="card-title">Color Prediction</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Period</th>
                                    <th>Number</th>
                                    <th>Color</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div class="card">
                    <div class="card-body">
                        <div class="card-header">
                            <h5 class="card-title">Today Result</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Game</th>
                                    <th>Yesterday</th>
                                    <th>Today</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 download">
                <p>गली, देसावर, ग़ज़िआबाद, फरीदाबाद जैसी अन्य गेम खेलने के लिए आज ही हमारे साथ जुड़े। एक मात्र ऐसी अप्प जिस में
                    दिल्ली गेम के साथ अन्य गेम से भी पैसा कमा सकते है आज ही अप्प डाउनलोड करे.</p>
                <p>Join us today to play other games like Gali, Desawar, Ghaziabad, Faridabad. The only app in which you can
                    earn money from other games along with Delhi game, download the app today</p>
                <a class="blob-btn" href="{{ url('luckywin90.apk') }}">
                    Download Now
                    <span class="blob-btn__inner">
                        <span class="blob-btn__blobs">
                            <span class="blob-btn__blob"></span>
                            <span class="blob-btn__blob"></span>
                            <span class="blob-btn__blob"></span>
                            <span class="blob-btn__blob"></span>
                        </span>
                    </span>
                </a>
            </div>
        </div>
    </div>
@endsection
