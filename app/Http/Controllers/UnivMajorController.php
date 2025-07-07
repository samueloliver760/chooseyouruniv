<?php

namespace App\Http\Controllers;

use App\Models\UnivMajor;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class UnivMajorController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_major.index')) {      
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('univ_major')]);
        }

        return view ('univ_major.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_major.create')) {            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }
    
        $data['university'] = DB::table('table_university')
                ->select('table_university.university_id', 'table_university.university_name')
                ->get();

        $data['major'] = DB::table('table_major')
                ->select('table_major.major_id', 'table_major.major_name')
                ->get();

        return view ('univ_major.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_major.create')) {            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('univ_major.index')]);

        }

        try {
            DB::beginTransaction();
            $messages = array(
                'major_name.required' => __('masterdata.major_name_required'),
                'university_name.required' => __('masterdata.university_name_required'),
                'univ_major_accreditation.required' => __('masterdata.major_accreditation_required'),
                'univ_major_accreditation.max' => __('masterdata.major_accreditation_max'),
            );

            $rules = array(
                'major_name' => ['required', 'not_in:0'],
                'university_name' => ['required', 'not_in:0'],
                'univ_major_accreditation' => ['required', 'max:20'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $major_name = $request->input('major_name');
            $university_name = $request->input('university_name');
            $univ_major_accreditation = $request->input('univ_major_accreditation');
            $snbt_capacity = $request->input('snbt_capacity');
            $snbp_capacity = $request->input('snbp_capacity');
            $mandiri_capacity = $request->input('mandiri_capacity');
            $required_portofolio = $request->input('required_portofolio');
            $univ_major_active = $request->input('is_active');
            
            $univ_major = UnivMajor::create([
                'university_id' => $university_name,
                'major_id' => $major_name,
                'univ_major_accreditation' => $univ_major_accreditation,
                'snbt_capacity' => $snbt_capacity,
                'snbp_capacity' => $snbp_capacity,
                'mandiri_capacity' => $mandiri_capacity,
                'required_portofolio' => $required_portofolio,
                'univ_major_active' => $univ_major_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);
            $univ_major->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_student'), 'intended_url' => route('univ_major.index')]);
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
        if (!$user || !$user->authorize('univ_major.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_major.index')]);

        }

        $data['univ_major'] = UnivMajor::findorFail($id);
        
        $data['university'] = DB::table('table_university')
            ->select('table_university.university_id', 'table_university.university_name')
            ->get();

            $data['major'] = DB::table('table_major')
                    ->select('table_major.major_id', 'table_major.major_name')
                    ->get();

        return view('univ_major.edit', $data);
    }

    public function destroy ($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_major.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_major.index')]);
        }

        DB::beginTransaction();

        try {
            $post = UnivMajor::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_roles'), 'intended_url' => route('univ_major.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong.',
            ]);
        }
    }
   public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_major.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_major.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'major_name.required' => __('masterdata.major_name_required'),
                'university_name.required' => __('masterdata.university_name_required'),
                'univ_major_accreditation.required' => __('masterdata.major_accreditation_required'),
                'univ_major_accreditation.max' => __('masterdata.major_accreditation_max'),
                'required_portofolio.required' => __('masterdata.required_portofolio_required'),
            );

            $rules = array(
                'major_name' => ['required', 'not_in:0'],
                'university_name' => ['required', 'not_in:0'],
                'univ_major_accreditation' => ['required', 'max:20'],
                'required_portofolio' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_major_name = $request->input('major_name');
            $new_university_name = $request->input('university_name');
            $new_univ_major_accreditation = $request->input('univ_major_accreditation');
            $new_univ_major_active = $request->input('is_active');
            $new_snbt_capacity = $request->input('snbt_capacity');
            $new_snbp_capacity = $request->input('snbp_capacity');
            $new_mandiri_capacity = $request->input('mandiri_capacity');
            $new_required_portofolio = $request->input('required_portofolio');


            UnivMajor::findOrFail($id)->update([
                'university_id' => $new_university_name,
                'major_id' => $new_major_name,
                'univ_major_accreditation' => $new_univ_major_accreditation,
                'snbt_capacity' => $new_snbt_capacity,
                'snbp_capacity' => $new_snbp_capacity,
                'mandiri_capacity' => $new_mandiri_capacity,
                'required_portofolio' => $new_required_portofolio,
                'univ_major_active' => $new_univ_major_active,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_roles'), 'intended_url' => route('univ_major.index')]);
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
    public function datatable() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('univ_major.index')) {            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('univ_major.index')]);
        }
        
        $univ_majors = DB::table('table_univ_major')
                  ->select('table_univ_major.univ_major_id', 'table_university.university_name', 'table_major.major_name', 'table_univ_major.univ_major_accreditation', 'table_univ_major.snbt_capacity','table_univ_major.snbp_capacity', 'table_univ_major.mandiri_capacity','table_univ_major.required_portofolio','table_univ_major.univ_major_active','table_univ_major.created_at', 'table_univ_major.updated_at')
                  ->join('table_university', 'table_univ_major.university_id', '=', 'table_university.university_id')
                  ->join('table_major', 'table_univ_major.major_id', 'table_major.major_id')
                  ->get();

            
        return DataTables::of($univ_majors) 
            ->addColumn('action', function ($um) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('univ_major/' . $um->univ_major_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$um->univ_major_id.'" onclick="deleteUnivMajor($(this));">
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
