<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class TeacherController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('teacher.index')) {         
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('home')]);           
        }

        return view ('teacher.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('teacher.create')) {     
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);
        }

        $data['users'] = DB::table('table_user')
            ->where('user_id', 'LIKE', 'UT-' . '%')
            ->orderByDesc('user_id')
            ->get();

        return view ('teacher.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('teacher.create')) {  
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('teacher.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'teacher_name.required' => __('masterdata.teacher_name_required'),
                'teacher_gender.required' => __('masterdata.teacher_gender_required'),
                'teacher_status.required' => __('masterdata.teacher_status_required'),
                'teacher_name.max' => __('masterdata.teacher_name_max'),
                'teacher_birthdate.required' => __('masterdata.teacher_dob_required'),
                'teacher_domicile.required' => __('masterdata.teacher_domicile_required'),
                'teacher_domicile.max' => __('masterdata.teacher_domicile_max'),  
                'user_id.required' => __('masterdata.user_id_required'),
                'teacher_id.required' => __('masterdata.teacher_id_required'),
                'teacher_id.max' => __('masterdata.teacher_id_max'),
            );

            $rules = array(
                'teacher_id' => ['required', 'max:10'],
                'teacher_name' => ['required', 'max:100'],
                'teacher_gender' => ['required', 'not_in:0'],
                'teacher_birthdate' => ['required'],
                'teacher_domicile' => ['required', 'max:256'],
                'teacher_status' => ['required', 'not_in:0'],
                'user_id' => 'required', 'not_in:0'
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $teacher_id = $request->input('teacher_id');
            $user_id = $request->input('user_id');
            $teacher_name = $request->input('teacher_name');
            $teacher_gender = $request->input('teacher_gender');
            $teacher_birthdate = $request->input('teacher_birthdate');
            $teacher_status = $request->input('teacher_status');
            $teacher_domicile = $request->input('teacher_domicile');
            $teacher_is_active = $request->input('teacher_is_active');
            
            $teacher = Teacher::create([
                'teacher_id' => $teacher_id,
                'user_id' => $user_id,
                'role_id' => 'R-003',
                'teacher_name' => $teacher_name,
                'teacher_gender' => $teacher_gender,
                'teacher_status' => $teacher_status,
                'teacher_birthdate' => $teacher_birthdate,
                'teacher_domicile' => $teacher_domicile,
                'teacher_is_active' => $teacher_is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);
            $teacher->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_student'), 'intended_url' => route('teacher.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));

        }
    }

    public function edit($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('teacher.edit')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('teacher.index')]);        
        }

        $data['teacher'] = Teacher::findOrFail($id);

        $data['users'] = DB::table('table_user')
        ->where('user_id', 'LIKE', 'UT-' . '%')
        ->orderByDesc('user_id')
        ->get();

        return view ('teacher.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('teacher.edit')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('teacher.index')]);

        }

        try {
            DB::beginTransaction();

            $message = array(
                'teacher_name.required' => __('masterdata.teacher_name_required'),
                'teacher_gender.required' => __('masterdata.teacher_gender_required'),
                'teacher_status.required' => __('masterdata.teacher_status_required'),
                'teacher_name.max' => __('masterdata.teacher_name_max'),
                'teacher_birthdate.required' => __('masterdata.teacher_dob_required'),
                'teacher_domicile.required' => __('masterdata.teacher_domicile_required'),
                'teacher_domicile.max' => __('masterdata.teacher_domicile_max'),  
                'user_id.required' => __('masterdata.user_id_required'),
            );

            $rules = array(
                'teacher_name' => ['required', 'max:100'],
                'teacher_gender' => ['required', 'not_in:0'],
                'teacher_birthdate' => ['required'],
                'teacher_domicile' => ['required', 'max:256'],
                'teacher_status' => ['required', 'not_in:0'],
                'user_id' => 'required', 'not_in:0'
            );

            $validator = Validator::make($request->all(), $rules, $message);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_teacher_id = $request->input('teacher_id');
            $new_user_id = $request->input('user_id');
            $new_teacher_name = $request->input('teacher_name');
            $new_teacher_gender = $request->input('teacher_gender');
            $new_teacher_birthdate = $request->input('teacher_birthdate');
            $new_teacher_domicile = $request->input('teacher_domicile');
            $new_teacher_status = $request->input('teacher_status');
            $new_teacher_is_active = $request->input('teacher_is_active');
            
            Teacher::findOrFail($id)->update([
                'teacher_id' => $new_teacher_id,
                'user_id' => $new_user_id,
                'teacher_name' => $new_teacher_name,
                'teacher_gender' => $new_teacher_gender,
                'teacher_status' => $new_teacher_status,
                'teacher_birhdate' => $new_teacher_birthdate,
                'teacher_domicile' => $new_teacher_domicile,
                'teacher_is_active' => $new_teacher_is_active,
                'updated_at' => Carbon::now()
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_student'), 'intended_url' => route('teacher.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::error($e);

        }
        
    }

    public function destroy ($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('teacher.destroy')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('teacher.index')]);
        }

        DB::beginTransaction();

        try {
            $post = Teacher::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_user'), 'intended_url' => route('teacher.index')]);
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
        if (!$user || !$user->authorize('teacher.index')) {     
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('teacher.index')]);
        }
        
        $teachers =  Teacher::select('teacher_id','teacher_name', 'teacher_gender', 'teacher_status', 'teacher_is_active', 'created_at', 'updated_at');

     
        return DataTables::of($teachers) 
            ->addColumn('action', function ($teacher) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('teacher/' . $teacher->teacher_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$teacher->teacher_id.'" onclick="deleteTeacher($(this));">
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

