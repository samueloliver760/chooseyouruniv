<?php

namespace App\Http\Controllers;

use App\Models\UnivScholarship;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class UnivScholarshipController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_scholarship.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('home')]);
        }

        return view ('univ_scholarship.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_scholarship.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_scholarship.index')]);
        }

        $data['university'] = DB::table('table_university')
            ->select('table_university.university_id', 'table_university.university_name')
            ->get();

        $data['scholarship_type'] = DB::table('table_scholarship') 
            ->select('table_scholarship.scholarship_id', 'table_scholarship.scholarship_type')
            ->get();

        return view ('univ_scholarship.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_scholarship.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('univ_scholarship.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'scholarship_name.required' => __('masterdata.scholarship_name_required'),
                'university_name.required' => __('masterdata.univesity_id_required'),
                'scholarship_type.required' => __('masterdata.scholarship_type_required'),
                'univ_scholarship_desc.required' => __('masterdata.scholarship_desc_required'),
                'is_active.required' => __('masterdata.is_active_required'),
                'scholarship_name.max' => __('masterdata.scholarship_name_max'),
                'scholarship_type.max' => __('masterdata.scholarship_type_max'),
                'univ_scholarship_desc.min' => __('masterdata.scholarship_desc_min'),
                'admission_path_web.required' => __('masterdata.admission_path_web_required'),
            );

            $rules = array(
                'scholarship_name' => ['required', 'max:256'],
                'university_name' => ['required', 'not_in:0'],
                'scholarship_type' => ['required', 'max:100'],
                'univ_scholarship_desc' => ['required', 'min:1'],
                'admission_path_web' => ['required'],
                'is_active' => ['required'],           
           
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $scholarship_name = $request->input('scholarship_name');
            $university_id = $request->input('university_name');
            $scholarship_type = $request->input('scholarship_type');
            $univ_scholarship_desc = $request->input('univ_scholarship_desc');
            $univ_coverage = $request->input('scholarship_coverage');
            $info_web = $request->input('admission_path_web');
            $is_active = $request->input('is_active');

            $univ_scholarship = UnivScholarship::create([
                'univ_scholarship_name' => $scholarship_name,
                'university_id' => $university_id,
                'scholarship_id' => $scholarship_type,
                'univ_scholarship_coverage' => $univ_coverage,
                'univ_scholarship_desc' =>  $univ_scholarship_desc,
                'info_link' => $info_web,
                'umiv_scholarship_is_active' => $is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $univ_scholarship->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('univ_scholarship.index')]);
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
        if (!$user || !$user->authorize('univ_scholarship.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_scholarship.index')]);

        }

        $data['univ_scholarship'] = UnivScholarship::findOrFail($id);

        $data['university'] = DB::table('table_university')
            ->select('table_university.university_id', 'table_university.university_name')
            ->get();

        $data['scholarship_type'] = DB::table('table_scholarship') 
            ->select('table_scholarship.scholarship_id', 'table_scholarship.scholarship_type')
            ->get();

        return view('univ_scholarship.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_scholarship.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_scholarship.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'scholarship_name.required' => __('masterdata.scholarship_name_required'),
                'university_name.required' => __('masterdata.univesity_id_required'),
                'scholarship_type.required' => __('masterdata.scholarship_type_required'),
                'univ_scholarship_desc.required' => __('masterdata.scholarship_desc_required'),
                'is_active.required' => __('masterdata.is_active_required'),
                'scholarship_name.max' => __('masterdata.scholarship_name_max'),
                'scholarship_type.max' => __('masterdata.scholarship_type_max'),
                'univ_scholarship_desc.min' => __('masterdata.scholarship_desc_min'),
                'admission_path_web.required' => __('masterdata.admission_path_web_required'),
            );

            $rules = array(
                'scholarship_name' => ['required', 'max:256'],
                'university_name' => ['required', 'not_in:0'],
                'scholarship_type' => ['required', 'max:100'],
                'univ_scholarship_desc' => ['required', 'min:1'],
                'admission_path_web' => ['required'],
                'is_active' => ['required'],           
           
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_scholarship_name = $request->input('scholarship_name');
            $new_university_id = $request->input('university_name');
            $new_scholarship_type = $request->input('scholarship_type');
            $new_univ_scholarship_desc = $request->input('univ_scholarship_desc');
            $new_univ_coverage = $request->input('scholarship_coverage');
            $new_info_web = $request->input('admission_path_web');
            $new_is_active = $request->input('is_active');

            UnivScholarship::findOrFail($id)->update([
                'univ_scholarship_name' => $new_scholarship_name,
                'university_id' => $new_university_id,
                'scholarship_id' => $new_scholarship_type,
                'univ_scholarship_coverage' => $new_univ_coverage,
                'univ_scholarship_desc' =>  $new_univ_scholarship_desc,
                'info_link' => $new_info_web,
                'umiv_scholarship_is_active' => $new_is_active,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_roles'), 'intended_url' => route('univ_scholarship.index')]);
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
        if (!$user || !$user->authorize('univ_scholarship.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_scholarship.index')]);
        }

        DB::beginTransaction();

        try {
            $post = UnivScholarship::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_roles'), 'intended_url' => route('univ_scholarship.index')]);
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
        if (!$user || !$user->authorize('univ_scholarship.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('scholarship.index')]);
        }
        
        $scholarships = DB::table('table_univ_scholarship')
                ->select('table_univ_scholarship.univ_scholarship_id', 'table_univ_scholarship.univ_scholarship_name', 'table_university.university_name', 'table_scholarship.scholarship_type','table_univ_scholarship.univ_scholarship_desc','table_univ_scholarship.univ_scholarship_coverage', 'table_univ_scholarship.info_link','table_univ_scholarship.umiv_scholarship_is_active', 'table_univ_scholarship.created_at', 'table_univ_scholarship.updated_at')
                ->join('table_university', 'table_univ_scholarship.university_id', '=', 'table_university.university_id')
                ->join('table_scholarship', 'table_univ_scholarship.scholarship_id', '=', 'table_scholarship.scholarship_id')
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
                                <a href="' . url('univ_scholarship/' . $shs->univ_scholarship_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$shs->univ_scholarship_id.'" onclick="deleteUnivScholarship($(this));">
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
            ->editColumn('univ_scholarship_desc', function($shs) {
                 return strip_tags(Str::limit($shs->univ_scholarship_desc, 50, '...'));
            })
            ->make(true);
        }
}
