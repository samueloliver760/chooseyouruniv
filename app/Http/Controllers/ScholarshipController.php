<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ScholarshipController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('scholarship.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('home')]);
        }

        return view ('scholarship.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('scholarship.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);
        }

        return view ('scholarship.create');
    }
       
    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('scholarship.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('scholarship.index')]);

        }

        $lastScholarship = Scholarship::select('scholarship_id')
                ->orderByDesc('scholarship_id')
                ->first();

            Log::info($lastScholarship);
            
            if ($lastScholarship) {
                $lastNumber = (int) substr($lastScholarship->scholarship_id,3);
                $nextnumber = $lastNumber + 1;
            }

            else {
                $nextnumber = 1;
            }
            $scholarshipId = 'SS-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'scholarship_type.required' => __('masterdata.scholarship_type_required'),
                'scholarship_type_desc.required' => __('masterdata.scholarship_type_desc_required'),
                'is_active.required' => __('masterdata.is_active_required'),
            );

            $rules = array(
                'scholarship_type' => ['required', 'max:256'],
                'scholarship_type_desc' => ['required', 'max:256'],
                'is_active' => ['required'],           
           
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }
            $scholarship_type = $request->input('scholarship_type');
            $scholarship_type_desc = $request->input('scholarship_type_desc');
            $is_active = $request->input('is_active');

            $scholarship = Scholarship::create([
                'scholarship_id' => $scholarshipId,
                'scholarship_type' => $scholarship_type,
                'scholarship_type_desc' => $scholarship_type_desc,
                'scholarship_is_active' => $is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $scholarship->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('scholarship.index')]);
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
        if (!$user || !$user->authorize('scholarship.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('scholarship.index')]);

        }

        $data['scholarship'] = Scholarship::findOrFail($id);

        $data['university'] = DB::table('table_university')
            ->select('table_university.university_id', 'table_university.university_name')
            ->get();

        return view('scholarship.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('scholarship.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('scholarship.index')]);

        }

        try {
            DB::beginTransaction();
            $messages = array(
                'scholarship_type.required' => __('masterdata.scholarship_type_required'),
                'scholarship_type_desc.required' => __('masterdata.scholarship_type_desc_required'),
                'is_active.required' => __('masterdata.is_active_required'),
            );

            $rules = array(
                'scholarship_type' => ['required', 'max:256'],
                'scholarship_type_desc' => ['required', 'max:256'],
                'is_active' => ['required'],           
           
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_scholarship_type = $request->input('scholarship_type');
            $new_scholarship_type_desc = $request->input('scholarship_type_desc');
            $new_is_active = $request->input('is_active');

            Scholarship::findOrFail($id)->update([
                'scholarship_type' => $new_scholarship_type,
                'scholarship_type_desc' => $new_scholarship_type_desc,
                'scholarship_is_active' => $new_is_active,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_roles'), 'intended_url' => route('scholarship.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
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
        if (!$user || !$user->authorize('scholarship.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('scholarship.index')]);
        }

        DB::beginTransaction();

        try {
            $post = Scholarship::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_roles'), 'intended_url' => route('scholarship.index')]);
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
        if (!$user || !$user->authorize('scholarship.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('scholarship.index')]);
        }
        
        $scholarships = DB::table('table_scholarship')
                ->select('table_scholarship.scholarship_id', 'table_scholarship.scholarship_type', 'table_scholarship.scholarship_type_desc','table_scholarship.scholarship_is_active', 'table_scholarship.created_at', 'table_scholarship.updated_at')
                ->get();

        return DataTables::of($scholarships) 
            ->addColumn('action', function ($shs) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('scholarship/' . $shs->scholarship_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$shs->scholarship_id.'" onclick="deleteScholarship($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($shs) {
                Carbon::setLocale(session('language_switched'));
                return $shs->created_at ? with(new Carbon($shs->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($shs) {
                Carbon::setLocale(session('language_switched'));
                return $shs->updated_at ? with(new Carbon($shs->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('scholarship_type_desc', function($shs) {
                 return strip_tags(Str::limit($shs->scholarship_type_desc, 50, '...'));
            })
            ->make(true);
        }
    }
