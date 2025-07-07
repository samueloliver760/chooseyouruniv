<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('user.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('home')]);
        }

        return view ('user.index');
    }

    public function create() {
        $currentRole = Auth::user()->user_role_id;

        if ($currentRole === 'R-001') {
            $data['roles'] = DB::table('table_role')
            ->select('role_id', 'role_name')
            ->get();
        }

        else {
            $data['roles'] = DB::table('table_role')
            ->select('role_id', 'role_name')
            ->whereIn('role_name', ['Teacher', 'Student'])
            ->get();
        }

        Log::info($currentRole);
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('user.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('user.index')]);
        }

        return view ('user.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('user.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('user.index')]);

        }
        $prefixMap = [
            'R-001' => 'UA',
            'R-002' => 'US',
            'R-003' => 'UT',
        ];

        $roleId = $request->input('role_id');
        Log::info($roleId);
        $prefix = $prefixMap[$roleId] ?? 'UX';
        $fullPrefix = $prefix . '-';

        $lastUser = DB::table('table_user')
            ->where('user_id', 'LIKE', $fullPrefix . '%')
            ->orderByDesc('user_id')
            ->first();

        $nextnumber = $lastUser 
            ? ((int) substr($lastUser->user_id, strlen($fullPrefix))) + 1
            : 1;

        
        $user_id = $fullPrefix . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

        
        try {
            DB::beginTransaction();

            $messages = array(
                'user_name.required' => __('masterdata.user_name_required'),
                'user_email.required' => __('masterdata.user_email_required'),
                'user_email.regex' => 'Format email salah',
                'user_password.same' => __('message.same_password'),
                'user_password_confirm.min' => __('message.passcon_min'),
                'user_is_suspended_required' => __('masterdata.user_is_suspended_required'),
                'user_is_active_required' => __('masterdata.user_is_active_required'),
            );

            $rules = array(
                'user_name' => ['required', 'max:256'],
                'user_email' => ['required', 'regex:/[a-zA-Z0-9]+@(gmail\.com|teachers\.trimulia\.sch\.id|students\.trimulia\.sch\.id)/'],
                'role_id' => ['required', 'not_in:0'],
                'user_password' => ['nullable', 'min:6', 'same:user_password_confirm'],
                'user_password_confirm' => ['nullable', 'min:6', 'same:user_password'],
                'user_is_suspended' => ['required'],
                'user_is_active' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $user_name = $request->input('user_name');
            $user_email = $request->input('user_email');
            $user_role_name = $request->input('role_id');
            $user_password = Hash::make($request->input('user_password'));
            $user_is_suspended = $request->input('user_is_suspended');
            $user_is_active = $request->input('user_is_active');

            $user = User::create([
                'user_id' => $user_id,
                'user_name' => $user_name,
                'user_email' => $user_email,
                'user_role_id' => $user_role_name,
                'user_password' => $user_password,
                'user_is_suspended' => $user_is_suspended,
                'user_is_active' => $user_is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $user->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_new_user'), 'intended_url' => route('user.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
        
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(), // Shows actual error
            ]);
        }
        
        
    }

    public function edit($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('user.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('user.index')]);

        }

        $data['user'] = User::findOrFail($id);

        $currentRole = Auth::user()->user_role_id;

        if ($currentRole === 'R-001') {
            $data['roles'] = DB::table('table_role')
            ->select('role_id', 'role_name')
            ->get();
        }

        else {
            $data['roles'] = DB::table('table_role')
            ->select('role_id', 'role_name')
            ->whereIn('role_name', ['Teacher', 'Student'])
            ->get();
        }

        return view('user.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('user.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('user.index')]);

        }

        try {
            DB::beginTransaction();

            $message = array(
                'user_name.required' => __('masterdata.user_name_required'),
                'user_email.required' => __('masterdata.user_email_required'),
                'user_email.regex' => 'Format email salah',
                'user_password.min' =>  __('message.password_min'),
                'user_password.required_with' =>  __('message.required_with'),
                'user_password.same' => __('message.same_password'),
                'user_password_confirm.min' => __('message.passcon_min'),
            );

            $rules = array(
                'user_name' => ['required', 'max:256'],
                'user_email' => ['required', 'regex:/[a-zA-Z0-9]+@(gmail\.com|teachers\.trimulia\.sch\.id|students\.trimulia\.sch\.id)/'],
                'role_id' => ['required', 'not_in:0'],
                'user_change_password' => ['required'],
            );

            if ($request->change_password == '1') {
                $rules['user_password'] = ['required', 'min:6', 'same:user_password_confirm'];
                $rules['user_password_confirm'] = ['required','min:6'];
            }

            $validator = Validator::make($request->all(), $rules, $message);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_user_name = $request->input('user_name');
            $new_user_email = $request->input('user_email');
            $new_role_name = $request->input('role_id');
            $new_role_is_suspended = $request->input('user_is_suspended');
            $new_role_is_activated = $request->input('user_is_activated');

            $user = User::findOrFail($id);

            $new_password = $request->user_change_password == 1 ? Hash::make($request->input('user_password')) : $user->user_password; 

            User::findOrFail($id)->update([
                'user_name' => $new_user_name,
                'user_email' => $new_user_email,
                'user_role_id' => $new_role_name,
                'user_password' => $new_password,
                'user_is_suspended' => $new_role_is_suspended,
                'user_is_activated' => $new_role_is_activated,
                'updated_at' => Carbon::now()
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_user'), 'intended_url' => route('user.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();

        }
        
    }

    public function destroy ($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('user.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('user.index')]);
        }

        DB::beginTransaction();

        try {
            $post = User::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_user'), 'intended_url' => route('user.index')]);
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
        if (!$user || !$user->authorize('user.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('user.index')]);
        }
        
        $users = DB::table('table_user')
            ->join('table_role', 'user_role_id', '=', 'role_id')
            ->select('table_user.*', 'table_role.role_name')
            ->get();
        
        return DataTables::of($users) 
            ->addColumn('action', function ($user) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('user/' . $user->user_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$user->user_id.'" onclick="deleteUser($(this));">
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



