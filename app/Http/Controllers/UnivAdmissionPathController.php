<?php

namespace App\Http\Controllers;

use App\Models\UnivAdmissionPath;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class UnivAdmissionPathController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_admission_path.index')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('home')]);
        }

        return view ('univ_admission_path.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_admission_path.create')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_admission_path.index')]);
        }

        $data['university'] = DB::table('table_university')
            ->select('table_university.university_id', 'table_university.university_name')
            ->get();

        $data['admission_path'] = DB::table('table_admission_path') 
            ->select('table_admission_path.admission_path_id', 'table_admission_path.admission_path_type')
            ->get();
        
        return view ('univ_admission_path.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_admission_path.create')) {  
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('univ_admission_path.index')]);

        }

        try {
            DB::beginTransaction();

            $lastUAP = UnivAdmissionPath::select('univap_id')
                ->orderByDesc('univap_id')
                ->first();
            
            if ($lastUAP) {
                $lastNumber = (int) substr($lastUAP->univap_id ,3);
                $nextnumber = $lastNumber + 1;
            }

            else {
                $nextnumber = 1;
            }
            $uapId = 'AD-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

            $messages = array(
                'admission_path_name.required' => __('masterdata.admission_path_name_required'),
                'university_name.required' => __('masterdata.univesity_id_required'),
                'admission_type_name.required' => __('masterdata.admission_type_name_required'),
                'is_active.required' => __('masterdata.is_active_required'),
                'admission_path_desc.required' => __('masterdata.admission_desc_required'),
                'admission_path_name.max' => __('masterdata.admission_path_name_max'),
                'admission_path_web.required' => __('masterdata.admission_path_web_required'),
            );

            $rules = array(
                'admission_path_name' => ['required', 'max:256'],
                'university_name' => ['required', 'not_in:0'],
                'admission_type_name' => ['required', 'not_in:0'],
                'admission_path_desc' => ['required'],
                'is_active' => ['required'],           
                'admission_path_web' => ['required'],
            );
            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $umiv_admission_path_name = $request->input('admission_path_name');
            $university_id = $request->input('university_name');
            $admission_path_id =  $request->input('admission_type_name');
            $unv_admission_path_desc = $request->input('admission_path_desc');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $test_date = $request->input('test_date');
            $annocument_date = $request->input('annocument_date');
            $admission_path_web = $request->input('admission_path_web');
            $is_active = $request->input('is_active');

            Log::info($is_active);

            $univ_admission_path = UnivAdmissionPath::create([
                'univap_id' => $uapId,
                'univap_name' => $umiv_admission_path_name,
                'university_id' => $university_id,
                'admission_path_id' => $admission_path_id,
                'univap_desc' => $unv_admission_path_desc,
                'admission_path_link' => $admission_path_web,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'test_date' => $test_date,
                'annoucement_date' => $annocument_date,
                'univap_is_active' => $is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $univ_admission_path->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('univ_admission_path.index')]);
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
        if (!$user || !$user->authorize('univ_admission_path.edit')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_admission_path.index')]);

        }

        $data['univ_admission_path'] = UnivAdmissionPath::findOrFail($id);

        $data['university'] = DB::table('table_university')
            ->select('table_university.university_id', 'table_university.university_name')
            ->get();

        $data['admission_path'] = DB::table('table_admission_path') 
            ->select('table_admission_path.admission_path_id', 'table_admission_path.admission_path_type')
            ->get();

        return view('univ_admission_path.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_admission_path.edit')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_scholarship.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'admission_path_name.required' => __('masterdata.admission_path_name_required'),
                'university_name.required' => __('masterdata.univesity_id_required'),
                'admission_type_name.required' => __('masterdata.admission_type_name_required'),
                'is_active.required' => __('masterdata.is_active_required'),
                'admission_path_desc.required' => __('masterdata.admission_desc_required'),
                'admission_path_name.max' => __('masterdata.admission_path_name_max'),
                'admission_path_web.required' => __('masterdata.admission_path_web_required'),
                'admission_path_web' => ['required'],
            );

            $rules = array(
                'admission_path_name' => ['required', 'max:256'],
                'university_name' => ['required', 'not_in:0'],
                'admission_type_name' => ['required', 'not_in:0'],
                'admission_path_desc' => ['required'],
                'is_active' => ['required'],  
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_umiv_admission_path_name = $request->input('admission_path_name');
            $new_university_id = $request->input('university_name');
            $new_admission_path_id =  $request->input('admission_type_name');
            $new_unv_admission_path_desc = $request->input('admission_path_desc');
            $new_start_date = $request->input('start_date');
            $new_end_date = $request->input('end_date');
            $new_test_date = $request->input('test_date');
            $new_annocument_date = $request->input('annocument_date');
            $new_is_active = $request->input('is_active');
            $new_admission_path_web = $request->input('admission_path_web');

            UnivAdmissionPath::findOrFail($id)->update([
                'univap_name' => $new_umiv_admission_path_name,
                'university_id' => $new_university_id,
                'admission_path_id' => $new_admission_path_id,
                'univap_desc' => $new_unv_admission_path_desc,
                'admission_path_link' => $new_admission_path_web,
                'start_date' => $new_start_date,
                'end_date' => $new_end_date,
                'test_date' => $new_test_date,
                'annoucement_date' => $new_annocument_date,
                'univap_is_active' => $new_is_active,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_roles'), 'intended_url' => route('univ_admission_path.index')]);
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
        if (!$user || !$user->authorize('univ_admission_path.destroy')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_admission_path.index')]);
        }

        DB::beginTransaction();

        try {
            $post = UnivAdmissionPath::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_roles'), 'intended_url' => route('univ_admission_path.index')]);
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
        if (!$user || !$user->authorize('univ_admission_path.index')) {  
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('scholarship.index')]);
        }
        
        $univAP = DB::table('table_univ_admisson_path')
                  ->select('table_univ_admisson_path.univap_id', 'table_univ_admisson_path.univap_name','table_admission_path.admission_path_type', 'table_university.university_name', 'table_univ_admisson_path.univap_desc','table_univ_admisson_path.admission_path_link','table_univ_admisson_path.start_date','table_univ_admisson_path.end_date','table_univ_admisson_path.test_date','table_univ_admisson_path.annoucement_date','table_univ_admisson_path.univap_is_active', 'table_univ_admisson_path.created_at', 'table_univ_admisson_path.updated_at')
                  ->join('table_admission_path', 'table_univ_admisson_path.admission_path_id', '=','table_admission_path.admission_path_id')
                  ->join('table_university', 'table_univ_admisson_path.university_id', '=','table_university.university_id')
                  ->get();
        
        Log::info($univAP);

        return DataTables::of($univAP) 
            ->addColumn('action', function ($uap) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('univ_admission_path/' . $uap->univap_id  . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$uap->univap_id .'" onclick="deleteUnivAdmissionPath($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($uap) {
                Carbon::setLocale(session('language_switched'));
                return $uap->created_at ? with(new Carbon($uap->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($uap) {
                Carbon::setLocale(session('language_switched'));
                return $uap->updated_at ? with(new Carbon($uap->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('start_date', function ($uap) {
                Carbon::setLocale(session('language_switched'));
                return $uap->start_date ? with(new Carbon($uap->start_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('end_date', function ($uap) {
                Carbon::setLocale(session('language_switched'));
                return $uap->end_date ? with(new Carbon($uap->end_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('annoucement_date', function ($uap) {
                Carbon::setLocale(session('language_switched'));
                return $uap->annoucement_date ? with(new Carbon($uap->annoucement_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('test_date', function ($uap) {
                Carbon::setLocale(session('language_switched'));
                return $uap->test_date ? with(new Carbon($uap->test_date))->translatedFormat('d F Y') : '';
            })
            ->make(true);
        }
}

