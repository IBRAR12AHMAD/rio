<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GoogleCalendarController;
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/home', function () {
//     return view('home');
// });

//////////////////////////////////////////// HomeController /////////////////////////////////////
// Route::get('/', ['uses' =>'App\Http\Controllers\HomeController@index','as' => 'indexlogin'])->name('auth.student.studentsapid');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ['uses' => 'App\Http\Controllers\HomeController@home', 'as' => 'home']);
});

Route::get('/', ['uses' =>'App\Http\Controllers\HomeController@forentend','as' => 'landing']);
Route::get('/news-&-blogs', ['uses' =>'App\Http\Controllers\HomeController@ShowAllNews','as' => 'showallnews']);
Route::get('/news-details/{action_url}/{unique_id}', ['uses' =>'App\Http\Controllers\HomeController@showDetail','as' => 'newsdetail']);

// Route::get('/', ['uses' =>'App\Http\Controllers\HomeController@index','as' => 'indexlogin']);
Route::get('/login', ['uses' =>'App\Http\Controllers\HomeController@index','as' => 'login']);

///////////////////////////////////////////////  STUDENTS LOGIN ////////////////////////////////////////
Route::post('/sap-login', ['uses' =>'App\Http\Controllers\HomeController@getStudentDataFromSAP','as' => 'getstudentdatafromsap']);
Route::get('/student-login', ['uses' =>'App\Http\Controllers\HomeController@studentcreatelogin','as' => 'studentcreatelogin']);
Route::post('/student-login', ['uses' =>'App\Http\Controllers\HomeController@studentlogin','as' => 'studentlogin']);

////////////////////////////////// //// USER/ADMIN AND OTHER EMPLOYEE LOGGEDIN WITH THIS FUNCTION ///////////////////////////////////
Route::post('/user-login', ['uses' =>'App\Http\Controllers\HomeController@userlogin','as' => 'userlogin']);
Route::get('/privacy-policy', ['uses' =>'App\Http\Controllers\HomeController@privicyLink','as' => 'privacypolicy']);
///////////////////////////////////////////  EXTERNAL USERS  ///////////////////////////////////////////////////////
Route::get('/registration', ['uses' => 'App\Http\Controllers\HomeController@register', 'as' => 'register']);
Route::post('/get-filtered-programs', ['uses' => 'App\Http\Controllers\HomeController@getFilteredPrograms', 'as' => 'getFilteredPrograms']);
Route::post('/add-registration', ['uses' => 'App\Http\Controllers\HomeController@StoreExternalUser', 'as' => 'storeexternaluser']);
Route::post('/externalUser-login', ['uses' => 'App\Http\Controllers\HomeController@ExternalUserLogin', 'as' => 'externaluserlogin']);
// Route::post('/load-departments', ['uses' => 'App\Http\Controllers\HomeController@fetchDepartmentsForUniversity', 'as' => 'loaddepartments']);
// Route::post('/load-programs', ['uses' => 'App\Http\Controllers\HomeController@fetchProgramsForDepartment', 'as' => 'loadprograms']);
///////////////////////////// FORGET PASSWORD ///////////////////////////////////////////////
Route::get('/set-email-for-reset-password', ['uses' =>'App\Http\Controllers\HomeController@forresetpassword','as' => 'forresetpassword']);
Route::post('/forget-password', ['uses' =>'App\Http\Controllers\HomeController@forgetPassword','as' => 'forgetpassword']);
Route::get('/change-password/{unique_id}', ['uses' => 'App\Http\Controllers\HomeController@resetPassword', 'as' => 'resetpassword']);
Route::post('/reset-password', ['uses' =>'App\Http\Controllers\HomeController@changePassword','as' => 'changepassword']);
Route::get('/logout', ['uses' =>'App\Http\Controllers\HomeController@logoutUser','as' => 'logoutuser']);
/////////////////////////// TWO STEP VERIFICATIO /////////////////////
Route::get('/verify-code/{unique_id}', ['uses' => 'App\Http\Controllers\HomeController@showVerificationPage', 'as' => 'verification_code']);
Route::post('/verify-code', ['uses' => 'App\Http\Controllers\HomeController@verifyCode', 'as' => 'verifycode']);

