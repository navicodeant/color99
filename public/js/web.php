<?php


/* ********************* */
/* WEB ROUTES START HERE */
/* ********************* */


Route::group(['namespace' => 'Web'], function () {

    // HOMEPAGE

    // GALLERY
    Route::get('/gallery', 'GalleryController@index')->name('gallery');

    // ABOUT
    Route::get('/about/{slug}', 'AboutController@index')->name('about');

    Route::resource('irjee', 'IRJEEController');
    // IRJEE
    Route::get('/irgjee/{slug}', 'AdvisoryController@index')->name('irgjee');

    Route::get('/home', 'NeecsController@index')->name('neecs.index');

    Route::get('/neecs/{slug}', 'AdvisoryController@index')->name('neecs');

    Route::get('/abstract/{slug}', 'AdvisoryController@index')->name('abstract');

    Route::get('/page/{slug}', 'AdvisoryController@index')->name('venue');

    Route::resource('registration/abstract', 'AbstractController', [
        'names' => [
            'edit' => 'absregis',
            'update' => 'updppr',
        ]
    ]);

    Route::resource('regis_abstract', 'AbstractController');
    
    Route::get('registration/abstract', 'AbstractController@index')->name('pprAbs');

    Route::resource('registration/online', 'RegistrationController');

    Route::resource('registration/membership', 'MembershipController');

    // CONTACT
    Route::get('/contact-us', 'ContactController@index')->name('contactus');

    Route::get('/events', 'EventsController@index')->name('events');

    Route::get('/training', 'TrainingController@index')->name('training');

    Route::get('resource-research', 'ResearchController@index')->name('research');

    Route::get('/join-us', 'JoinUsController@index')->name('join');

    Route::post('/join-us', 'JoinUsController@store')->name('join.store');

    Route::get('/job', 'JobController@index')->name('job');

    Route::post('/job', 'JobController@store')->name('job.store');

    Route::get('apply/{slug}', 'ApplyController@index')->name('apply.index');

    Route::get('sign-up', 'SignupController@index')->name('signup');

    Route::post('sign-up', 'SignupController@store')->name('signup.store');

    // Royute login
    Route::get('log-in', 'SignupController@loginShow')->name('login.index');
    Route::post('log-in', 'SignupController@login')->name('login.store');

    Route::get('logout', 'SignupController@logout')->name('logout.index');

    Route::post('payment/verify', 'PaymentController@success');

    Route::resource('status', 'StatusController');

    // get user registraiton data
    Route::get('user_paper', 'UserController@userPaper')->name('pprManagement');

    Route::get('user/paper/del/{id}','UserController@delppr')->name('deleteUserppr');

    Route::get('user/paper/edit/{id}', 'UserController@edit')->name('editppr');
    // archive
    Route::resource('archive', 'ArchiveController');

    // archive code
    Route::get('archiveContent', 'ArchiveContentController@index')->name('archContent');

    Route::get('view/content', 'ViewContentController@index')->name('viewContent');

    // to view current Archive
    Route::get('archiveCurrent', 'ArchiveContentController@current')->name('currentArchive');

    // search irjee
    Route::get('animation', 'AnimationController@show');

    Route::any( '(.*)', function( $page ){
        abort(400, 'Page not found');
    });

    Route::get('change/password', 'SignupController@changepassword')->name('changepasscode');
    Route::post('change/password', 'SignupController@change')->name('storepasscode');

    Route::resource('user/paper', 'UserPaperManagementController');

    // get fee for regitration
});
    Route::get('/regis/fee/{id}', 'Admin\RegistrationController@fee');




/* ******************* */
/* WEB ROUTES End HERE */
/* ******************* */



/* *********************** */
/* ADMIN ROUTES START HERE */
/* *********************** */

Route::get('/login', ['as' => 'login', 'uses' => 'Admin\LoginController@index']);
Route::get('admin/login', ['as' => 'admin.login', 'uses' => 'Admin\LoginController@index']);
Route::post('admin/login', ['as' => 'admin.login', 'uses' => 'Admin\LoginController@store']);

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['auth', 'checkadmin']], function () {

    // USER PROFILE AND LOGOUT
    Route::get('profile', ['as' => 'profile', 'uses' => 'UserController@index']);
    Route::post('logout', ['as' => 'logout', 'uses' => 'LoginController@logout']);

    // DASHBOARD
    Route::get('home', ['as' => 'home', 'uses' => 'HomeController@index']);

    // PAGES SLIDERS
    Route::resource('pages-slide', 'PageSlideController')
        ->only(['index', 'edit', 'store']);

    // HOME SLIDERS
    Route::resource('sliders', 'SliderController')
        ->only(['index', 'edit', 'store', 'destroy']);

    // ABOUT US
    Route::resource('aboutus', 'AboutController')
        ->only(['index', 'store']);


    // sponser
    Route::resource('sponser', 'SponserController')
        ->only(['index', 'edit', 'store', 'destroy']);

    // COMMONS
    Route::resource('commons', 'CommonController');

    // CONTACT US
    Route::resource('contacts', 'ContactController')
        ->only(['index', 'store']);

    // CHIEFS
    Route::resource('chiefs', 'ChiefController')
        ->only(['index', 'store', 'edit', 'destroy']);

    // EVENTS
    Route::resource('events', 'EventController')
        ->only(['index', 'store', 'edit', 'destroy']);

    // GALLERY
    Route::resource('galleries', 'GalleryController')
        ->only(['index', 'store', 'edit', 'destroy']);

    // TEAM
    Route::resource('teams', 'TeamController')
        ->only(['index', 'edit', 'store', 'destroy']);

    // TESTIMONIALS
    Route::resource('testimonials', 'TestimonialController')
        ->only(['index', 'store', 'edit', 'destroy']);

    Route::resource('advisory', 'AdvisoryController');

    Route::get('new/Page', 'AdvisoryController@addPage')->name('newpage');

    Route::post('new/Page', 'AdvisoryController@newPage')->name('addpage');

    Route::resource('training', 'TrainingController');

    Route::resource('research', 'ResearchController');

    Route::resource('join', 'JoinController');

    Route::resource('job', 'JobController');

    Route::resource('abstract', 'AbstractController');

    Route::resource('membership', 'MembershipController');

    Route::resource('registration', 'RegistrationController');

    // important Dates
    Route::resource('dates',  'ImportantDateController');

    // add pdf file
    Route::resource('addfile', 'AddPdfDataController');

    // Registraion status
    Route::resource('status', 'StatusController');

    // Add year
    Route::resource('year', 'YearController');

    // archive
    Route::resource('archive', 'ArchiveController');

    // get archive ajax
    Route::get('getArchive/{id}', 'ArchiveController@archive');

    // add abstract theme
    Route::resource('theme', 'AbstractThemeController');

    // Neec registration fee
    Route::resource('fee', 'RegistrationFeeController');

    // winner list upload
    Route::resource('winner', 'WinnerController');

    Route::resource('addbroucher', 'AddBroucherController');

});

/* ********************* */
/* ADMIN ROUTES END HERE */
/* ********************* */
