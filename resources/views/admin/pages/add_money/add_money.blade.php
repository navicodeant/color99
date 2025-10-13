@extends('admin.layouts.default')

@section('title','Wallet')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
      
    <div class="pageHeading">
        <h3>Add Money</h3>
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
        <div class="col-md-12 paddingTen grid-margin">
            <div class="row">
                <div class="col-md-6">
                <div class="card">
                    <div class="card-body dashboard-tabs p-2">
                        <div class="text-danger error"></div>
                        <div class="password">
                            <label>Password</label>
                            <input type="password" class="form-control form-group pass" placeholder="Enter Password">
                            <div class="text-right">
                                <button class="loginBtn btn btn-primary">Login</button>
                            </div>
                        </div>
                        <div class="users">
                            <div class="form-group">
                                <label>Search User</label>
                                <input type="tel" class="form-control userSearch" placeholder="Search User">
                            </div>
                            <div class="userList">
                                <table class="table usersData">
                                
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body dashboard-tabs p-2">
                        <div class="alert alert-success"></div>
                        <div class="alert alert-danger"></div>
                        <div class="creditAmount form-group">
                            <form id="credit">
                                <div class="form-group">
                                    <input type="hidden" value="" class="user"/>
                                    <label>Enter Amount</label>
                                    <input type="tel" class="form-control amount">
                                </div>
                                <div class="form-group">
                                    <button type="button" value="50" class="btn valueBtn btn-default">50</button>&nbsp;
                                    <button type="button" value="100" class="btn valueBtn btn-default">100</button>&nbsp;
                                    <button type="button" value="150" class="btn valueBtn btn-default">150</button>&nbsp;
                                    <button type="button" value="200" class="btn valueBtn btn-default">200</button>&nbsp;
                                    <button type="button" value="300" class="btn valueBtn btn-default">300</button>&nbsp;
                                    <button type="button" value="400" class="btn valueBtn btn-default">400</button>&nbsp;
                                    <button type="button" value="500" class="btn valueBtn btn-default">500</button>&nbsp;
                                    <button type="button" value="600" class="btn valueBtn btn-default">600</button>&nbsp;
                                    <button type="button" value="700" class="btn valueBtn btn-default">700</button>&nbsp;
                                    <button type="button" value="800" class="btn valueBtn btn-default">800</button>&nbsp;
                                    <button type="button" value="900" class="btn valueBtn btn-default">900</button>&nbsp;
                                    <button type="button" value="1000" class="btn valueBtn btn-default">1000</button>
                                </div>
                                <div class="text-right">
                                    <button class="btn btn-success btn-block">Credit</button>
                                </div> 
                            </form>
                        </div>
                        <div class="recent_transection">
                            <h4>Recent Transection</h4>
                            <div class="table-responsive">
                                <table class="table recent">
                                    <tr>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Amount</th>
                                        <th>Time</th>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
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
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('.valueBtn').click(function(){
        $('.amount').val($(this).val());
    });

    function last(){
        $.get('/last/credit').then(function(data){
            console.log(data);
            var row = "<tr><th>Name</th><th>Mobile</th><th>Amount</th><th>Time</th></tr>";
            for(var i=0;i<data.length;i++)
            {
                console.log(data[i]);
                row+="<tr><td>"+data[i]['user']['name']+"</td><td>"+data[i]['user']['mobile']+"</td><td>"+data[i]['amount']+"</td><td>"+data[i]['created_at']+"</td><td><button onclick='doDelete("+data[i]["id"]+")' class='btn deleteBtn btn-sm btn-danger'><i class='mdi mdi-delete menu-icon'></i></button></td></tr>";
            }
            $('.recent').html(row);
        });
    }
    last();

    function doDelete(id){
        if(confirm('are you sure you want to delete?'))
        {
            $.post('/delete/add_money/'+id, {id:id}).then(function(data){
                if(data.status)
                {
                    $('.alert-success').show();
                    $('.alert-danger').hide();
                    last();
                    $('.alert-success').html(data.message);
                }else{
                    $('.alert-danger').show();
                    $('.alert-success').hide();
                    $('.alert-danger').html(data.message);
                }
                setTimeout(() => {
                    $('.alert-success').hide();
                    $('.alert-danger').hide();
                }, 1000);
                console.log(data);
            });
        }
    }

    var pass = localStorage.getItem('pass');
    if(pass)
    {
        $('.password').hide();
        $('.users').show();
    }else{
        $('.password').show();
        $('.users').hide();
    }
    $('.creditAmount').hide();

    $('.loginBtn').click(function(){
        var pass = $(".pass").val();
        $.post("/valid/pass", {password:pass}).then(function(data){
            if(data.status)
            {
                localStorage.setItem('pass', pass);
                var date = new Date();
                localStorage.setItem('time', date);
                $('.password').hide();
                $('.users').show();
            }else{
                $('.error').html(data.msg);
            }
            console.log(data)
        })
        // alert(pass);
    });

    $('.userSearch').on('keyup', function(){
        if($(this).val().length == 0)
        {
            $('.usersData').html("");
        }
        if($(this).val().length>=4)
        {
            $.get('/search/user?mobile='+$(this).val()).then(function(data){
                $('.usersData').html("");
                var rows = "";
                for(var i=0;i<data.length;i++)
                {
                    rows+="<tr><th><h4>"+data[i]['name']+"</h4><h5>"+data[i]['mobile']+"</h5></th><th><small>Balance</small><br/>"+data[i]["balance"]+"</th><th class='text-right'><button onclick='chooseUser("+data[i]['id']+")' data-value='"+data[i]['id']+"' class='btn select btn-success'>Select</button></th></tr>";
                }
                $('.usersData').html(rows);
            });
        }
    });

    function chooseUser(data)
    {

        $('.user').val(data);
        $('.creditAmount').show();
    }
    $('.alert-success').hide();
    $('.alert-danger').hide();

    $('#credit').on('submit', function(e){
        e.preventDefault();
        var user = $('.user').val();
        var password = localStorage.getItem('pass');
        var amount = $('.amount').val();
        var check = LoginCheck();
        if(check)
        {
            $.post('/credit/amount', {user:user,password:password, amount:amount}).then(function(data){
                if(data.status)
                {
                    last();
                    $('.user').val("");
                    $('.creditAmount').hide()
                    $('.alert-success').show();
                    $('.alert-success').html(data.message);
                    $(".userSearch").focus();
                    $(".userSearch").val("");
                    $(".amount").val("");
                    $(".usersData").html("");
                    setTimeout(() => {
                        $('.alert-success').hide();
                    }, 2000);
                }else{
                    $('.alert-danger').show();
                    $('.alert-danger').html(data.message);
                    setTimeout(() => {
                        $('.alert-danger').hide();
                    }, 2000);
                }
            });
        }
    })
    setInterval(() => {
        LoginCheck();
    }, 10000);
    LoginCheck();
    function LoginCheck(){
        date = new Date(localStorage.getItem('time'));
        if(date)
        {
            var date2 = new Date();
            // To calculate the time difference of two dates
            var Difference_In_Time = date2.getTime() - date.getTime();
            var hh = Math.floor(Difference_In_Time / 1000 / 60 / 60);
            var mm = Math.floor(Difference_In_Time / 1000 / 60);
            var ss = Math.floor(Difference_In_Time / 1000);
            var countDown = 720-mm;
            if(countDown <= 0)
            {
                localStorage.removeItem('time');
                localStorage.removeItem('pass');
                $('.password').show();
                return false;
            }
            else{
                return true;
            }
        }else{
            return false;
        }
    }
</script>
@endsection