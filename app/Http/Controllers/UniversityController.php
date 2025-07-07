<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class UniversityController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('university.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('university')]);
        }

        return view ('university.index');
    }

    public function create() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('university.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }
        
        $data['province'] = DB::table('table_province')
            ->select('province_id', 'province_name')
            ->get();
        
        $data['city'] = DB::table('table_city')
                ->select('city_id', 'city_name')
                ->whereNotIn('city_id', ['CT-027', 'CT-028', 'CT-029', 'CT-030', 'CT-031', 'CT-032'])
                ->get();

        return view ('university.create', $data);
    }

    public function store(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('university.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('university.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'university_id.required' => __('masterdata.university_id_required'),
                'university_name.required' => __('masterdata.university_name_required'),
                'university_accreditation.required' => __('masterdata.university_accreditation_required'),
                'university_phone.required' => __('masterdata.university_phone_required'),
                'university_website.required' => __('masterdata.university_website_required'),
                'university_id.max' => __('masterdata.university_id_max'),
                'university_name.max' => __('masterdata.university_name_max'),
                'university_accreditation.max' => __('masterdata.university_accreditation_max'),
                'university_phone.max' => __('masterdata.university_phone_max'),
                'university_website.max' => __('masterdata.student_name_max'),
                'province_name.required' => __('masterdata.province_name_required'),
                'city_name.required' => __('masterdata.city_name_required'),
                'ut_name.required' => __('masterdata.univ_type_required'),
                'is_available_scholarship.required' => __('masterdata.is_available_scholarship_required'),
                'reputation_rating.min' => __('masterdata.reputation_rating_required'),
                'environment_rating.min' => __('masterdata.environment_rating_required'),
                'facilities_rating.min' => __('masterdata.facilities_rating_required'),
                'unviersity_logo.required' => __('masterdata.university_logo_required'),
                'unviersity_logo.mimes' => __('masterdata.university_logo_mimes'),
                'coordinate.required' => __('masterdata.coordinate_required'),
                'is_dorm_avilable.required' => 'Kos / Asrama tersedia wajib diisi !',
                'ppdikti_code.max' => 'Kode PPDIKTI maksimal 6 karakter',
                'major_number.required' => 'Jumlah jurusan wajib diisi',
            );

            $rules = array(
                'university_id' => ['required', 'max:6'],
                'unviersity_logo' => ['required', 'file','mimes:jpg,jpeg,png'],
                'ppdikti_code' => ['nullable', 'max:6'],
                'university_name' => ['required', 'max:255'],
                'university_accreditation' => ['required', 'max:50'],
                'university_phone' => ['required', 'max:15'],
                'university_website' => ['required', 'max:255'],
                'is_dorm_avilable' => ['required'],
                'province_name' => ['required', 'not_in:0'],
                'city_name' => ['required', 'not_in:0'],
                'major_number' => ['required'],
                'coordinate' => ['required'],
                'ut_name' => ['required', 'not_in:0'],
                'is_available_scholarship' => ['required'],
                'facilities' => ['required','array','min:1'],
                'facilities.*' => ['string'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $university_id = $request->input('university_id');
            $university_name = $request->input('university_name');
            $ppdikti_code = $request->input('ppdikti_code');
            $major_number = $request->input('major_number');
            $university_accreditation = $request->input('university_accreditation');
            $university_phone = $request->input('university_phone');
            $university_website = $request->input('university_website');
            $province_name = $request->input('province_name');
            $city_name = $request->input('city_name');
            $address = $request->input('univ_address');
            $coordinate = $request->input('coordinate');
            $univ_type = $request->input('ut_name');
            $is_available_scholarship = $request->input('is_available_scholarship');
            $reputation_rating = $request->input('reputation_rating');
            $environment_rating = $request->input('environment_rating');
            $facilities_rating = $request->input('facilities_rating');
            $is_dorm_avilable = $request->input('is_dorm_avilable');
            $univesity_ranking = $request->input('ranking');
            $facilities = $request->input('facilities');
            
            if ($request->hasFile('unviersity_logo') && $request->file('unviersity_logo')->isValid()) {
                $photoData = $request->file('unviersity_logo')->store('unviersity_logo', 'public');
            }

            $university = University::create([
                'university_id' => $university_id,
                'unviersity_logo' => $photoData,
                'university_ppdikti_code' => $ppdikti_code,
                'university_name' => $university_name,
                'university_accreditation' => $university_accreditation,
                'university_major_number' => $major_number,
                'university_type' => $univ_type,
                'university_phone' => $university_phone,
                'university_website' => $university_website,
                'province_id' => $province_name,
                'city_id' => $city_name,
                'university_address' => $address,
                'university_coordinate' => $coordinate,
                'is_available_scholarship' => $is_available_scholarship,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
                'dorm_avillable' => $is_dorm_avilable,
                'university_ranking' => $univesity_ranking,
                'facilities' => json_encode($facilities),

            ]);
            $university->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_university'), 'intended_url' => route('university.index')]);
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
        if (!$user || !$user->authorize('university.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('role.index')]);        
        }

        $data['university'] = University::findOrFail($id);

        
        $provinceData = DB::table('table_university')
                ->select('table_province.province_id', 'table_province.province_name')
                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                ->where('table_university.university_id', $id)
                ->first();
        
        $data['province'] = DB::table('table_province')
                ->select('table_province.province_id', 'table_province.province_name')
                ->get();

        $data['city'] = DB::table('table_city')
                ->select('table_city.city_id', 'table_city.city_name')
                ->where('table_city.province_id', $provinceData->province_id)
                ->whereNotIn('table_city.city_id', ['CT-027', 'CT-028','CT-029','CT-030','CT-031','CT-032'])
                ->get();

        if (Storage::disk('public')->exists($data['university']->unviersity_logo)) {
            $data['current_photo'] = Storage::url($data['university']->unviersity_logo);
        }

        return view ('university.edit', $data);
    }
  
    public function update (Request $request, $id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('university.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('university.index')]);

        }

        try {
            DB::beginTransaction();

            $messages = array(
                'university_id.required' => __('masterdata.university_id_required'),
                'university_name.required' => __('masterdata.university_name_required'),
                'university_accreditation.required' => __('masterdata.university_accreditation_required'),
                'university_phone.required' => __('masterdata.university_phone_required'),
                'university_website.required' => __('masterdata.university_website_required'),
                'university_id.max' => __('masterdata.university_id_max'),
                'university_name.max' => __('masterdata.university_name_max'),
                'university_accreditation.max' => __('masterdata.university_accreditation_max'),
                'university_phone.max' => __('masterdata.university_phone_max'),
                'university_website.max' => __('masterdata.student_name_max'),
                'province_name.required' => __('masterdata.province_name_required'),
                'city_name.required' => __('masterdata.city_name_required'),
                'ut_name.required' => __('masterdata.univ_type_required'),
                'is_available_scholarship.required' => __('masterdata.is_available_scholarship_required'),
                'reputation_rating.min' => __('masterdata.reputation_rating_required'),
                'environment_rating.min' => __('masterdata.environment_rating_required'),
                'facilities_rating.min' => __('masterdata.facilities_rating_required'),
                'unviersity_logo.required' => __('masterdata.university_logo_required'),
                'unviersity_logo.mimes' => __('masterdata.university_logo_mimes'),
                'coordinate.required' => __('masterdata.coordinate_required'),
                'is_dorm_avilable.required' => 'Kos / Asrama tersedia wajib diisi !',
            );

            $rules = array(
                'university_id' => ['required', 'max:6'],
                'unviersity_logo' => ['nullable', 'file','mimes:jpg,jpeg,png'],
                'university_name' => ['required', 'max:255'],
                'university_accreditation' => ['nullable', 'max:50'],
                'university_phone' => ['required', 'max:15'],
                'university_website' => ['required', 'max:255'],
                'is_dorm_avilable' => ['required'],
                'province_name' => ['nullable', 'not_in:0'],
                'city_name' => ['required', 'not_in:0'],
                'coordinate' => ['required'],
                'ut_name' => ['required', 'not_in:0'],
                'is_available_scholarship' => ['required'],
                'facilities' => ['required','array','min:1'],
                'facilities.*' => ['string'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_university_id = $request->input('university_id');
            $new_university_name = $request->input('university_name');
            $new_ppdikti_code = $request->input('ppdikti_code');
            $new_major_number = $request->input('major_number');
            $new_university_accreditation = $request->input('university_accreditation');
            $new_university_phone = $request->input('university_phone');
            $new_university_website = $request->input('university_website');
            $new_province_name = $request->input('province_name');
            $new_city_name = $request->input('city_name');
            $new_address = $request->input('univ_address');
            $new_coordinate = $request->input('coordinate');
            $new_univ_type = $request->input('ut_name');
            $new_is_available_scholarship = $request->input('is_available_scholarship');
            $new_is_dorm_avilable = $request->input('is_dorm_avilable');
            $new_facilities = $request->input('facilities');


            if ($request->hasFile('unviersity_logo') && $request->file('unviersity_logo')->isValid()) {
                $new_university_logo = $request->file('unviersity_logo')->store('unviersity_logo', 'public');
            }

            else {
                $new_university_logo = $request->input('existing_university_logo');
            }

            Log::info($new_province_name);

            University::findOrFail($id)->update([
                'university_id' => $new_university_id,
                'unviersity_logo' => $new_university_logo,
                'university_name' => $new_university_name,
                'university_accreditation' => $new_university_accreditation,
                'university_type' => $new_univ_type,
                'university_phone' => $new_university_phone,
                'university_website' => $new_university_website,
                'province_id' => $new_province_name,
                'city_id' => $new_city_name,
                'university_address' => $new_address,
                'university_coordinate' => $new_coordinate,
                'is_available_scholarship' => $new_is_available_scholarship,
                'updated_at' => Carbon::now(),
                'dorm_avillable' => $new_is_dorm_avilable,
                'university_ppdikti_code' => $new_ppdikti_code,
                'university_major_number' => $new_major_number,
                'facilities' => json_encode($new_facilities),

            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_student'), 'intended_url' => route('university.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
        }
    }


    public function getProvinceData($country_id) {
        $province_data = DB::table('table_province')
            ->select('table_province.province_id', 'table_province.province_name')
            ->join('table_country', 'table_country.country_id', '=', 'table_province.country_id')
            ->where('table_province.country_id', '=', $country_id)
            ->get();
        
        Log::info($province_data);
        
        return response()->json([
            'province_name' => $province_data,
        ]);       
    }

    public function getCityData($province_id) {        
        $city_data = DB::table('table_city')
            ->select('table_city.city_id', 'table_city.city_name')
            ->join('table_province', 'table_city.province_id', '=', 'table_province.province_id')
            ->where('table_city.province_id', '=', $province_id)
            ->whereNotIn('table_city.city_id', ['CT-027', 'CT-028','CT-029','CT-030','CT-031','CT-032'])
            ->get();
        
        Log::info($city_data);
        
        return response()->json([
            'city_name' => $city_data,
        ]);
    }
    
    public function destroy ($id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('university.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('university.index')]);
        }

        DB::beginTransaction();

        try {
            $post = University::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_user'), 'intended_url' => route('university.index')]);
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
        if (!$user || !$user->authorize('university.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('university.index')]);
        }
        
        $universities = DB::table('table_university')
                  ->select('table_university.university_id',
                    'table_university.unviersity_logo',
                    'table_university.university_ppdikti_code',
                    'table_university.university_name',
                    'table_university.university_accreditation',
                    'table_university.university_major_number',
                    'table_university.university_type',
                    'table_province.province_name',
                    'table_city.city_name',
                    'table_university.university_address',
                    'table_university.is_available_scholarship',
                    'table_university.dorm_avillable',
                    'table_university.university_website',
                    'table_university.university_ranking',
                    'table_university.created_at',
                    'table_university.updated_at'
                    )
                  ->join('table_province', 'table_university.province_id','table_province.province_id')
                  ->join('table_city', 'table_university.city_id','table_city.city_id')
                  ->get();

        Log::info($universities);
        
        return DataTables::of($universities) 
            ->addColumn('action', function ($university) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('university/' . $university->university_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$university->university_id.'" onclick="deleteUniversity($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($university) {
                Carbon::setLocale(session('language_switched'));
                return $university->created_at ? with(new Carbon($university->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($university) {
                Carbon::setLocale(session('language_switched'));
                return $university->updated_at ? with(new Carbon($university->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
        }
    }

