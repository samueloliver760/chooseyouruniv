<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
class StudentController extends Controller
{    
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('home')]);
        }

        return view ('student.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);
        }

        $data['users'] = DB::table('table_user')
            ->where('user_id', 'LIKE', 'US-' . '%')
            ->orderByDesc('user_id')
            ->get();

        $data['roles'] = DB::table('table_role')
            ->select('role_name')
            ->where('role_id', '=', 'R-002')
            ->get();

        return view ('student.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('student.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'student_name.required' => __('masterdata.student_name_required'),
                'student_gender.required' => __('masterdata.student_gender.required'),
                'student_name.max' => __('masterdata.student_name.max'),
                'student_dob.required' => __('masterdata.student_dob.required'),
                'student_domicile.required' => __('masterdata.student_domicile.required'),
                'student_domicile.max' => __('masterdata.student_domicile.max'),
                'student_class.max' => __('masterdata.student_class.max'),
                'student_class.required' => __('masterdata.student_class.required'),     
                'student_graduate_year.required' => __('masterdata.sgy.required'),    
                'user_id.required' => __('masterdata.user_id_required'),
                'student_id.required' => __('masterdata.student_id.required'),
                'student_id.max' => __('masterdata.student_id.max'),
            );

            $rules = array(
                'student_id' => ['required', 'max:10'],
                'student_name' => ['required', 'max:100'],
                'student_gender' => ['required', 'not_in:0'],
                'student_dob' => ['required'],
                'student_domicile' => ['required', 'max:256'],
                'student_class' => ['required', 'max:10'],
                'student_graduate_year' => ['required'],
                'user_id' => 'required', 'not_in:0'
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $student_id = $request->input('student_id');
            $user_id = $request->input('user_id');
            $student_name = $request->input('student_name');
            $student_gender = $request->input('student_gender','not_in:0');
            $student_birthdate = $request->input('student_dob');
            $student_domicile = $request->input('student_domicile');
            $student_class = $request->input('student_class');
            $student_is_active = $request->input('student_is_active');
            $student_graduate_year = $request->input('student_graduate_year');
            
            $student = Student::create([
                'student_id' => $student_id,
                'user_id' => $user_id,
                'role_id' => 'R-002',
                'student_name' => $student_name,
                'student_gender' => $student_gender,
                'student_birthdate' => $student_birthdate,
                'student_domicile' => $student_domicile,
                'student_class' =>  $student_class,
                'student_graduate_year' => $student_graduate_year,
                'student_is_active' => $student_is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);
            $student->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_student'), 'intended_url' => route('student.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));

        }
    }
    
    public function edit($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);        
        }

        $data['student'] = Student::findOrFail($id);

        $data['users'] = DB::table('table_user')
        ->where('user_id', 'LIKE', 'US-' . '%')
        ->orderByDesc('user_id')
        ->get();

        return view ('student.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('student.index')]);

        }

        try {
            DB::beginTransaction();

            $message = array(
                'student_name.required' => __('masterdata.student_name_required'),
                'student_dob.required' => __('masterdata.student_dob.required'),
                'student_domicile.required' => __('masterdata.student_domicile.required'),
                'student_domicile.max' => __('masterdata.student_domicile.max'),
                'student_class.max' => __('masterdata.student_class.max'),
                'student_class.required' => __('masterdata.student_class.required'),     
                'student_graduate_year.required' => __('masterdata.sgy.required'),    
                'user_id.required' => __('masterdata.user_id_required'),
            );

            $rules = array(
                'student_name' => ['required', 'max:100'],
                'student_dob' => ['required'],
                'student_domicile' => ['required', 'max:256'],
                'student_class' => ['required', 'max:10'],
                'student_graduate_year' => ['required'],
                'user_id' => 'required', 'not_in:0'
            );

            $validator = Validator::make($request->all(), $rules, $message);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_user_id = $request->input('user_id');
            $new_student_name = $request->input('student_name');
            $new_student_gender = $request->input('student_gender');
            $new_student_birthdate = $request->input('student_dob');
            $new_student_domicile = $request->input('student_domicile');
            $new_student_class = $request->input('student_class');
            $new_student_graduate_year = $request->input('student_graduate_year');
            $new_student_is_active = $request->input('student_is_active');

            Student::findOrFail($id)->update([
                'user_id' => $new_user_id,
                'student_name' => $new_student_name,
                'student_gender' => $new_student_gender,
                'student_birthdate' => $new_student_birthdate,
                'student_domicile' => $new_student_domicile,
                'student_class' => $new_student_class,
                'student_graduate_year' => $new_student_graduate_year,
                'student_is_active' => $new_student_is_active,
                'updated_at' => Carbon::now()
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_student'), 'intended_url' => route('student.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::error($e);

        }
        
    }

    public function destroy ($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('student.index')]);
        }

        DB::beginTransaction();

        try {
            $post = Student::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_student'), 'intended_url' => route('student.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong.',
            ]);
        }
    }

    public function datatable() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('student.index')]);
        }
        
        $students =  Student::select('student_id','student_name', 'student_gender', 'student_class', 'student_graduate_year', 'student_is_active', 'created_at', 'updated_at');

     
        return DataTables::of($students) 
            ->addColumn('action', function ($student) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('student/' . $student->student_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$student->student_id.'" onclick="deleteStudent($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($role) {
                Carbon::setLocale(session('language_switched'));
                return $role->created_at ? with(new Carbon($role->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($role) {
                Carbon::setLocale(session('language_switched'));
                return $role->updated_at ? with(new Carbon($role->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
        }
    }

