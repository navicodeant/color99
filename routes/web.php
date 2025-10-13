<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('notification_test', function(){
  dd('test');
  // \App\Models\Notification::send('hello', 'message', ['ride_id'=>1], '177');
});
Route::get('pass', function(){
  dd(\Hash::make('123'));
});

Route::group(['domain'=>'colour99.in'], function(){
  Route::resource('/', "website\HomeController");
});
Route::group(['domain'=>"admin.colour99.in"], function(){

Route::get('/','Admin\LoginController@index')->name('login');

Route::post('/','Admin\LoginController@store')->name('login.store');

Route::get('logout', 'Admin\LoginController@logout')->name('logout');

Route::get('test', 'Admin\GameTimerController@test');

Route::group(['namespace'=> 'Admin', 'middleware'=>['auth','AuthChecker']], function(){

    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');

    Route::resource('matka', 'MatkaJantariController');
    Route::resource('matka-result', 'MatkaResultController');
    Route::get('notification', 'MatkaResultController@notification');
    Route::get('matka-result/restore/{id}', 'MatkaResultController@restore')->name('matka-result.restore');

    Route::resource('jantari', 'JantariController');

    Route::resource('result', 'ResultController');

    Route::get('result/restore/{id}', 'ResultController@restore')->name('result.restore');

    Route::resource('withdraw', 'WithdrawController');
    Route::post('request/assign', ['as'=>'withdrawalAsign', 'uses'=>'WithdrawController@assign']);

    Route::resource('money', 'AddMoneyController');

    Route::resource('wallet', 'WalletController');
    Route::post('wallet/duplicate', 'WalletController@duplicate')->name('wallet.duplicate');
    Route::get('calculate/wallet/{id}', 'WalletController@calculateWallet')->name('calculateWallet');

    Route::get('transection', 'WalletController@transection')->name('transection');

    Route::post('transection', 'WalletController@transectionPost')->name('transection.store');

    Route::resource('user', 'UserController');
    Route::get('user/harf/{id}', 'UserController@userHarf')->name("userHarf");
    Route::get('bet/cancel/{wallet_id}', 'UserController@cancelBet')->name('cancelBet');
    Route::get('restore/betting', 'UserController@restoreBetting')->name('restoreBetting');
    
    Route::get('matka/history/{id}', 'UserController@matkaHistory')->name('matkaGameHistory');

    Route::get('user/status/{id}/{status}', 'UserController@userStatus')->name('user.status');

    Route::resource('payment-method', 'PaymentMethodController');

    Route::resource('game-name', 'GameNameController');

    Route::resource('game-timer', 'GameTimerController');

    Route::resource('upi', 'UPIController');

    Route::resource('termcondition', 'TermConditionController');

    Route::resource('setting', 'SettingController');

    Route::get('setting/status/{id}/{status}', 'SettingController@updateStatus')->name('settingupdate');

    Route::post('chnage/user/password', 'UserController@changeUserPassword')->name("masterpassword");

    Route::post('user/password', 'UserController@userPassword')->name("userpassword");

    Route::resource('banner', 'BannerController');

    Route::resource('how', 'HowsController');

    Route::resource('bets', "BetsController");

    Route::get('share/amount', 'JantariController@shareAmount')->name('shareAmount');

    Route::get('/add_money', ['as' => 'adminAddMoney', 'uses' => 'WalletController@adminAddMoney']);
		Route::post('/valid/pass', ['uses'=>'WalletController@validPass']);
		Route::get('search/user', ['as'=>'searchUser', 'uses' => 'WalletController@SearchUser']);
		Route::post('/credit/amount', ['uses' => 'WalletController@creditAmount']);
		Route::get('last/credit', ['uses' => 'WalletController@lastCredit']);
		Route::post('delete/add_money/{id}', ['uses'=>'WalletController@deleteAddMoney']);

});


});