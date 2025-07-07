<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class CityController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('city.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        return view ('city.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('city.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        $data['province'] = DB::table('table_province')
                    ->select('table_province.province_id', 'table_province.province_name')
                    ->get();
        
        return view ('city.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('city.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('city.index')]);

        }

        $lastCity = DB::table('table_city')
                ->select('table_city.city_id')
                ->orderByDesc('table_city.city_id')
                ->value('table_city.city_id');
        
        Log::info($lastCity);
        
        if ($lastCity) {
            $lastNumber = (int) substr($lastCity,3);
            $nextnumber = $lastNumber + 1;
        }

        else {
            $nextnumber = 1;
        }
        $cityId = 'CT-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'city_name.required' => __('masterdata.cityname_required'),
                'city_name.max' => __('masterdata.cityname_max'),
                'province_id.required' => __('masterdata.provincename_required'),
            );

            $rules = array(
                'city_name' => ['required', 'max:100'],
                'province_id' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $city_name = $request->input('city_name');
            $province_id = $request->input('province_id');
            $city_is_active = $request->input('is_active');

            Log:info($request->all());
            
            $city = City::create([
                'city_id' => $cityId,
                'city_name' => $city_name,
                'province_id' => $province_id,
                'city_is_active' => $city_is_active,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $city->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_create_city'), 'intended_url' => route('city.index')]);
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
        if (!$user || !$user->authorize('city.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('city.index')]);

        }

        $data['city'] = City::findOrFail($id);

        $data['province'] = DB::table('table_province')
            ->select('table_province.province_id', 'table_province.province_name')
            ->get();
                
        return view('city.edit', $data);
    }

    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('city.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('city.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'city_name.required' => __('masterdata.cityname_required'),
                'city_name.max' => __('masterdata.cityname_max'),
                'province_id.required' => __('masterdata.provincename_required'),
            );

            $rules = array(
                'city_name' => ['required', 'max:100'],
                'province_id' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_city_name = $request->input('city_name');
            $new_province_name = $request->input('province_id');
            $new_is_active = $request->input('is_active');


            City::findOrFail($id)->update([
                'city_name' => $new_city_name,
                'province_id' => $new_province_name,
                'city_is_active' => $new_is_active,
                'updated_at' => Carbon::now()
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_edit_city'), 'intended_url' => route('city.index')]);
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
        if (!$user || !$user->authorize('city.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('city.index')]);
        }

        DB::beginTransaction();

        try {
            $post = City::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_city'), 'intended_url' => route('city.index')]);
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
        if (!$user || !$user->authorize('city.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('city.index')]);
        }
        
        $cities = DB::table('table_city')
            ->select('table_city.city_id', 'table_city.city_name', 'table_province.province_name','table_city.city_is_active', 'table_city.created_at', 'table_city.updated_at')
            ->join('table_province', 'table_city.province_id', '=', 'table_province.province_id')
            ->get();
        
        Log::info($cities);
                
        return DataTables::of($cities) 
            ->addColumn('action', function ($city) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('city/' . $city->city_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$city->city_id.'" onclick="deleteCity($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($city) {
                Carbon::setLocale(session('language_switched'));
                return $city->created_at ? with(new Carbon($city->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($city) {
                Carbon::setLocale(session('language_switched'));
                return $city->updated_at ? with(new Carbon($city->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
    }
}

