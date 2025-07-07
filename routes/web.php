<?php

use App\Http\Controllers\AdmissionPathController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ConsultNoteController;
use App\Http\Controllers\ConsultScheduleController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\LogFilterAwalController;
use App\Http\Controllers\LogHaversineController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogTopsisController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\PasswordLogController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ResultRecommendationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ScheduledConsultController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ScoreReqScholarship;
use App\Http\Controllers\ScoreReqScholarshipController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPreferenceController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UnivAdmissionPathController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UniversityTypeController;
use App\Http\Controllers\UnivMajorController;
use App\Http\Controllers\UnivScholarshipController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeightLogController;
use App\Models\AdmissionPath;
use App\Models\ConsultSchedule;
use App\Models\PasswordReset;
use App\Models\ResultRecommendation;
use App\Models\Role;
use App\Models\Scholarship;
use App\Models\UniversityType;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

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

Route::middleware(['guest'])->group(function() {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/', [LoginController::class, 'login']);
});


Route::middleware(['auth'])->group(function() {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

/*Untuk yang lupa kata kunci */
    Route::get('/reset-request', function() {
        return view('reset_email');
    })->middleware('guest')->name('password.request');

    Route::post('/reset-request', function(Request $request) {
        $request->validate([
            'user_email' => 'required|email'
        ], [
            'user_email.required' => __('message.email_required_error'),
        ]);

        $status = Password::sendResetLink(
            ['user_email' => $request->user_email]
        );

        if ($status === Password::RESET_LINK_SENT) {
            $user = DB::table('table_user')
                ->where('user_email', $request->user_email)
                ->first();
                
            if ($user) {
                DB::table('table_password_resets')
                    ->where('email', $request->user_email)
                    ->update([
                        'user_id' => $user->user_id,
                        'role_id' => $user->user_role_id,
                    ]);
            }
            
            return back()->with(['status' => __('passwords.send')]);
        }

        return back()->withErrors(['user_email' => __($status)]);

    })->middleware('guest')->name('password.email');

    Route::get('/reset-password/{token}', function($token) {
        return view('forget-password', ['token', $token]);
    })->middleware('guest')->name('password.reset');

    Route::post('/reset-password', function(Request $request) {
        $request->validate([
            'token' => 'required',
            'user_email' => 'required|email',
            'password' => 'required_with:password_confirmation|min:6|same:password_confirmation',
            'password_confirmation' => 'min:6'
        ], [
            'password.min' =>  __('message.password_min'),
            'password.required_with' =>  __('message.required_with'),
            'password.same' => __('message.same_password'),
            'passcon.min' => __('message.passcon_min'),
        ]);

        $status = Password::reset(
            [
                'user_email' => $request->user_email,
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
                'token' => $request->token,
            ],

            function ($user, $password) {
                $user->forceFill([
                    'user_password' => Hash::make($password)
                ])->save();
                event(new PasswordReset());    
            }
        );
        
        if ($status === Password::PASSWORD_RESET) {
            $passwordReset =  DB::table('table_user')
                ->where('user_email', $request->email)
                ->value('user_id');

            DB::table('table_user')
            ->where('user_id', $passwordReset)
            ->update([
                'updated_at' => Carbon::now(),
            ]);
            return redirect()->route('login')->with('status', __($status));
        }

        return back()->withErrors(['user_email' => [__($status)]]);
    })->middleware('guest')->name('password.update');

/* Untuk testing email */
    Route::get('/test-mail', function () {
        Mail::raw('Test 1 2 3', function ($message) {
            $message->to('samueloliver760@gmail.com')
                ->subject('Testing');
        });
        return 'Mail sent !';
    });

/*Untuk ganti bahasa */
    Route::post('/language-switch', [LocalizationController::class, 'langaugeSwitch'])->name('language.switch');

/*Untuk tes koneksi ke DB*/
    Route::get('/dbcon', function() {
        return view('dbcon');
    });

/* Configuration */
    Route::resource('/role', RoleController::class);
    Route::post('/role', [RoleController::class, 'store']);

    Route::resource('/user', UserController::class);
    Route::post('/user', [UserController::class, 'store']);

/* Master Data */
    Route::resource('/student', StudentController::class);
    Route::post('/student', [StudentController::class, 'store']);

    Route::resource('/teacher', TeacherController::class);
    Route::post('/teacher', [TeacherController::class, 'store']);

    Route::resource('/province', ProvinceController::class);
    Route::post('/province', [ProvinceController::class, 'store']);

    Route::resource('/city', CityController::class);
    Route::post('/city', [CityController::class, 'store']);

    Route::resource('/major', MajorController::class);
    Route::post('/major', [MajorController::class, 'store']);

    Route::resource('/univ_major', UnivMajorController::class);
    Route::post('/univ_major', [UnivMajorController::class, 'store']);

    Route::resource('/scholarship', ScholarshipController::class);
    Route::post('/scholarship', [ScholarshipController::class, 'store']);

    Route::resource('/univ_scholarship', UnivScholarshipController::class);
    Route::post('/univ_scholarship', [UnivScholarshipController::class, 'store']);

    Route::resource('/university', UniversityController::class);
    Route::post('/university', [UniversityController::class, 'store']);

    Route::resource('/admission_path', AdmissionPathController::class);
    Route::post('/admission_path', [AdmissionPathController::class, 'store']);

    Route::resource('/univ_admission_path', UnivAdmissionPathController::class);
    Route::post('/univ_admission_path', [UnivAdmissionPathController::class, 'store']);



    Route::resource('/schedule_availability', AvailabilityController::class);
    Route::post('/schedule_availability', [AvailabilityController::class, 'store']);

/* Fitur ke-3 */
    Route::resource('/consult_note', ConsultNoteController::class);
    Route::post('/consult_note', [ConsultNoteController::class, 'store']);
    Route::get('/consult_note/{id}/view', [ConsultNoteController::class, 'view']);

/* Fitur ke-2 */
    Route::get('/consult_schedule', [ConsultScheduleController::class, 'index']);
    Route::get('/consult_schedule/show', [ConsultScheduleController::class, 'showAvailable']);
    Route::post('/consult_schedule/store', [ConsultScheduleController::class, 'store']);
    Route::get('/scheduled_consult', [ScheduledConsultController::class, 'index']);

    Route::post('/consult_schedule/accept/{schedule_id}/{availability_id}', [ScheduledConsultController::class, 'accept']);
    Route::post('/consult_schedule/cancel/{schedule_id}/{availability_id}', [ScheduledConsultController::class, 'cancel']);
    Route::post('/consult_schedule/unavailable/{schedule_id}/{availability_id}', [ScheduledConsultController::class, 'unavailable']);
    Route::post('/consult_schedule/finish/{schedule_id}/{availability_id}', [ScheduledConsultController::class, 'finish']);

/* Untuk mendapatkan informasi */
    Route::get('/get_schedule_info/{schedule_id}', [ConsultNoteController::class, 'getData']);
    Route::get('/get_city_info/{city_id}', [UniversityController::class, 'getCityData']);
    Route::get('/get_city_info_lk/{city_id}', [RecommendationController::class, 'getCityDatalk']);

/* Fitur ke-1 */
    Route::get('/calculation_rs', [RecommendationController::class, 'index']);
    Route::get('/calculatior_rs/filtering', [RecommendationController::class, 'step1']);
    Route::post('/calculatior_rs/filtering', [RecommendationController::class, 'post1'])->name('after_step1');
    Route::get('/calculation_rs/category', [RecommendationController::class, 'category'])->name('categoryPage');
    Route::post('/calculation_rs/category', [RecommendationController::class, 'postCategory'])->name('after_category');
    Route::get('/calculation_rs/filtering/confirmation', [RecommendationController::class,'confirm'])->name('confirmationPage');
    Route::post('/calculation_rs/filtering/confirmation', [RecommendationController::class,'postConfirm'])->name('afterConfirmation');

    Route::get('/calculation_rs/result_report', [RecommendationController::class, 'topsisResult'])->name('topsisResult');
    Route::get('/calculation_rs/{session_id}/{student_id}/topsis_calc', [RecommendationController::class, 'topsisCalcDetail']);
    Route::get('/view/{university_id}/{session_id}', [RecommendationController::class, 'university_detail']);

    Route::get('/calculation_rs/log_awal', [LogFilterAwalController::class, 'index']);
    Route::get('/calculation_rs/log_haversine', [LogHaversineController::class, 'index']);
    Route::get('/calculation_rs/log_topsis', [LogTopsisController::class, 'index']);
    Route::get('/calculation_rs/log_student_preference', [StudentPreferenceController::class,'index']);

/* Data table */
    Route::post('/datatable/role', [RoleController::class, 'datatable']);
    Route::post('/datatable/user', [UserController::class, 'datatable']);
    Route::post('/datatable/student',[StudentController::class, 'datatable']);
    Route::post('/datatable/teacher', [TeacherController::class, 'datatable']);
    Route::post('/datatable/availability', [AvailabilityController::class, 'datatable']);
    Route::post('/datatable/consult_note', [ConsultNoteController::class, 'datatable']);
    Route::post('/datatable/region', [ProvinceController::class, 'datatable']);
    Route::post('/datatable/city', [CityController::class, 'datatable']);
    Route::post('/datatable/major', [MajorController::class, 'datatable']);
    Route::post('/datatable/univ_major', [UnivMajorController::class, 'datatable']);
    Route::post('/datatable/university', [UniversityController::class, 'datatable']);
    Route::post('/datatable/scholarship', [ScholarshipController::class, 'datatable']);
    Route::post('/datatable/univ_scholarship', [UnivScholarshipController::class, 'datatable']);
    Route::post('/datatable/admission_path', [AdmissionPathController::class, 'datatable']);
    Route::post('/datatable/univ_admission_path', [UnivAdmissionPathController::class, 'datatable']);
    Route::post('/datatable/univ_filter', [RecommendationController::class, 'univ_filter_datatable']);
    Route::post('/datatable/logFilterAwal', [LogFilterAwalController::class, 'datatable']);
    Route::post('/datatable/logHaversine', [LogHaversineController::class, 'datatable']);
    Route::post('/datatable/logTopsis', [LogTopsisController::class, 'datatable']);
    Route::post('/datatable/logStudentPreference', [StudentPreferenceController::class, 'datatable']);