//////////////////////////////////// STUDENT PROFILE ////////////////////////////////////////////
Route::get('/manage-profile', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentProfileController@index','as' => 'profile']);
// Route::post('/update-profile', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentProfileController@update','as' => 'updateprofile']);


//////////////////////////////////////////// ROLES /////////////////////////////////////
Route::get('/manage-role', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@index','as' => 'managerole']);
Route::get('/add-role', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@create','as' => 'addrole']);
Route::post('/store-role', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@store','as' => 'storerole']);
Route::get('/edit-role/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@edit','as' => 'editrole']);
Route::post('/update-role', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@update','as' => 'updaterole']);
Route::get('/destroy-role', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@destroy','as' => 'destroyrole']);
Route::get('/change-role-status', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@changeStatus','as' => 'changerolestatus']);
Route::post('/add-role-permission', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@addRolePermission','as' => 'addRolePermission']);
Route::post('/role-has-permission', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\RoleController@roleHasPermission','as' => 'rolehaspermission']);


//////////////////////////////////////////// USER /////////////////////////////////////
Route::get('/manage-user', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\UserController@index', 'as' => 'users.manage']);
Route::get('/add-user', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@create','as' => 'adduser']);
Route::post('/store-user', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@store','as' => 'storeuser']);
Route::get('/edit-user/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@edit','as' => 'edituser']);
Route::get('/show-user/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@show','as' => 'showuser']);
Route::post('/update-user', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@update','as' => 'updateuser']);
Route::get('/destroy-user', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@destroy','as' => 'destroyuser']);
Route::get('/change-status', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@changeStatus','as' => 'changestatus']);
Route::post('/get-programs_by_department', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@getProgramsByDepartment','as' => 'getprogramsbydepartment']);
Route::post('/get-programs_by_department_on_edit', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@getProgramsByDepartmentOnEdit','as' => 'getprogramsbydepartmentonedit']);

///////////////////////// USER PROFILE ////////////////////////
Route::get('/get-user-curl', ['uses' =>'App\Http\Controllers\UserController@getUserCurl','as' => 'getusercurl']);
Route::get('/get-data-by-employee-id', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@getDataByEmployeeID','as' => 'getdatabyemployeeid']);
Route::get('/user-profile', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@profile','as' => 'userprofile']);
Route::post('/update-profile', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UserController@updateProfile','as' => 'updateprofile']);

///////////////////////////////////////// Module /////////////////////////////////////
Route::get('/manage-module', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@index','as' => 'managemodule']);
Route::get('/add-module', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@create','as' => 'addmodule']);
Route::post('/store-module', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@store','as' => 'storemodule']);
Route::get('/edit-module/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@edit','as' => 'editmodule']);
Route::post('/update-module', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@update','as' => 'updatemodule']);
Route::get('/destroy-module', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@destroy','as' => 'destroymodule']);
Route::get('/change-module-status', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@changeStatus','as' => 'changemodulestatus']);
Route::post('/change-module-url', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ModuleController@changeUrl','as' => 'changemoduleurl']);

//////////////////////////////////////////// Category /////////////////////////////////////
Route::get('/manage-category', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CategoryController@index','as' => 'managecategory']);
Route::get('/add-category', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CategoryController@create','as' => 'addcategory']);
Route::post('/store-category', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CategoryController@store','as' => 'storecategory']);
Route::get('/edit-category/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CategoryController@edit','as' => 'editcategory']);
Route::post('/update-category', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CategoryController@update','as' => 'updatecategory']);
Route::get('/destroy-category', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CategoryController@destroy','as' => 'destroycategory']);
// Route::get('/change-status-category', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CategoryController@changeStatus','as' => 'changecategorystatus']);

//////////////////////////////////////////// Organization logo /////////////////////////////////////
Route::get('/manage-logo', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\OrganizationlogoController@index','as' => 'managelogo']);
Route::get('/edit-logo/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\OrganizationlogoController@edit','as' => 'editlogo']);
Route::post('/update-logo', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\OrganizationlogoController@updateOrgLogo','as' => 'updateOrgLogo']);

//////////////////////////////////////////// Department /////////////////////////////////////
Route::get('/manage-departments', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\DepartmentController@index','as' => 'managedepartment']);
Route::get('/add-department', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\DepartmentController@create','as' => 'adddepartment']);
Route::post('/store-department', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\DepartmentController@store','as' => 'storedepartment']);
Route::get('/edit-department/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\DepartmentController@edit','as' => 'editdepartment']);
Route::post('/update-department', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\DepartmentController@update','as' => 'updatedepartment']);
//////////////////////////////////////// Inbound University Department /////////////////////////////////////////////////////////////
Route::get('/manage-inbounddepartment', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundDepartmentController@index','as' => 'manageinbounddepartment']);
Route::get('/add-inbounddepartment', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundDepartmentController@create','as' => 'addinbounddepartment']);
Route::post('/store-inbounddepartment', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundDepartmentController@store','as' => 'storeinbounddepartment']);
Route::get('/edit-inbounddepartment/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundDepartmentController@edit','as' => 'editinbounddepartment']);
Route::post('/update-inbounddepartment', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundDepartmentController@update','as' => 'updateinbounddepartment']);

//////////////////////////////////////////// Programs /////////////////////////////////////
Route::get('/manage-programs', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ProgramController@index','as' => 'manageprogram']);
Route::get('/add-programs', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ProgramController@create','as' => 'addprogram']);
Route::post('/store-programs', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ProgramController@store','as' => 'storeprogram']);
Route::get('/edit-programs/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ProgramController@edit','as' => 'editprogram']);
Route::post('/update-programs', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ProgramController@update','as' => 'updateprogram']);
//////////////////////////////////////////// Inbound Programs ////////////////////////////////////////////////
Route::get('/manage-inboundprogram', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundprogramController@index','as' => 'manageinboundprogram']);
Route::get('/add-inboundprogram', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundprogramController@create','as' => 'addinboundprogram']);
Route::post('/store-inboundprogram', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundprogramController@store','as' => 'storeinboundprogram']);
Route::get('/edit-inboundprogram/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundprogramController@edit','as' => 'editinboundprogram']);
Route::post('/update-inboundprogram', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundprogramController@update','as' => 'updateinboundprogram']);

//////////////////////////////////////////// StudentSessions /////////////////////////////////////
Route::get('/manage-studentsession', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentSessionController@index','as' => 'managestudentsession']);
Route::get('/add-studentsession', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentSessionController@create','as' => 'addstudentsession']);
Route::post('/store-studentsession', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentSessionController@store','as' => 'storestudentsession']);
Route::get('/edit-studentsession/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentSessionController@edit','as' => 'editstudentsession']);
Route::post('/update-studentsession', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentSessionController@update','as' => 'updatestudentsession']);

//////////////////////////////////////////// Application Form /////////////////////////////////////
Route::get('/manage-student-profile', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@index', 'as' => 'managestudentprofile']);
Route::get('/add-application', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@create', 'as' => 'addapplicationform']);
Route::get('/view-application/{id}', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@view', 'as' => 'viewapplicationform']);
Route::get('/edit-application/{id}', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@edit', 'as' => 'editapplicationform']);
Route::post('/update-application', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@update', 'as' => 'updatepplicationform']);
Route::put('/updaterequest-application/{id}', ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\ApplicationFormController@updateApproval','as' => 'updateapproval']);
Route::post('/get-departments', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@getDepartments', 'as' => 'getDepartments']);
Route::post('/get-programs', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@getPrograms', 'as' => 'getPrograms']);
Route::post('/get-courses', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@getCourses', 'as' => 'getcourses']);
Route::post('/get-validate-program', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@validateEligibility', 'as' => 'validateEligibility']);
Route::post('/fetch-states', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@fetchStates', 'as' => 'fetchstate']);
Route::post('/fetch-cities', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@fetchCities', 'as' => 'fetchcity']);
Route::post('/fetchstates-edit', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@fetchStatesOnEdit', 'as' => 'fetchstateonedit']);
Route::post('/fetchcities-edit', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@fetchCitiesOnEdit', 'as' => 'fetchcityonedit']);
Route::post('/delete-application', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@deleteApplication', 'as' => 'deleteapplication']);

Route::post('/store-step1', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep1', 'as' =>'storeStep1']);
Route::post('/store-step2', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep2', 'as' => 'storeStep2']);
Route::post('/store-step3', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep3', 'as' =>'storeStep3']);
Route::post('/store-step4', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep4', 'as' =>'storeStep4']);
Route::post('/store-step5', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep5', 'as' => 'storeStep5']);
Route::post('/store-step6', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep6', 'as' =>'storeStep6']);
Route::post('/store-step7', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep7', 'as' =>'storeStep7']);
Route::post('/store-step8', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep8', 'as' =>'storeStep8']);
Route::post('/store-step9', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep9', 'as' =>'storeStep9']);
Route::post('/store-step10', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep10', 'as' =>'storeStep10']);
Route::post('/store-step11', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\ApplicationFormController@storeStep11', 'as' =>'storeStep11']);


Route::post('/store-exam-document/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ApplicationFormController@ExamDepartmentStore','as' => 'examdepartmentstore']);
Route::post('/save-interview-details/{id}',  ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ApplicationFormController@storeInterviewDetails','as' =>'saveinterviewdetails']);


//////////////////////////////////////////// Country/////////////////////////////////////
Route::get('/manage-country', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CountryController@index','as' => 'managecountry']);
Route::get('/add-country', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CountryController@create','as' => 'addcountry']);
Route::post('/store-country', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CountryController@store','as' => 'storecountry']);
Route::get('/edit-country/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CountryController@edit','as' => 'editcountry']);
Route::post('/update-country', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CountryController@update','as' => 'updatecountry']);

//////////////////////////////////////////// Approval Hierarchy /////////////////////////////////////
Route::get('/manage-approvals', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ApprovalController@index','as' => 'manageapprovals']);
Route::get('/add-approvals', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ApprovalController@create','as' => 'addapprovals']);
Route::post('/store-approvals', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ApprovalController@store','as' => 'storeapprovals']);
Route::get('/edit-approvals/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ApprovalController@edit','as' => 'editapprovals']);
Route::post('/update-approvals', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ApprovalController@update','as' => 'updateapprovals']);

////////////////////////////////////////////Faculty/////////////////////////////////////
Route::get('/manage-faculty', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FacultyController@index','as' => 'managefaculty']);
Route::get('/add-faculty', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FacultyController@create','as' => 'addfaculty']);
Route::post('/store-faculty', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FacultyController@store','as' => 'storefaculty']);
Route::get('/edit-faculty/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FacultyController@edit','as' => 'editfaculty']);
Route::post('/update-faculty', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FacultyController@update','as' => 'updatefaculty']);

//////////////////////////////////////////// State /////////////////////////////////////
Route::get('/manage-state', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StateController@index','as' => 'managestate']);
Route::get('/add-state', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StateController@create','as' => 'addstate']);
Route::post('/store-state', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StateController@store','as' => 'storestate']);
Route::get('/edit-state/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StateController@edit','as' => 'editstate']);
Route::post('/update-state', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StateController@update','as' => 'updatestate']);

//////////////////////////////////////////// City /////////////////////////////////////
Route::get('/manage-city', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CityController@index','as' => 'managecity']);
Route::get('/add-city', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CityController@create','as' => 'addcity']);
Route::post('/store-city', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CityController@store','as' => 'storecity']);
Route::get('/edit-city/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CityController@edit','as' => 'editcity']);
Route::post('/update-city', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CityController@update','as' => 'updatecity']);

//////////////////////////////////////////// UNIVERSITY /////////////////////////////////////
Route::get('/manage-university', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@index','as' => 'manageuniversity']);
Route::get('/add-university', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@create','as' => 'adduniversity']);
Route::post('/store-university', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@store','as' => 'storeuniversity']);
Route::get('/edit-university/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@edit','as' => 'edituniversity']);
Route::post('/update-university', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@update','as' => 'updateuniversity']);
Route::post('/get-cities', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@getCities','as' => 'getCities']);
Route::post('/get-state', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@getStates','as' => 'getStates']);
Route::post('/fetch-states-edit', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@FetchStatesOnEdit','as' => 'fetchstatesonedit']);
Route::post('/fetch-cities-edit', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\UniversityController@FetchCitiesOnEdit','as' => 'fetchcitiesonedit']);
///////////////////////////////////////////////// INBOUND UNIVERSITY /////////////////////////////////////////////////////
Route::get('/manage-inbounduniversity', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundUniversityController@index','as' => 'manageinbounduniversity']);
Route::get('/add-inbounduniversity', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundUniversityController@create','as' => 'addinbounduniversity']);
Route::post('/store-inbounduniversity', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundUniversityController@store','as' => 'storeinbounduniversity']);
Route::get('/edit-inbounduniversity/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundUniversityController@edit','as' => 'editinbounduniversity']);
Route::post('/update-inbounduniversity', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\InboundUniversityController@update','as' => 'updateinbounduniversity']);

//////////////////////////////////////////// COURSES  /////////////////////////////////////
Route::get('/manage-courses', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@index','as' => 'managecourse']);
Route::get('/add-courses', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@create','as' => 'addcourse']);
Route::post('/store-courses', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@store','as' => 'storecourse']);
Route::get('/edit-courses/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@edit','as' => 'editcourse']);
Route::post('/update-courses', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@update','as' => 'updatecourse']);
Route::post('/loadDepartments', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@loadDepartments','as' => 'loadDepartments']);
Route::post('/loadPrograms', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@loadPrograms','as' => 'loadPrograms']);
Route::post('/editloadDepartments', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@editloadDepartments','as' => 'editloadDepartments']);
Route::post('/editloadPrograms', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CourseController@editloadPrograms','as' => 'editloadPrograms']);
//////////////////////////////////////////// Campuses /////////////////////////////////////
Route::get('/manage-campus', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CampusController@index','as' => 'managecampus']);
Route::get('/add-campus', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CampusController@create','as' => 'addcampus']);
Route::post('/store-campus', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CampusController@store','as' => 'storecampus']);
Route::get('/edit-campus/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CampusController@edit','as' => 'editcampus']);
Route::post('/update-campus', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\CampusController@update','as' => 'updatecampus']);
////////////////////////////////  Student Application Form /////////////////////////////////////////////////////
Route::get('/manage-student-application', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentApplicationController@index','as' => 'managestudentapplication']);
Route::get('/add-student-application', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentApplicationController@create','as' => 'addstudentapplication']);
Route::post('/departments', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\StudentApplicationController@getDepartments', 'as' => 'getDepartments']);
Route::post('/programs', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\StudentApplicationController@getPrograms', 'as' => 'getPrograms']);
Route::post('/get-eligibility-criteria',  ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\StudentApplicationController@getProgramDetails', 'as' => 'getProgramDetails']);
Route::post('/store-student-application', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentApplicationController@store','as' => 'storestudentapplication']);
Route::get('/edit-student-application/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentApplicationController@edit','as' => 'edistudentapplication']);
Route::post('/update-student-application', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\StudentApplicationController@update','as' => 'updatestudentapplication']);
Route::post('/validate-cgpa', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\StudentApplicationController@validateCgpa', 'as' => 'validateCgpa']);
Route::post('/Update-validate-cgpa', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\StudentApplicationController@UpdatevalidateCgpa', 'as' => 'UpdatevalidateCgpa']);
Route::post('/courses', ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\StudentApplicationController@getCoursesByProgram', 'as' => 'getcoursesbyprogram']);
//////////////////////////////////// signeduniversities //////////////////////////////////////////
Route::get('/manage-signed-universities', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\SigneduniversitiesController@index','as' => 'managesigneduniversity']);
Route::get('/add-signed-universities', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\SigneduniversitiesController@create','as' => 'addsigneduniversity']);
Route::post('/store-signed-universities', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\SigneduniversitiesController@store','as' => 'storesigneduniversity']);
Route::get('/edit-signed-universities/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\SigneduniversitiesController@edit','as' => 'editsigneduniversity']);
Route::post('/update-signed-universities', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\SigneduniversitiesController@update','as' => 'updatesigneduniversity']);

/////////////////////////////////////////////////////// NEWS & BLOGS ////////////////////////////////////
Route::get('/manage-news', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\NewsController@index','as' => 'managenews']);
Route::get('/add-news', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\NewsController@create','as' => 'addnews']);
Route::post('/store-news', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\NewsController@store','as' => 'storenews']);
Route::get('/edit-news/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\NewsController@edit','as' => 'editnews']);
Route::post('/update-news', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\NewsController@update','as' => 'updatenews']);

/////////////////////////////////////////////////////// Exchange Program Acceptance [OUTBOUND CATEGORY] ////////////////////////////////////
Route::get('/manage-exchange-program-acceptance', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\ExchangeProgramAcceptanceController@index','as' => 'manageexchangeprogram']);
Route::get('/add-exchange-program-acceptance', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ExchangeProgramAcceptanceController@create','as' => 'addexchangeprogram']);
Route::post('/store-exchange-program-acceptance', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ExchangeProgramAcceptanceController@store','as' => 'storeexchangeprogram']);
Route::get('/edit-exchange-program-acceptance/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ExchangeProgramAcceptanceController@edit','as' => 'editexchangeprogram']);
Route::post('/update-exchange-program-acceptance/{exchangeProgramAcceptance}', [
    'middleware' => ['auth'],
    'uses' => 'App\Http\Controllers\ExchangeProgramAcceptanceController@update',
    'as' => 'updatexchangeprogram'
]);
Route::get('/view-exchange-program-acceptance/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\ExchangeProgramAcceptanceController@show','as' => 'viewexchangeprogram']);
/////////////////////////////////////////////////////// VISA APPLICATION PROCESS [OUTBOUND CATEGORY]////////////////////////////////////
Route::get('/manage-visa-application', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\VisaApplicationController@index','as' => 'manageapplication']);
Route::get('/add-visa-application', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaApplicationController@create','as' => 'addapplication']);
Route::post('/store-visa-application', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaApplicationController@store','as' => 'storeapplication']);
Route::get('/edit-visa-application/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaApplicationController@edit','as' => 'editapplication']);
Route::post('/update-visa-application', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaApplicationController@update','as' => 'updateapplication']);
Route::get('/view-visa-application/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaApplicationController@show','as' => 'viewapplication']);
/////////////////////////////////////////////////////// VISA INTERVIEW Preparation [OUTBOUND CATEGORY]////////////////////////////////////
Route::get('/manage-interview', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\VisaInterviewPreparationController@index','as' => 'manageinterview']);
Route::get('/add-interview', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaInterviewPreparationController@create','as' => 'addinterview']);
Route::post('/store-interview', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaInterviewPreparationController@store','as' => 'storeinterview']);
Route::get('/edit-interview/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaInterviewPreparationController@edit','as' => 'editinterview']);
Route::post('/update-interview', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaInterviewPreparationController@update','as' => 'updateinterview']);
Route::get('/view-interview/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaInterviewPreparationController@show','as' => 'viewinterview']);
/////////////////////////////////////////////////////// Visa Status Tracking [OUTBOUND CATEGORY]////////////////////////////////////
Route::get('/manage-visa-status', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\VisaStatusTrackingController@index','as' => 'managevisastatus']);
Route::get('/add-visa-status', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaStatusTrackingController@create','as' => 'addmanagevisastatus']);
Route::post('/store-visa-status', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaStatusTrackingController@store','as' => 'storemanagevisastatus']);
Route::get('/edit-visa-status/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaStatusTrackingController@edit','as' => 'editmanagevisastatus']);
Route::post('/update-visa-status', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaStatusTrackingController@update','as' => 'updatemanagevisastatus']);
Route::get('/view-visa-status/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaStatusTrackingController@show','as' => 'viewmanagevisastatus']);

/////////////////////////////////////////////////////// FINAL TRAVEL PREPRATION [OUTBOUND CATEGORY]////////////////////////////////////
Route::get('/manage-final-travel', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\FinalTravelController@index','as' => 'managetravel']);
Route::get('/add-final-travel', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FinalTravelController@create','as' => 'addmanagetravel']);
Route::post('/store-final-travel', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FinalTravelController@store','as' => 'storetravel']);
Route::get('/edit-final-travel/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FinalTravelController@edit','as' => 'edittravel']);
Route::post('/update-final-travel', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FinalTravelController@update','as' => 'updatetravel']);
Route::get('/view-final-travel/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\FinalTravelController@show','as' => 'viewtravel']);

/////////////////////////////////////////////////////// VISA DOCUMENT CHECKLIST [OUTBOUND CATEGORY]////////////////////////////////////
Route::get('/manage-visa-document-checklist', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\VisaDocumentChecklistController@index','as' => 'managechecklist']);
Route::get('/add-visa-document-checklist', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaDocumentChecklistController@create','as' => 'addchecklist']);
Route::post('/store-visa-document-checklist', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaDocumentChecklistController@store','as' => 'storechecklist']);
Route::get('/edit-visa-document-checklist/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaDocumentChecklistController@edit','as' => 'editchecklist']);
Route::post('/update-visa-document-checklist', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaDocumentChecklistController@update','as' => 'updatechecklist']);
Route::get('/view-visa-document-checklist/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\VisaDocumentChecklistController@show','as' => 'viewchecklist']);

/////////////////////////////////////////////////////// Qualification Equivalence [INBOUND CATEGORY] ////////////////////////////////////
Route::get('/manage-qualification-equivalence', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\QualificationEquivalenceController@index','as' => 'manageequivalence']);
Route::get('/add-qualification-equivalence', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\QualificationEquivalenceController@create','as' => 'addequivalence']);
Route::post('/store-qualification-equivalence', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\QualificationEquivalenceController@store','as' => 'storeequivalence']);
Route::get('/edit-qualification-equivalence/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\QualificationEquivalenceController@edit','as' => 'editequivalence']);
Route::post('/update-qualification-equivalence', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\QualificationEquivalenceController@update','as' => 'updateequivalence']);
Route::get('/view-qualification-equivalence/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\QualificationEquivalenceController@show','as' => 'viewequivalence']);

///////////////////////////////////////////////////////  Eligibility & Admission Process [INBOUND CATEGORY] ////////////////////////////////////
Route::get('/manage-admission-and-eligibility-process', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\AdmissionProcessController@index','as' => 'manageadmission']);
Route::get('/add-admission-and-eligibility-process', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\AdmissionProcessController@create','as' => 'addadmission']);
Route::post('/store-admission-and-eligibility-process', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\AdmissionProcessController@store','as' => 'storeadmission']);
Route::get('/edit-admission-and-eligibility-process/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\AdmissionProcessController@edit','as' => 'editadmission']);
Route::post('/update-admission-and-eligibility-process', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\AdmissionProcessController@update','as' => 'updateadmission']);
Route::get('/view-admission-and-eligibility-process/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\AdmissionProcessController@show','as' => 'viewadmission']);

///////////////////////////////////////////////////////  HEC NOC Confirmation [INBOUND CATEGORY] ////////////////////////////////////
Route::get('/manage-hec-noc-confirmation', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\HecNocConfirmationController@index','as' => 'manageconfirmation']);
Route::get('/add-hec-noc-confirmation', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\HecNocConfirmationController@create','as' => 'addconfirmation']);
Route::post('/store-hec-noc-confirmation', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\HecNocConfirmationController@store','as' => 'storeconfirmation']);
Route::get('/edit-hec-noc-confirmation/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\HecNocConfirmationController@edit','as' => 'editconfirmation']);
Route::post('/update-hec-noc-confirmation', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\HecNocConfirmationController@update','as' => 'updateconfirmation']);
Route::get('/view-hec-noc-confirmation/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\HecNocConfirmationController@show','as' => 'viewconfirmation']);

//////////////////////  Embassy NOC & Visa Application [INBOUND CATEGORY] ///////////////////////////
Route::get('/manage-embassy-noc', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\EmbassyNOCController@index','as' => 'managenoc']);
Route::get('/add-embassy-noc', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\EmbassyNOCController@create','as' => 'addnoc']);
Route::post('/store-embassy-noc', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\EmbassyNOCController@store','as' => 'storenoc']);
Route::get('/edit-embassy-noc/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\EmbassyNOCController@edit','as' => 'editnoc']);
Route::post('/update-embassy-noc', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\EmbassyNOCController@update','as' => 'updatenoc']);
Route::get('/view-embassy-noc/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\EmbassyNOCController@show','as' => 'viewnoc']);

/////////////////////////////////  Travel Planning [INBOUND CATEGORY] //////////////////////////////////////////
Route::get('/manage-travel-planning', ['middleware' => ['auth'],'uses'=>'App\Http\Controllers\TravelPlanningController@index','as' => 'manageplanning']);
Route::get('/add-travel-planning', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\TravelPlanningController@create','as' => 'addplanning']);
Route::post('/store-travel-planning', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\TravelPlanningController@store','as' => 'storeplanning']);
Route::get('/edit-travel-planning/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\TravelPlanningController@edit','as' => 'editplanning']);
Route::post('/update-travel-planning', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\TravelPlanningController@update','as' => 'updateplanning']);
Route::get('/view-travel-planning/{id}', ['middleware' => ['auth'],'uses' =>'App\Http\Controllers\TravelPlanningController@show','as' => 'viewplanning']);


/////////////////////////////////// EMPLOYEE PORTAL ///////////////////////////////////////////////////////////
// Route::get('/employee-portal',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmployeeportalController@index', 'as' => 'employeeportal']);
// Route::get('/add-employee',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmployeeportalController@create', 'as' => 'addemployee']);
// Route::POST('/store-employee',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmployeeportalController@store', 'as' => 'storeemployee']);
// Route::get('/edit-employee/{id}',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmployeeportalController@edit', 'as' => 'editemployee']);
// Route::post('/update-employee',  ['middleware' => ['auth'], 'uses' => 'App\Http\Controllers\EmployeeportalController@update', 'as' => 'updateemployee']);
 /////<!--================================ EMPLOYEE SECTION DEPARTMENT =============================--> ///////////
Route::get('/Emp-department',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmpDepartmentController@index', 'as' => 'emp_department']);
Route::get('/add-Emp-department',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmpDepartmentController@create', 'as' => 'add_emp_department']);
Route::post('/store-Emp-department',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmpDepartmentController@store', 'as' => 'store_emp_department']);
Route::get('/edit-Emp-department/{id}',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmpDepartmentController@edit', 'as' => 'edit_emp_department']);
Route::post('/update-Emp-department',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\EmpDepartmentController@update', 'as' => 'update_emp_department']);
 /////<!--================================ EMPLOYEE SECTION ATTENDANCE =============================--> ///////////
 Route::get('/employee-attendance',  ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\AttendanceController@index', 'as' => 'manageattendance']);


// Google OAuth login
Route::get('/google-login', ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\GoogleCalendarController@login','as' => 'google.login'
]);

// OAuth callback
Route::get('/google-calendar/callback', ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\GoogleCalendarController@callback','as' => 'google.callback'
]);

// Show calendar events
Route::get('/google-events', ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\GoogleCalendarController@events','as' => 'google.events'
]);

Route::post('/google-create-meeting/{id}', ['middleware' => ['auth'],'uses' => 'App\Http\Controllers\GoogleCalendarController@createMeeting','as' => 'googlecreatemeeting'
]);
