<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdmissionPathController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('admission_path.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('admission_path')]);
        }

        return view ('admission_path.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('admission_path.create')) {           
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }
    
        return view ('admission_path.create');
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('admission_path.create')) {           
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        try {
            DB::beginTransaction();

            $lastAP = AdmissionPath::select('admission_path_id')
                ->orderByDesc('admission_path_id')
                ->first();
            
            if ($lastAP) {
                $lastNumber = (int) substr($lastAP->admission_path_id,3);
                $nextnumber = $lastNumber + 1;
            }

            else {
                $nextnumber = 1;
            }
            $apId = 'AP-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

            $messages = array(
                'admission_path_type.required' => __('masterdata.admission_path_type_required'),
                'university_type.required' => __('masterdata.university_type_required'),
                'admission_path_desc.required' => __('masterdata.admission_desc_required'),
                'is_active.required' => __('masterdata.is_active_required'),

            );

            $rules = array(
                'admission_path_type' => ['required', 'max:255'],
                'university_type' => ['required', 'not_in:0'],
                'admission_path_desc' => ['required'],
                'is_active' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $admission_path_type = $request->input('admission_path_type');
            $university_type = $request->input('university_type');
            $admission_path_desc = $request->input('admission_path_desc');
            $ap_is_active = $request->input('is_active');
        
            $ap = AdmissionPath::create([
                'admission_path_id' => $apId,
                'admission_path_type' => $admission_path_type,
                'university_type' => $university_type,
                'admission_path_desc' => $admission_path_desc,
                'admission_path_is_active' =>$ap_is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);
            $ap->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_student'), 'intended_url' => route('admission_path.index')]);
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
        if (!$user || !$user->authorize('admission_path.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('admission_path.index')]);

        }

        $data['admission_path'] = AdmissionPath::findorFail($id);

        return view('admission_path.edit', $data);
    }

   public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('admission_path.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('admission_path.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'admission_path_type.required' => __('masterdata.admission_path_type_required'),
                'university_type.required' => __('masterdata.university_type_required'),
                'admission_path_desc.required' => __('masterdata.admission_desc_required'),
            );

            $rules = array(
                'admission_path_type' => ['required', 'max:255'],
                'university_type' => ['required', 'not_in:0'],
                'admission_path_desc' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_admission_path_type = $request->input('admission_path_type');
            $new_university_type = $request->input('university_type');
            $new_admission_path_desc = $request->input('admission_path_desc');
            $new_ap_is_active = $request->input('is_active');


            AdmissionPath::findOrFail($id)->update([
                'admission_path_type' => $new_admission_path_type,
                'university_type' => $new_university_type,
                'admission_path_desc' => $new_admission_path_desc,
                'admission_path_is_active' =>$new_ap_is_active,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_roles'), 'intended_url' => route('admission_path.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::info($e);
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
        if (!$user || !$user->authorize('admission_path.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('admission_path.index')]);
        }

        DB::beginTransaction();

        try {
            $post = AdmissionPath::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_roles'), 'intended_url' => route('admission_path.index')]);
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
        if (!$user || !$user->authorize('admission_path.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('admission_path.index')]);
        }
        
        $aps = DB::table('table_admission_path')
                  ->select('table_admission_path.admission_path_id', 'table_admission_path.university_type','table_admission_path.admission_path_type', 'table_admission_path.admission_path_desc', 'table_admission_path.admission_path_is_active', 'table_admission_path.created_at', 'table_admission_path.updated_at')
                  ->get();

            
        return DataTables::of($aps) 
            ->addColumn('action', function ($ap) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('admission_path/' . $ap->admission_path_id  . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$ap->admission_path_id .'" onclick="deleteAP($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })
            ->editColumn('created_at', function ($ap) {
                Carbon::setLocale(session('language_switched'));
                return $ap->created_at ? with(new Carbon($ap->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($ap) {
                Carbon::setLocale(session('language_switched'));
                return $ap->updated_at ? with(new Carbon($ap->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('admission_path_desc', function($ap) {
                 return strip_tags(Str::limit($ap->admission_path_desc, 100, '...'));
            })
            ->make(true);
        }
    }
