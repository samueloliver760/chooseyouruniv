<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;


class MajorController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('major.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('major')]);
        }

        return view ('major.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('major.create')) {           
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }
    
        return view ('major.create');
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('major.create')) {           
             return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('major.index')]);
        }

        try {
            DB::beginTransaction();

            $lastMajor = Major::select('major_id')
                ->orderByDesc('major_id')
                ->first();

            Log::info($lastMajor);
            
            if ($lastMajor) {
                $lastNumber = (int) substr($lastMajor->major_id,3);
                $nextnumber = $lastNumber + 1;
            }

            else {
                $nextnumber = 1;
            }
            $major_id = 'MY-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

            $messages = array(
                'major_name.required' => __('masterdata.major_name_required'),
                'major_field.required' => __('masterdata.major_field_required'),
                'is_active.required' => __('masterdata.is_active_required'),
                'major_field.max' => __('masterdata.major_field_max'),

            );

            $rules = array(
                'major_name' => ['required', 'max:255'],
                'major_field' => ['required', 'not_in:0'],
                'is_active' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $major_name = $request->input('major_name');
            $major_field = $request->input('major_field');
            $major_is_active = $request->input('is_active');
        
            $major = Major::create([
                'major_id' => $major_id,
                'major_name' => $major_name,
                'major_field' => $major_field,
                'major_is_active' => $major_is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);
            $major->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_student'), 'intended_url' => route('major.index')]);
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
        if (!$user || !$user->authorize('major.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('major.index')]);

        }

        $data['major'] = Major::findorFail($id);

        return view('major.edit', $data);
    }

   public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('major.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('major.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'major_name.required' => __('masterdata.major_name_required'),
                'major_field.required' => __('masterdata.major_field_required'),
                'is_active.required' => __('masterdata.is_active_required'),
                'major_field.max' => __('masterdata.major_field_max'),
            );

            $rules = array(
                'major_name' => ['required', 'max:255'],
                'major_field' => ['required', 'max:50'],
                'is_active' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_major_name = $request->input('major_name');
            $new_major_field = $request->input('major_field');
            $new_major_is_active = $request->input('is_active');


            Major::findOrFail($id)->update([
                'major_name' => $new_major_name,
                'major_field' => $new_major_field,
                'major_is_active' => $new_major_is_active,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_roles'), 'intended_url' => route('major.index')]);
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
        if (!$user || !$user->authorize('major.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('major.index')]);
        }

        DB::beginTransaction();

        try {
            $post = Major::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_roles'), 'intended_url' => route('major.index')]);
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
        if (!$user || !$user->authorize('major.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('major.index')]);
        }
        
        $majors = DB::table('table_major')
                  ->select('table_major.major_id', 'table_major.major_name', 'table_major.major_field', 'table_major.major_is_active', 'table_major.created_at', 'table_major.updated_at')
                  ->get();

            
        return DataTables::of($majors) 
            ->addColumn('action', function ($major) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('major/' . $major->major_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$major->major_id.'" onclick="deleteMajor($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($major) {
                Carbon::setLocale(session('language_switched'));
                return $major->created_at ? with(new Carbon($major->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($major) {
                Carbon::setLocale(session('language_switched'));
                return $major->updated_at ? with(new Carbon($major->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
        }
    }
