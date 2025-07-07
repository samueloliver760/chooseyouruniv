<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('role.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('home')]);
        }

        return view ('role.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('role.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);

        }

        return view ('role.create');
    }
       
    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('role.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('role.index')]);

        }

        $lastRole = Role::select('role_id')
            ->orderByDesc('role_id')
            ->first();

        if ($lastRole) {
            $lastNumber = (int) substr($lastRole->role_id,2);
            $nextnumber = $lastNumber + 1;
        }

        else {
            $nextnumber = 1;
        }
        $role_id = 'R-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'role_name.required' => __('masterdata.role_name_required'),
                'role_display.required' => __('masterdata.role_display_required'),
                'role_desc.required' => __('masterdata.role_desc_required'),
                'role_name.max' => __('masterdata.role_name_max'),
                'role_desc.max' => __('masterdata.role_desc_max'),
                'role_display.max' => __('masterdata.role_display_max'),
            );

            $rules = array(
                'role_name' => ['required', 'max:12'],
                'role_display' => ['required', 'max:12'],
                'role_desc' => ['required', 'max:256'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $role_name = $request->input('role_name');
            $role_desc = $request->input('role_desc');
            $role_display = $request->input('role_display');

            $role = Role::create([
                'role_id' => $role_id,
                'role_name' => $role_name,
                'role_display' => Str::upper($role_display),
                'role_desc' => $role_desc,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $role->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('role.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));

        }
    }

    public function edit($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('role.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);

        }

        $data['role'] = Role::findOrFail($id);

        return view('role.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('role.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'role_name.required' => __('masterdata.role_name_required'),
                'role_display.required' => __('masterdata.role_display_required'),
                'role_desc.required' => __('masterdata.role_desc_required'),
                'role_name.max' => __('masterdata.role_name_max'),
                'role_desc.max' => __('masterdata.role_desc_max'),
                'role_display.max' => __('masterdata.role_display_max'),
            );

            $rules = array(
                'role_name' => ['required', 'max:12'],
                'role_display' => ['required', 'max:12'],
                'role_desc' => ['required', 'max:256'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_role_name = $request->input('role_name');
            $new_role_desc = $request->input('role_desc');
            $new_role_display = $request->input('role_display');


            Role::findOrFail($id)->update([
                'role_name' => $new_role_name,
                'role_display' => $new_role_display,
                'role_desc' => $new_role_desc,
                'updated_at' => Carbon::now()
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_roles'), 'intended_url' => route('role.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage(),
            ]);
        }
        
    }

    public function destroy ($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('role.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);
        }

        DB::beginTransaction();

        try {
            $post = Role::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_roles'), 'intended_url' => route('role.index')]);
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
        if (!$user || !$user->authorize('role.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);
        }
        
        $roles = Role::select('role_id','role_name', 'role_display', 'role_desc', 'created_at', 'updated_at');
        
        return DataTables::of($roles) 
            ->addColumn('action', function ($role) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('role/' . $role->role_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$role->role_id.'" onclick="deleteRole($(this));">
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

