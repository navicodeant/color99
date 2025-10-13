<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['prefix'=>'website', 'namespace'=>'Api\website'], function(){

    Route::resource('result', 'ResultController');

});

Route::group(['prefix' => 'v1', 'namespace'=>'Api\v1'], function(){

    Route::get('version', function(){
        return api(['data'=>1.2]);
    });

    

    Route::get('help', 'SettingController@help');
    Route::post('signup', 'UserController@store');

    Route::get('game/time', 'GameController@index');

    Route::post('harf/win/{id}', 'HarfController@update');
    Route::post('colorgame/win/{id}', 'ColorGameController@update');
    Route::post('lucky7/win/{id}', 'Lucky7Controller@update');

    Route::post('verify', 'UserController@verify');

    Route::post('login', 'UserController@login');

    Route::get('resend/{id}', 'UserController@resend');

    Route::post('forgot', 'UserController@forgot');

    Route::get('testing', 'BeddingController@testing');

    Route::group(['middleware'=>['auth:api','AppUserCheck']], function(){
        Route::post('device', function(){
            $save = \App\models\Device::where('user_id', auth()->user()->id)->first();
            if(!$save)
            {
                $save = new \App\models\Device;
            }
            $save->user_id = auth()->user()->id;
            $save->token = \Request::get('pushToken');
            $save->token_id= \Request::get('userId');
            $save->subscribe= \Request::get('isSubscribed');
            $saved = $save->save();
            if($saved)
            {
                return api(['success' => 'Successfully Submitted']);
            }else{
                return api()->notValid(['errorMsg' => 'not Stored']);
            }
        });
        Route::get('qrcode', 'AddMoneyController@qrcode');
        Route::resource('harf', 'HarfController');
        Route::resource('lucky7', 'Lucky7Controller');
        Route::resource('colorwin', 'ColorGameController');
        
        Route::group(['prefix'=>'delhi'], function(){

            Route::resource('game/timer', 'GameTimerController');

            Route::resource('matka/jantari', 'MatkaJantariController');

            Route::resource('result', 'MatkaResultController');
        });

        Route::get('send/message', 'UserController@sendMessage');
        // Route::get('/test', function(){
        //     if(auth()->user()->package != "com.playindia.in" && (float)auth()->user()->version<1.1)
        //     {
        //         return api()->notValid(['errorMsg'=>'Please Update Application To continue use this feature. Goto Home Page and click on update link']);
        //     }
        // });

        Route::post('new/password', 'UserController@newPassword');

        Route::get('me', 'UserController@index');

        Route::post('change/password', 'UserController@changePassword');

        Route::get('game', 'GameController@index');

        Route::get('wallet', 'WalletController@index');

        Route::post('wallet', 'WalletController@store');

        Route::resource('payment/method', 'PaymentMethodController');

        Route::post('withdraw', 'WalletController@withdraw');

        Route::resource('bedding', 'BeddingController');

        Route::get('page', 'PageController@index');

        Route::resource('upi', 'UpiController');

        Route::resource('setting', 'SettingController');

        Route::resource('add/money', 'AddMoneyController');

        Route::resource('result', 'ResultController');
                 
        Route::resource('how', 'HowController');
    });
});