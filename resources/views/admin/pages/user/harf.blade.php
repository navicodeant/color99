@extends('admin.layouts.default')

@section('title','Harf')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
    <div class="pageHeading">
        <h3>User Detail</h3>
    </div>


    @if( old('error'))
    <div class="alert alert-danger">
        {{old('error')}}
    </div>
    @elseif( old('success'))
    <div class="alert alert-success">
        {{old('success')}}
    </div>
    @endif



    <div class="row mrgnTop">

        <div class="col-md-6 paddingTen">
            <table>
                <tr>
                    <th>Name</th>
                    <td>&nbsp;{{$user->name}}</td>
                </tr>
                <tr>
                    <th>Mobile</th>
                    <td>&nbsp;{{$user->mobile}}</td>
                </tr>
            </table>
        </div>
        <div class="col-md-6 paddingTen">
            <table>
                <tr>
                    <th>Balance</th>
                    <td>&nbsp;{{$user->userBalance($user->id)}}</td>
                </tr>
                <tr>
                    <th>Active</th>
                    <td>{{$user->is_active == '1' ? 'YES' : 'NO'}}</td>
                </tr>
            </table>
        </div>
<br>
        <div class="col-md-12 paddingTen mrgnTop">
            <div class="row mrgnBottom">
                <form>
                <div class="col-md-12">
                    <div class="pageHeading">
                        <h4>Harf History</h4>
                    </div>
                </div>
                
                </form>
            </div>
            @foreach($content['data'] as $c)
                <div class="row" style="background: white;padding: 10px;">
                    <div class="col-md-6 text-success">{{$c['start']}}</div>
                    <div class="col-md-6 text-right text-danger" style="font-weight:bold">{{$c['result']?$c['result']['fk_number_id']:'--'}}</div>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th>Time</th>
                            <th>Amount</th>
                            <th>Number</th>
                        </tr>
                        @foreach($c['bidding'] as $d)
                            <tr>
                                <td>{{$d['bidding_time']}}</td>
                                <td>{{$d['amount']}}</td>
                                <td>{{$d['fk_number_id']}}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                        
            @endforeach
            
            
        </div>
    </div>
    </div>
</div>

@endsection

@section('script')
  <script>
//      $('.edit').click(function(e){
//        e.preventDefault();
//          var data = JSON.parse($(this).attr('data-value'));
//          console.log(data)
//          $('#number').attr('value', data.number);
//          $('#id').attr('value', data.id);
//        $('#edit').modal('show');
//      })
  </script>
@endsection
