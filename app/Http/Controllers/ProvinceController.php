<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class ProvinceController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('province.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        return view ('province.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('province.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        return view ('province.create');
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('province.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('province.index')]);

        }

        $lastProvince = DB::table('table_province')
                ->select('table_province.province_id')
                ->orderByDesc('table_province.province_id')
                ->value('table_province.province_id');
        
        Log::info($lastProvince);
        
        if ($lastProvince) {
            $lastNumber = (int) substr($lastProvince,3);
            $nextnumber = $lastNumber + 1;
        }

        else {
            $nextnumber = 1;
        }
        $provinceId = 'PV-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'province_name.required' => __('masterdata.provincename_required'),
                'province_name.max' => __('masterdata.provincename_max'),
            );

            $rules = array(
                'province_name' => ['required', 'max:100'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $province_name = $request->input('province_name');
            $province_is_active = $request->input('is_active');

            $province = Province::create([
                'province_id' => $provinceId,
                'province_name' => $province_name,
                'province_is_active' => $province_is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $province->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_create_province'), 'intended_url' => route('province.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::info($e);
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));

        }
    }

    public function edit($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('province.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('province.index')]);

        }

        $data['province'] = Province::findOrFail($id);

        return view('province.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('province.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('province.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'province_name.required' => __('masterdata.provincename_required'),
                'province_name.max' => __('masterdata.provincename_max'),
            );

            $rules = array(
                'province_name' => ['required', 'max:100'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_province_name = $request->input('province_name');
            $new_is_active = $request->input('is_active');


            Province::findOrFail($id)->update([
                'province_name' => $new_province_name,
                'province_is_active' => $new_is_active,
                'updated_at' => Carbon::now()
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_edit_province'), 'intended_url' => route('province.index')]);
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
        if (!$user || !$user->authorize('province.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('province.index')]);
        }

        DB::beginTransaction();

        try {
            $post = Province::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_country'), 'intended_url' => route('province.index')]);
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
        if (!$user || !$user->authorize('province.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('province.index')]);
        }
        
        $provinces = DB::table('table_province')
            ->select('table_province.province_id', 'table_province.province_name','table_province.province_is_active', 'table_province.created_at', 'table_province.updated_at')
            ->get();

        return DataTables::of($provinces) 
            ->addColumn('action', function ($province) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('province/' . $province->province_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$province->province_id.'" onclick="deleteProvince($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($province) {
                Carbon::setLocale(session('language_switched'));
                return $province->created_at ? with(new Carbon($province->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($province) {
                Carbon::setLocale(session('language_switched'));
                return $province->updated_at ? with(new Carbon($province->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
        }
}
