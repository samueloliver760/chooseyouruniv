<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LogFilterAwal;
use App\Models\LogHaversinr;
use App\Models\LogTopsis;
use App\Models\ResultRecommendation;
use App\Models\StudentPreference;
use App\Models\University;
use App\Models\User;
use App\Models\Weight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Str;

class RecommendationController extends Controller
{
    public  function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('calculation_rs.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        return view ('recommendation.index');
    }

    public function step1() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('calculation_rs.index')) {
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);           
        }

        $data['province_lk'] = DB::table('table_province')
            ->select('province_id', 'province_name')
            ->get();

        $data['major'] = DB::table('table_major')
            ->select('major_id', 'major_name')
            ->orderBy('major_name', 'asc')
            ->get();

        return view ('recommendation.step1', $data);
    }

    public function post1(Request $request) {
        $user = Auth::user();
        if (!$user || !$user->authorize('calculation_rs.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);           
        }

        $locChoice = $request->input('location_choice');

        $request->validate([
            'univ_type' => ['required'],
            'major_name' => ['required', 'array', 'min:1'],
            'major_name.*' => ['required', 'distinct', 'not_in:0'],
            'location_choice' => ['required', 'in:Bandung,Luar Kota'],
            'is_beasiswa' => $request->input('univ_type') === 'PTS' ? ['required'] : ['nullable'],
            'koordinat' => $locChoice === 'Bandung' ? ['required'] : ['nullable'],
            'enable_dorm' => $locChoice === 'Luar Kota' ? ['required'] : ['nullable'],
            'location_lkk' => $locChoice === 'Luar Kota' ? ['required', 'in:Jabodetabek,Wilayah Lain'] : ['nullable'],
        ], [
            'univ_type.required' => __('fitur1.univ_type_required'),
            'major_name.*.not_in' => __('fitur1.major_name_all'),
            'major_name.*.required' => __('fitur1.major_name_required'),
            'location_choice.required' => 'Location is required !',
            'koordinat.required' => __('fitur1.koordinat_required'),
            'enable_dorm.required' => __('fitur1.enable_dorm'),
            'location_lkk.required' => __('fitur1.location_lkk'),
            'is_beasiswa.required' => 'Scholarship option is required !'
        ]);

        if ($locChoice === 'Bandung') {
            session([
                'dn_loc' => 'Bandung',
                'coordinate' => $request->input('koordinat'),
            ]);
        } elseif ($locChoice === 'Luar Kota') {
            session([
                'dn_loc' => 'Luar Bandung',
                'lk_pre' => $request->input('location_lkk'),
                'enable_dorm' => $request->input('enable_dorm'),
            ]);
        }

        session([
            'univ_type' => $request->input('univ_type'),
            'selected_majors' => $request->input('major_name'),
            'is_beasiswa' => $request->input('is_beasiswa'),
        ]);

        return redirect()->route('categoryPage');
    }


    public function category() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('calculation_rs.index')) {
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);           
        }   

        $data['category'] = DB::table('table_category')
            ->select('category_id', 'category_name')
            ->where('category_is_active', '=', '1')
            ->get();
        
        return view ('recommendation.category', $data);
    }

    public function postCategory(Request $request) {
        $request->validate([
        'rank_1' => 'not_in:0',
        'rank_2' => 'not_in:0',
        'rank_3' => 'not_in:0',
        'rank_4' => 'not_in:0',
        ], [
            'rank_1.not_in' => '1st priority is required !',
            'rank_2.not_in' => '2nd priority is required !',
            'rank_3.not_in' => '3rd priority is required !',
            'rank_4.not_in' => '4th priority is required !',

        ]);
        $ranking = [
            $request->rank_1 => 0.4,
            $request->rank_2 => 0.3,
            $request->rank_3 => 0.2,
            $request->rank_4 => 0.1,
        ];

        $data = DB::table('table_category')
            ->select('category_id', 'category_name')
            ->where('category_is_active', '=', '1')
            ->get();
                
        $categoryMap = $data->pluck('category_name', 'category_id')->toArray();

        foreach ($ranking as $catId => $weight) {
            $finalArray[] = [
                'category_name' => $categoryMap[$catId] ?? 'Unknown Category',
                'weight' => $weight,
            ];
        }

        session ([
            'ranking' => $finalArray
        ]);
        
        return redirect()->route('confirmationPage');

    }

    public function confirm() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('calculation_rs.index')) {
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);           
        }     

        $province_name = session('province_name');
        $city_name = session('city_name');
        $univ_type = session('univ_type');
        $major = session('selected_majors');
        $category = session('ranking');

        usort($category, function ($a, $b) {
            return $b['weight'] <=> $a['weight'];
        });
        $categoryNames = array_column($category, 'category_name');      

        $dbCategory = DB::table('table_category')
            ->select('category_id', 'category_name')
            ->whereIn('category_name', $categoryNames)
            ->limit('3')
            ->get();
        
        $sortedData = collect($categoryNames)
            ->map(function ($name) use ($dbCategory) {
                return $dbCategory->firstWhere('category_name', $name);
            })
            ->filter();
         
        $data['category'] = $sortedData->values(); 

        $data['major'] = DB::table('table_major')
            ->select('major_name')
            ->whereIn('major_id', $major)
            ->get();        
            
        $data['getProvinceName'] = DB::table('table_province')
            ->select('province_name')
            ->where('province_id', $province_name)
            ->first();

        $data['getCityName'] = DB::table('table_city')
            ->select('city_name')
            ->where('city_id', $city_name)
            ->first();

        return view ('recommendation.confirmation', $data);
    }

    public function topsisResult() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('result_recommendation.index')) {
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);           
        }  

        if (Auth::user()->user_role_id != 'R-002') {
            $data['result'] = DB::table('table_result_recommendation')
                ->select('table_result_recommendation.session_id','table_result_recommendation.student_id','table_student.student_name', 'table_result_recommendation.result_date', 'table_university.university_name', 'table_university.university_type', 'table_province.province_name', 'table_city.city_name', 'table_major.major_name', 'table_result_recommendation.result_score', 'table_student_preference.other_major')
                ->join('table_student', 'table_result_recommendation.student_id', 'table_student.student_id')
                ->join('table_university', 'table_result_recommendation.university_id', 'table_university.university_id')
                ->join('table_province', 'table_result_recommendation.province_id', 'table_province.province_id')
                ->join('table_city', 'table_result_recommendation.city_id', 'table_city.city_id')
                ->join('table_major', 'table_result_recommendation.major_id', 'table_major.major_id')
                ->join('table_student_preference', 'table_result_recommendation.recommendation_id', 'table_student_preference.recommendation_id')
                ->get();

        }

        else {
            $student_id = DB::table('table_student')
                ->select('table_student.student_id')
                ->where('table_student.user_id', '=', Auth::user()->user_id)
                ->first();


            $data['result'] = DB::table('table_result_recommendation')
                ->select('*')
                ->join('table_student', 'table_result_recommendation.student_id', 'table_student.student_id')
                ->join('table_university', 'table_result_recommendation.university_id', 'table_university.university_id')
                ->join('table_province', 'table_result_recommendation.province_id', 'table_province.province_id')
                ->join('table_city', 'table_result_recommendation.city_id', 'table_city.city_id')
                ->join('table_major', 'table_result_recommendation.major_id', 'table_major.major_id')
                ->join('table_student_preference', 'table_result_recommendation.recommendation_id', 'table_student_preference.recommendation_id')
                ->where('table_student.student_id', '=', $student_id->student_id)
                ->get();
        }

        return view('result_recommendation.index', $data);
    }
    
    public function postConfirm(Request $request) {
        if (session('dn_loc') == 'Bandung') {
            if (session('univ_type') == "PTS") {
                if (session('is_beasiswa') == '0') {
                    $filter_university = DB::table('table_university')
                        ->select('table_university.university_id','table_university.university_name', 'table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                        ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                        ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                        ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                        ->where('table_university.university_type', '=', 'PTS')
                        ->where('table_province.province_id', '=', "PV-002")
                        ->whereIn('table_city.city_id', ["CT-007", "CT-005"])
                        ->whereIn('table_univ_major.major_id', session('selected_majors'))
                        ->get();
                }

                else {
                    $filter_university = DB::table('table_university')
                        ->select('table_university.university_id','table_university.university_name', 'table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                        ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                        ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                        ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                        ->where('table_university.university_type', '=', 'PTS')
                        ->where('table_province.province_id', '=', "PV-002")
                        ->whereIn('table_city.city_id', ["CT-007", "CT-005"])
                        ->whereIn('table_univ_major.major_id', session('selected_majors'))
                        ->where('table_university.is_available_scholarship', '=', '1')
                        ->get();                
                }
            }

            else {
                $filter_university = DB::table('table_university')
                    ->select('table_university.university_id','table_university.university_name', 'table_university.university_accreditation','table_university.facilities','table_university.university_ranking', 'table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                    ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                    ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                    ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                    ->where('table_university.university_type', '=', "PTN")
                    ->where('table_province.province_id', '=', "PV-002")
                    ->whereIn('table_city.city_id', ["CT-007", "CT-005"])
                    ->whereIn('table_univ_major.major_id', session('selected_majors'))
                    ->get();     
            }   

            if (count($filter_university) <= 1 ) {
                return response()->json(['status' => 'not_enough', 'message' =>  __('fitur1.body_noresult')]);
            }

            else {
                $location = session('dn_loc');
                $coordinate = session('coordinate');
                $distance_preference = session('distance');
                $have_place = session('have_dorm');
                $enabled_dorm = session('enable_dorm');
                $enabled_scholarship = session('is_beasiswa');
            
                $preferred_major_id = session('selected_majors')[0];
                $groupped = $filter_university->groupBy('university_id');
                
                $data = [];

                $weight_acc_arr = [];
                $weight_loc_arr = [];
                $session_id = 'RS_' . Auth::id() . '_' . Str::uuid();

                    $all_coordinate_breakdown = $groupped->map(function($items) use ($preferred_major_id) {
                        $count_major = $items->count();
                        list($lang_home, $long_home) = explode(',', session('coordinate'));
                        $radians_lang_home = deg2rad($lang_home);
                        $radians_long_home = deg2rad($long_home);

                        $preferred = $items->firstWhere('major_id', $preferred_major_id);
                        $selected = ($count_major > 1 && $preferred) ? $preferred : $items->first();
                        
                            list($lang, $long) = explode(',', $selected->university_coordinate);

                            $radians_lang = deg2rad($lang);
                            $radians_long = deg2rad($long);
                            $subr_lang = $radians_lang - $radians_lang_home;
                            $subr_long = $radians_long - $radians_long_home;
                            $count_a = pow(sin($subr_lang / 2), 2) + cos($radians_lang_home) * cos($radians_lang) * pow(sin($subr_long / 2), 2);
                            $count_c = 2 * atan2(sqrt($count_a), sqrt(1 - $count_a));
                            $count_d = 6371 * $count_c;

                            $student_id = DB::table('table_student')
                                ->select('table_student.student_id')
                                ->where('table_student.user_id', Auth::user()->user_id)
                                ->first();

                            return [
                                'university' => $selected->university_name,
                                'university_id' => $selected->university_id,
                                'university_coordinate' => $selected->university_coordinate,
                                'univ_major_accreditation' => $selected->univ_major_accreditation,
                                'univ_accredication' => $selected->university_accreditation,
                                'univ_rating' => $selected->university_ranking,
                                'facilities' => $selected->facilities,
                                'radians_lang' => number_format($radians_lang, 5),
                                'radians_long' => number_format($radians_long, 5),
                                'subr_lang' => number_format($subr_lang, 5),
                                'subr_long' => number_format($subr_long, 5),
                                'count_a' =>  number_format($count_a, 10) ,
                                'count_c' => round($count_c, 5),
                                'lang' => $lang,
                                'long' => $long,
                                'count_d' => round($count_d, 2),
                                'student_id' => $student_id->student_id,
                            ];
                    })->values();

                    $weight_list = [];

                    $master_facilities = [
                        "Perpustakaan", "Laboratorium", "Studio", "Lapangan Basket", "Lapangan Sepak Bola",
                        "Gym", "Kantin", "WiFi", "Auditorium", "Student Lounge", "Carrer Center",
                        "ATM Center", "Layanan Konseling", "Fasilitas untuk Disabilitas", "Klinik"
                    ];

                    foreach($all_coordinate_breakdown as $row) {
                        $univ_id = $row['university_id'];
                        
                        if (round($row['count_d'], 2) <= 3) {
                            $weight_list[$univ_id]['location'] = 5;
                        } else if (round($row['count_d'],2) >3 && round($row['count_d'],2) <= 6) {
                            $weight_list[$univ_id]['location'] = 4;
                        } else if (round($row['count_d'],2) >6 && round($row['count_d'],2) <= 9) {
                            $weight_list[$univ_id]['location'] = 3;
                        } else if (round($row['count_d'],2) >9 && round($row['count_d'],2) <= 12) {
                            $weight_list[$univ_id]['location'] = 2;
                        } else if (round($row['count_d'],2) >12 && round($row['count_d'],2) <= 15) {
                            $weight_list[$univ_id]['location'] = 1;
                        } else {
                            $weight_list[$univ_id]['location'] = 1;
                        }

                        /* Bobot untuk akreditasi jurusan */
                        $accreditation = trim(strtolower($row['univ_accredication']));

                        Log::info($accreditation);

                        if ($accreditation == "unggul" || $accreditation == "a") {
                            $weight_list[$univ_id]['accredication'] = 5;
                        } else if ($accreditation == "baik sekali" || $accreditation == "b") {
                            $weight_list[$univ_id]['accredication'] = 3;
                        } else {
                            $weight_list[$univ_id]['accredication'] = 1;
                        }


                        if ($row['univ_accredication'] == "Unggul" || $row['univ_accredication'] == "A") {
                            $univ_acc = 5;
                        } else if ($row['univ_accredication'] == "Baik Sekali" || $row['univ_accredication'] == "B") {
                            $univ_acc = 3;
                        } else {
                            $univ_acc = 1;
                        }

                        if ($row['univ_rating'] <= 1000) {
                            $univ_rating = 5;
                        } else if ($row['univ_rating'] > 1000 && $row['univ_rating'] <= 5000 ) {
                            $univ_rating = 4;
                        } else if ($row['univ_rating'] > 5000 && $row['univ_rating'] <= 10000 ) {
                            $univ_rating = 3;
                        } else if ($row['univ_rating'] > 10000 && $row['univ_rating'] <= 250000 ) {
                            $univ_rating = 2;
                        } else {
                            $univ_rating = 1;
                        }

                       $weight_list[$univ_id] ['reputation'] = round( $univ_acc + $univ_rating) / 2;
                    
                        $facilities = json_decode($row['facilities'], true);

                        if (!is_array($facilities)) {
                            $facilities = []; 
                        }

                            $count = 0;
                            foreach ($master_facilities as $facility) {
                                if (in_array(trim($facility), $facilities)) {
                                    $count++;
                                }
                            }

                         if ($count >=13) {
                            $weight_list[$univ_id] ['facilities'] = 5;
                         }

                         else if ($count >=10) {
                            $weight_list[$univ_id] ['facilities'] = 4;
                         }
                         else if ($count >=7) {
                            $weight_list[$univ_id] ['facilities'] = 3;
                         }
                        else if ($count >=4) {
                            $weight_list[$univ_id] ['facilities'] = 2;
                         }
                        else {
                            $weight_list[$univ_id] ['facilities'] = 1;
                         }
                        
                    }
                    Log::info(json_encode($weight_list));

                        $all_coordinate_breakdown = $all_coordinate_breakdown->map(function($item) use ($weight_list) {
                            $univ_id = $item['university_id'];
                            $weights = $weight_list[$univ_id] ?? [];

                            return array_merge($item, $weights);
                        });
                    foreach($all_coordinate_breakdown as $item) {
                        LogFilterAwal::create([
                            'session_id' => $session_id,
                            'university_id' => $item['university_id'],
                            'student_id' => $item['student_id']
                        ]);     
                        
                        LogHaversinr::create([
                            'university_id' => $item['university_id'],
                            'session_id' => $session_id,
                            'student_id' => $item['student_id'],
                            'univ_lang' => $item['lang'],
                            'univ_long' => $item['long'],
                            'lang_radians' => $item['radians_lang'],
                            'long_radians' => $item['radians_long'],
                            'subr_lang' => $item['subr_lang'],
                            'subr_long' => $item['subr_long'],
                            'a_value' => $item['count_a'],
                            'c_value' => $item['count_c'],
                            'd_value' => $item['count_d'],
                        ]);                            
                    }
                    
                    $all_category = $weight_list;

                    session(['all_category' => $all_category]);

                    session(['all_coordinate_breakdown' => $all_coordinate_breakdown]);

                        $data_univ = [];
                        $reputation_col = [];
                        $facilities_col = [];
                        $accredication_normalize = [];
                        $location_normalize = [];
                        $data['final_log'] = [];
                        $final_result = [];

                        $total_rep_score = 0;
                        $total_fac_score = 0;
                        $total_acc_score = 0;
                        $total_loc_score = 0;

                        foreach ($all_category as $univ_id => $row) {
                            $total_rep_score += pow($row['reputation'], 2);
                            $total_fac_score += pow($row['facilities'], 2);
                            $total_acc_score += pow($row['accredication'], 2);
                            $total_loc_score += pow($row['location'], 2);
                        }

                        $rep_nk = number_format(sqrt($total_rep_score), 4);
                        $fac_nk = number_format(sqrt($total_fac_score), 4);
                        $acc_nk = number_format(sqrt($total_acc_score), 4);
                        $loc_nk = number_format(sqrt($total_loc_score), 4);

                        $data['rep_nk'] = $rep_nk;
                        $data['fac_nk'] = $fac_nk;
                        $data['acc_nk'] = $acc_nk;
                        $data['loc_nk'] = $loc_nk;
                        
                        $ranking = session('ranking');
                        $reputationWeight = collect($ranking)->firstWhere('category_name', 'Reputasi ')['weight'] ?? 0;
                        $facilitiesWeight = collect($ranking)->firstWhere('category_name', 'Fasilitas')['weight'] ?? 0;
                        $accredicationWeight = collect($ranking)->firstWhere('category_name', 'Akreditasi Jurusan')['weight'] ?? 0;
                        $locationWeight = collect($ranking)->firstWhere('category_name', 'Lokasi')['weight'] ?? 0;

                        foreach($all_category as $univ_id => $cdt) {
                            $rep_normal = $cdt['reputation'] / $rep_nk;
                            $fac_normal = $cdt['facilities'] / $fac_nk;
                            $acc_normal = $cdt['accredication'] / $acc_nk;
                            $loc_normal = $cdt['location'] / $loc_nk;

                            $rep_normalize = $reputationWeight * $rep_normal;
                            $fac_normalize = $facilitiesWeight * $fac_normal;
                            $acc_normalize = $accredicationWeight * $acc_normal;
                            $loc_normalize = $locationWeight * $loc_normal;

                            $data_univ[] = [
                                'university_id' => $univ_id,
                                'rep_mktb' => $rep_normalize,
                                'fac_mktb' => $fac_normalize,
                                'acc_mktb' => $acc_normalize,
                                'loc_mktb' => $loc_normalize,
                                'rep_na' => $rep_normal,
                                'fac_na' => $fac_normal,
                                'acc_na' => $acc_normal,
                                'loc_na' => $loc_normal
                            ];

                            $reputation_col[] = $rep_normalize;
                            $facilities_col[] = $fac_normalize;
                            $accredication_normalize[] = $acc_normalize;
                            $location_normalize[] = $loc_normalize;
                        }

                        $positive = [
                            'reputation'    => number_format(max($reputation_col), 4),
                            'facilities'    => number_format(max($facilities_col), 4),
                            'location'      => number_format(max($location_normalize), 4), 
                            'accredication' => number_format(max($accredication_normalize), 4),
                        ];

                        $negative = [
                            'reputation'    => number_format(min($reputation_col), 4),
                            'facilities'    => number_format(min($facilities_col), 4),
                            'location'      => number_format(min($location_normalize), 4), 
                            'accredication' => number_format(min($accredication_normalize), 4),
                        ];

                        $data['positive'] = $positive;
                        $data['negative'] = $negative;

                        $data['normalize_alt'] = []; 

                        foreach($data_univ as $i => $univ) {   
                            $solusi_positif = sqrt(
                                pow($positive['reputation'] - $univ['rep_mktb'], 2) +
                                pow($positive['facilities'] - $univ['fac_mktb'], 2) +
                                pow($positive['accredication'] - $univ['acc_mktb'], 2) +
                                pow($positive['location'] - $univ['loc_mktb'], 2)
                            );

                            $solusi_negatif = sqrt(
                                pow($negative['reputation'] - $univ['rep_mktb'], 2) +
                                pow($negative['facilities'] - $univ['fac_mktb'], 2) +
                                pow($negative['accredication'] - $univ['acc_mktb'], 2) +
                                pow($negative['location'] - $univ['loc_mktb'], 2)
                            );

                            $distance = $solusi_negatif / ($solusi_negatif + $solusi_positif);

                            $data['normalize_alt'][] = [
                                'university_id' => $univ['university_id'],
                                'reputation_na' => number_format($univ['rep_na'], 4),
                                'facilities_na' => number_format($univ['fac_na'], 4),
                                'accredication_na' => number_format($univ['acc_na'], 4),
                                'location_na' => number_format($univ['loc_na'], 4),
                                'rep_mktb' => number_format($univ['rep_mktb'], 4),
                                'fac_mktb' => number_format($univ['fac_mktb'], 4),
                                'acc_mktb' => number_format($univ['acc_mktb'], 4),
                                'loc_mktb' => number_format($univ['loc_mktb'], 4),
                                'solution_positif' => number_format($solusi_positif, 4),
                                'solution_negatif' => number_format($solusi_negatif, 4),
                                'distance' => number_format($distance, 4),
                            ];

                            $univ_data = collect($all_coordinate_breakdown)->firstWhere('university_id', $univ['university_id']);
                            $student_id = collect($all_coordinate_breakdown)->firstWhere('university_id', $univ_id)['student_id'];
                            
                            $data['final_log'][] = [
                                'university_id' => $univ['university_id'],
                                'session_id' => $session_id,
                                'student_id' => $student_id,
                                'reputation_rating' => $univ_data['reputation'],                        
                                'facilities_rating' => $univ_data['facilities'],                       
                                'location_rating' => $univ_data['location'],
                                'accredication_rating' => $univ_data['accredication'],                  
                                'reputation_nk' => $rep_nk,                
                                'facilities_nk' => $fac_nk,                
                                'location_nk' => $loc_nk,                  
                                'accredication_nk' => $acc_nk,             
                                'reputation_na' => $univ['rep_na'],
                                'facilities_na' => $univ['fac_na'],
                                'location_na' => $univ['loc_na'],
                                'accredication_na' => $univ['acc_na'],
                                'reputation_mktb' => $univ['rep_mktb'],
                                'facilities_mktb' => $univ['fac_mktb'],
                                'location_mktb' => $univ['loc_mktb'],
                                'accredication_mktb' => $univ['acc_mktb'],
                                'reputation_pos' => $positive['reputation'],
                                'facilities_pos' => $positive['facilities'],
                                'location_pos' => $positive['location'],
                                'accredication_pos' => $positive['accredication'],
                                'reputation_neg' => $negative['reputation'],
                                'facilities_neg' => $negative['facilities'],
                                'location_neg' => $negative['location'],
                                'accredication_neg' => $negative['accredication'],
                                'solusi_positif' => $solusi_positif,
                                'solusi_negatif' => $solusi_negatif,
                                'distance' => $distance,
                            ];
                        }

                            $sorted = collect($data['normalize_alt'])->sortByDesc('distance')->values();

                            $data['final_result'] = $sorted->all();
                            $top3 = $sorted->take(3);

                            foreach ($data['final_result'] as $item) {
                                $log = collect($data['final_log'])->firstWhere('university_id', $item['university_id']);
                                if ($log) {
                                    LogTopsis::create($log);
                                }
                            }

                            foreach ($top3 as $item) {
                                  $student = DB::table('table_student')
                                    ->select('student_id')
                                    ->where('user_id', '=', Auth::user()->user_id)
                                    ->first();


                                $university_data = DB::table('table_university')
                                    ->select('university_id', 'university_type', 'province_id', 'city_id')
                                    ->where('university_id', '=', $item['university_id'])
                                    ->first();

                                $result = ResultRecommendation::create([
                                    'student_id' => $student->student_id,
                                    'session_id' => $session_id,
                                    'result_date' => Carbon::now(),
                                    'university_id' => $item['university_id'],
                                    'province_id' => $university_data->province_id,
                                    'city_id' => $university_data->city_id,
                                    'university_type' => $university_data->university_type,
                                    'major_id' => session('selected_majors')[0],
                                    'result_score' => $item['distance'],
                                    'created_at' => Carbon::now(),
                                ]);

                                StudentPreference::create([
                                    'recommendation_id' => $result->recommendation_id,
                                    'session_id' => $session_id,
                                    'student_id' => $student->student_id,
                                    'location_preference' => $location,
                                    'coordinate' => $coordinate ,
                                    'enabled_dorm' => '0',
                                    'enable_scholarship' => $enabled_scholarship == NULL ? "0" : $enabled_scholarship,
                                    'other_major' => implode(',', array_slice(session('selected_majors'), 1)),
                                    'priority_1' => session('ranking')[0]['category_name'],
                                    'priority_2' => session('ranking')[1]['category_name'],
                                    'priority_3' => session('ranking')[2]['category_name'],
                                    'priority_4' => session('ranking')[3]['category_name'],
                                ]);
                            }
                    $saved_results = ResultRecommendation::where('session_id', $session_id)->get();

                    return response()->json([
                        'status' => 1,
                        'message' => 'Data rekomendasi berhasil disimpan.',
                        'intended_url' => route('home')
                    ]);
            }   
        }

        else {
            if (session('lk_pre') == 'Jabodetabek') {
                if(session('univ_type') == "PTS")  {
                    if(session('enable_dorm') == '1') {
                        if (session('is_beasiswa') == '1') {
                            $filter_university = DB::table('table_university')
                                ->select('table_university.university_id','table_university.university_name', 'table_university.city_id','table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                                ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                                ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                                ->where('table_university.university_type', '=', 'PTS')
                                ->where('table_province.province_id', '=', "PV-001")
                                ->where('table_university.is_available_scholarship', '=', '1')
                                ->where('table_university.dorm_avillable', '=', '1')
                                ->whereIn('table_univ_major.major_id', session('selected_majors'))
                                ->get();
                        }

                        else {
                            $filter_university = DB::table('table_university')
                                ->select('table_university.university_id','table_university.university_name', 'table_university.city_id', 'table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                                ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                                ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                                ->where('table_university.university_type', '=', 'PTS')
                                ->where('table_province.province_id', '=', "PV-001")
                                ->where('table_university.dorm_avillable', '=', '1')
                                ->whereIn('table_univ_major.major_id', session('selected_majors'))
                                ->get();
                        }
                    }
                    else {
                            $filter_university = DB::table('table_university')
                                ->select('table_university.university_id','table_university.university_name','table_university.city_id', 'table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                                ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                                ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                                ->where('table_university.university_type', '=', 'PTS')
                                ->where('table_province.province_id', '=', "PV-001")
                                ->whereIn('table_univ_major.major_id', session('selected_majors'))
                                ->get();
                    }
                }

                else {
                    if(session('enable_dorm') == '1') {
                        $filter_university = DB::table('table_university')
                            ->select('table_university.university_id','table_university.university_name', 'table_university.city_id','table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                            ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                            ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                            ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                            ->where('table_university.university_type', '=', 'PTN')
                            ->where('table_province.province_id', '=', "PV-001")
                            ->whereIn('table_univ_major.major_id', session('selected_majors'))
                            ->where('table_university.dorm_avillable', '=', '1')
                            ->get();
                    }
                    else {
                        $filter_university = DB::table('table_university')
                            ->select('table_university.university_id','table_university.university_name', 'table_university.city_id','table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                            ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                            ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                            ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                            ->where('table_university.university_type', '=', 'PTN')
                            ->where('table_province.province_id', '=', "PV-001")
                            ->whereIn('table_univ_major.major_id', session('selected_majors'))
                            ->get();
                    }
                }

            }

            else {
                if(session('univ_type') == "PTS")  {
                    if(session('enable_dorm') == '1') {
                        if (session('is_beasiswa') == '1') {
                            $filter_university = DB::table('table_university')
                                ->select('table_university.university_id','table_university.university_name', 'table_university.city_id','table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                                ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                                ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                                ->where('table_university.university_type', '=', 'PTS')
                                ->whereIn('table_province.province_id', ['PV-003', 'PV-004', 'PV-005'])
                                ->where('table_university.is_available_scholarship', '=', '1')
                                ->where('table_university.dorm_avillable', '=', '1')
                                ->whereIn('table_univ_major.major_id', session('selected_majors'))
                                ->get();
                        }

                        else {
                            $filter_university = DB::table('table_university')
                                ->select('table_university.university_id','table_university.university_name', 'table_university.city_id','table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                                ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                                ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                                ->where('table_university.university_type', '=', 'PTS')
                                ->whereIn('table_province.province_id', ['PV-003', 'PV-004', 'PV-005'])
                                ->where('table_university.dorm_avillable', '=', '1')
                                ->whereIn('table_univ_major.major_id', session('selected_majors'))
                                ->get();
                        }
                    }
                    else {
                            $filter_university = DB::table('table_university')
                                ->select('table_university.university_id','table_university.university_name','table_university.city_id', 'table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                                ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                                ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                                ->where('table_university.university_type', '=', 'PTS')
                                ->whereIn('table_province.province_id', ['PV-003', 'PV-004', 'PV-005'])
                                ->whereIn('table_univ_major.major_id', session('selected_majors'))
                                ->get();
                    }
                }

                else {
                    if(session('enable_dorm') == '1') {
                        $filter_university = DB::table('table_university')
                            ->select('table_university.university_id','table_university.university_name', 'table_university.city_id','table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                            ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                            ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                            ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                            ->where('table_university.university_type', '=', 'PTN')
                                ->whereIn('table_province.province_id', ['PV-003', 'PV-004', 'PV-005'])
                            ->whereIn('table_univ_major.major_id', session('selected_majors'))
                            ->where('table_university.dorm_avillable', '=', '1')
                            ->get();
                    }
                    else {
                        $filter_university = DB::table('table_university')
                            ->select('table_university.university_id','table_university.university_name', 'table_university.city_id','table_university.university_accreditation','table_university.facilities','table_university.university_ranking','table_university.university_coordinate','table_univ_major.univ_major_accreditation', 'table_univ_major.major_id')
                            ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                            ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                            ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                            ->where('table_university.university_type', '=', 'PTN')
                                ->whereIn('table_province.province_id', ['PV-003', 'PV-004', 'PV-005'])
                            ->whereIn('table_univ_major.major_id', session('selected_majors'))
                            ->get();
                    }
                }
            }

            if (count($filter_university) <= 1 ) {
                return response()->json(['status' => 'not_enough', 'message' =>  __('fitur1.body_noresult')]);
            }


            else {
                if(session('lk_pre') == 'Jabodetabek') {
                    $cityCoordinates = [
                    'CT-001' => '-6.3048, 106.6536',
                    'CT-003' => '-6.3048, 106.6536',
                    'CT-011' => '-6.1744, 106.8270',
                    'CT-012' => '-6.1744, 106.8270',
                    'CT-013' => '-6.1744, 106.8270',
                    'CT-014' => '-6.1744, 106.8270',
                    'CT-009' => '-6.5940, 106.7906',
                    'CT-010' => '-6.4025, 106.7942',
                    'CT-008' => '-6.2383, 106.9756',
                    ];

                $cityIds = $filter_university->pluck('city_id')->values()->toArray();
                $matchedCoordinates = [];

                foreach ($cityIds as $cityId) {
                    if (isset($cityCoordinates[$cityId])) {
                        $matchedCoordinates[$cityId] = $cityCoordinates[$cityId]; 
                    }
                }

                if (!empty($matchedCoordinates)) {
                    session()->put('coordinates', $matchedCoordinates);
                    session()->put('coordinate', reset($matchedCoordinates));
                }

            }

             else {
                    $cityCoordinates = [
                    'CT-017' => '-6.9902, 110.4229',
                    'CT-015' => '-6.9902, 110.4229',
                    'CT-020' => '-6.9902, 110.4229',
                    'CT-018' => '-6.9902, 110.4229',
                    'CT-016' => '-6.9902, 110.4229',
                    'CT-019' => '-6.9902, 110.4229',
                    'CT-022' => '-7.2427, 112.7394',
                    'CT-021' => '-7.2427, 112.7394',
                    'CT-023' => '-7.8011, 110.3648',
                    'CT-025' => '-7.8011, 110.3648',
                    'CT-024' => '-7.8011, 110.3648',
                    ];

                $cityIds = $filter_university->pluck('city_id')->unique()->values()->toArray();
                $matchedCoordinates = [];

                foreach ($cityIds as $cityId) {
                    if (isset($cityCoordinates[$cityId])) {
                        $matchedCoordinates[$cityId] = $cityCoordinates[$cityId]; 
                    }
                }

                if (!empty($matchedCoordinates)) {
                    session()->put('coordinates', $matchedCoordinates);
                    session()->put('coordinate', reset($matchedCoordinates));
                }
            }

                $location = session('dn_loc');
                $coordinate = session('coordinate');
                $distance_preference = session('distance');
                $have_place = session('have_dorm');
                $enabled_dorm = session('enable_dorm');
                $enabled_scholarship = session('is_beasiswa');
            
                $preferred_major_id = session('selected_majors')[0];
                
                $data = [];

                $weight_acc_arr = [];
                $weight_loc_arr = [];

                $session_id = 'RS_' . Auth::id() . '_' . Str::uuid();

                $groupped = $filter_university->groupBy('university_id');
                $matchedCoordinates = session('coordinates');
                session()->put('coordinates', $matchedCoordinates);

                $cityCoordinates = session('coordinates');

                $univData = $filter_university->map(function($item) use ($cityCoordinates) {
                    return (object) [
                        'university' => $item->university_name,
                        'university_id' => $item->university_id,
                        'city' => $item->city_id,
                        'university_coordinate' => $item->university_coordinate,
                        'univ_major_accreditation' => $item->univ_major_accreditation,
                        'univ_accredication' => $item->university_accreditation,
                        'univ_rating' => $item->university_ranking,
                        'facilities' => $item->facilities,
                        'city_coordinate' => $cityCoordinates[$item->city_id] ?? null, 
                    ];

                });

                $groupped = $univData->groupBy('university_id');

                    $all_coordinate_breakdown = $groupped->map(function($items) use ($preferred_major_id) {
                        $count_major = $items->count();

                        $preferred = $items->firstWhere('major_id', $preferred_major_id);
                        $selected = ($count_major > 1 && $preferred) ? $preferred : $items->first();
                        list($lang_home, $long_home) = explode(',', $selected->city_coordinate ?? session('coordinate'));                        
                        $radians_lang_home = deg2rad($lang_home);
                        $radians_long_home = deg2rad($long_home);
                       
                            list($lang, $long) = explode(',', $selected->university_coordinate);
                            $radians_lang = deg2rad($lang);
                            $radians_long = deg2rad($long);
                            $subr_lang = $radians_lang - $radians_lang_home;
                            $subr_long = $radians_long - $radians_long_home;
                            $count_a = pow(sin($subr_lang / 2), 2) + cos($radians_lang_home) * cos($radians_lang) * pow(sin($subr_long / 2), 2);
                            $count_c = 2 * atan2(sqrt($count_a), sqrt(1 - $count_a));
                            $count_d = 6371 * $count_c;

                            $student_id = DB::table('table_student')
                                ->select('table_student.student_id')
                                ->where('table_student.user_id', Auth::user()->user_id)
                                ->first();

                            return [
                                'university' => $selected->university,
                                'university_id' => $selected->university_id,
                                'university_coordinate' => $selected->university_coordinate,
                                'univ_major_accreditation' => $selected->univ_major_accreditation,
                                'univ_accredication' => $selected->univ_accredication,
                                'univ_rating' => $selected->univ_rating,
                                'facilities' =>  $selected->facilities,
                                'city_coordinate' => $selected->city_coordinate,
                                'radians_lang' => number_format($radians_lang, 5),
                                'radians_long' => number_format($radians_long, 5),
                                'subr_lang' => number_format($subr_lang, 5),
                                'subr_long' => number_format($subr_long, 5),
                                'count_a' =>  number_format($count_a, 10) ,
                                'count_c' => round($count_c, 5),
                                'lang' => $lang,
                                'long' => $long,
                                'count_d' => round($count_d, 2),
                                'student_id' => $student_id->student_id,
                            ];
                    })->values();

                    $weight_list = [];

                    $master_facilities = [
                        "Perpustakaan", "Laboratorium", "Studio", "Lapangan Basket", "Lapangan Sepak Bola",
                        "Gym", "Kantin", "WiFi", "Auditorium", "Student Lounge", "Carrer Center",
                        "ATM Center", "Layanan Konseling", "Fasilitas untuk Disabilitas", "Klinik"
                    ];

                    foreach($all_coordinate_breakdown as $row) {
                        $univ_id = $row['university_id'];
                    
                    if (round($row['count_d'], 2) <= 3) {
                        $weight_list[$univ_id]['location'] = 5;
                    } else if (round($row['count_d'],2) >3 && round($row['count_d'],2) <= 6) {
                        $weight_list[$univ_id]['location'] = 4;
                    } else if (round($row['count_d'],2) >6 && round($row['count_d'],2) <= 9) {
                        $weight_list[$univ_id]['location'] = 3;
                    } else if (round($row['count_d'],2) >9 && round($row['count_d'],2) <= 12) {
                        $weight_list[$univ_id]['location'] = 2;
                    } else if (round($row['count_d'],2) >12 && round($row['count_d'],2) <= 15) {
                        $weight_list[$univ_id]['location'] = 1;
                    } else {
                        $weight_list[$univ_id]['location'] = 1;
                    }

                        /* Bobot untuk akreditasi jurusan */
                        if ($row['univ_major_accreditation'] == "Unggul" || $row['univ_major_accreditation'] == "A") {
                            $weight_list[$univ_id]['accredication'] = 5;
                        } else if ($row['univ_major_accreditation'] == "Baik Sekali" || $row['univ_major_accreditation'] == "B") {
                            $weight_list[$univ_id]['accredication'] = 3;
                        } else {
                            $weight_list[$univ_id]['accredication'] = 1;
                        }

                        if ($row['univ_accredication'] == "Unggul" || $row['univ_accredication'] == "A") {
                            $univ_acc = 5;
                        } else if ($row['univ_accredication'] == "Baik Sekali" || $row['univ_accredication'] == "B") {
                            $univ_acc = 3;
                        } else {
                            $univ_acc = 1;
                        }

                        if ($row['univ_rating'] <= 1000) {
                            $univ_rating = 5;
                        } else if ($row['univ_rating'] > 1000 && $row['univ_rating'] <= 5000 ) {
                            $univ_rating = 4;
                        } else if ($row['univ_rating'] > 5000 && $row['univ_rating'] <= 10000 ) {
                            $univ_rating = 3;
                        } else if ($row['univ_rating'] > 10000 && $row['univ_rating'] <= 250000 ) {
                            $univ_rating = 2;
                        } else {
                            $univ_rating = 1;
                        }

                       $weight_list[$univ_id] ['reputation'] = round( $univ_acc + $univ_rating) / 2;
                    
                        $facilities = json_decode($row['facilities'], true);

                        if (!is_array($facilities)) {
                            $facilities = []; 
                        }

                            $count = 0;
                            foreach ($master_facilities as $facility) {
                                if (in_array(trim($facility), $facilities)) {
                                    $count++;
                                }
                            }

                         if ($count >=13) {
                            $weight_list[$univ_id] ['facilities'] = 5;
                         }

                         else if ($count >=10) {
                            $weight_list[$univ_id] ['facilities'] = 4;
                         }
                         else if ($count >=7) {
                            $weight_list[$univ_id] ['facilities'] = 3;
                         }
                        else if ($count >=4) {
                            $weight_list[$univ_id] ['facilities'] = 2;
                         }
                        else {
                            $weight_list[$univ_id] ['facilities'] = 1;
                         }

                        $all_coordinate_breakdown = $all_coordinate_breakdown->map(function($item) use ($weight_list) {
                            $univ_id = $item['university_id'];
                            $weights = $weight_list[$univ_id] ?? [];

                            return array_merge($item, $weights);
                        });
                        
                    }


                    foreach($all_coordinate_breakdown as $item) {
                        LogFilterAwal::create([
                            'session_id' => $session_id,
                            'university_id' => $item['university_id'],
                            'student_id' => $item['student_id']
                        ]);     
                        
                        LogHaversinr::create([
                            'university_id' => $item['university_id'],
                            'session_id' => $session_id,
                            'student_id' => $item['student_id'],
                            'univ_lang' => $item['lang'],
                            'univ_long' => $item['long'],
                            'lang_radians' => $item['radians_lang'],
                            'long_radians' => $item['radians_long'],
                            'subr_lang' => $item['subr_lang'],
                            'subr_long' => $item['subr_long'],
                            'a_value' => $item['count_a'],
                            'c_value' => $item['count_c'],
                            'd_value' => $item['count_d'],
                        ]);                            
                    }
                    
                    $all_category = $weight_list;

                    session(['all_category' => $all_category]);

                    session(['all_coordinate_breakdown' => $all_coordinate_breakdown]);

                        $data_univ = [];
                        $reputation_col = [];
                        $facilities_col = [];
                        $accredication_normalize = [];
                        $location_normalize = [];
                        $data['final_log'] = [];
                        $final_result = [];

                        $total_rep_score = 0;
                        $total_fac_score = 0;
                        $total_acc_score = 0;
                        $total_loc_score = 0;

                        foreach ($all_category as $univ_id => $row) {
                            $total_rep_score += pow($row['reputation'], 2);
                            $total_fac_score += pow($row['facilities'], 2);
                            $total_acc_score += pow($row['accredication'], 2);
                            $total_loc_score += pow($row['location'], 2);
                        }

                        $rep_nk = number_format(sqrt($total_rep_score), 4);
                        $fac_nk = number_format(sqrt($total_fac_score), 4);
                        $acc_nk = number_format(sqrt($total_acc_score), 4);
                        $loc_nk = number_format(sqrt($total_loc_score), 4);

                        $data['rep_nk'] = $rep_nk;
                        $data['fac_nk'] = $fac_nk;
                        $data['acc_nk'] = $acc_nk;
                        $data['loc_nk'] = $loc_nk;


                        $ranking = session('ranking');
                        $reputationWeight = collect($ranking)->firstWhere('category_name', 'Reputasi')['weight'] ?? 0;
                        $facilitiesWeight = collect($ranking)->firstWhere('category_name', 'Fasilitas')['weight'] ?? 0;
                        $accredicationWeight = collect($ranking)->firstWhere('category_name', 'Akreditasi Jurusan')['weight'] ?? 0;
                        $locationWeight = collect($ranking)->firstWhere('category_name', 'Lokasi')['weight'] ?? 0;
                                                
                        foreach($all_category as $univ_id => $cdt) {
                            $rep_normal = $cdt['reputation'] / $rep_nk;
                            $fac_normal = $cdt['facilities'] / $fac_nk;
                            $acc_normal = $cdt['accredication'] / $acc_nk;
                            $loc_normal = $cdt['location'] / $loc_nk;

                            $rep_normalize = $reputationWeight * $rep_normal;
                            $fac_normalize = $facilitiesWeight * $fac_normal;
                            $acc_normalize = $accredicationWeight * $acc_normal;
                            $loc_normalize = $locationWeight * $loc_normal;

                            $data_univ[] = [
                                'university_id' => $univ_id,
                                'rep_mktb' => $rep_normalize,
                                'fac_mktb' => $fac_normalize,
                                'acc_mktb' => $acc_normalize,
                                'loc_mktb' => $loc_normalize,
                                'rep_na' => $rep_normal,
                                'fac_na' => $fac_normal,
                                'acc_na' => $acc_normal,
                                'loc_na' => $loc_normal
                            ];


                            $reputation_col[] = $rep_normalize;
                            $facilities_col[] = $fac_normalize;
                            $accredication_normalize[] = $acc_normalize;
                            $location_normalize[] = $loc_normalize;
                        }

                        $positive = [
                            'reputation'    => number_format(max($reputation_col), 4),
                            'facilities'    => number_format(max($facilities_col), 4),
                            'location'      => number_format(max($location_normalize), 4), 
                            'accredication' => number_format(max($accredication_normalize), 4),
                        ];

                        $negative = [
                            'reputation'    => number_format(min($reputation_col), 4),
                            'facilities'    => number_format(min($facilities_col), 4),
                            'location'      => number_format(min($location_normalize), 4), 
                            'accredication' => number_format(min($accredication_normalize), 4),
                        ];

                        $data['positive'] = $positive;
                        $data['negative'] = $negative;

                        $data['normalize_alt'] = []; 

                        foreach($data_univ as $i => $univ) {   
                            $solusi_positif = sqrt(
                                pow($positive['reputation'] - $univ['rep_mktb'], 2) +
                                pow($positive['facilities'] - $univ['fac_mktb'], 2) +
                                pow($positive['accredication'] - $univ['acc_mktb'], 2) +
                                pow($positive['location'] - $univ['loc_mktb'], 2)
                            );

                            $solusi_negatif = sqrt(
                                pow($negative['reputation'] - $univ['rep_mktb'], 2) +
                                pow($negative['facilities'] - $univ['fac_mktb'], 2) +
                                pow($negative['accredication'] - $univ['acc_mktb'], 2) +
                                pow($negative['location'] - $univ['loc_mktb'], 2)
                            );

                            $distance = $solusi_negatif / ($solusi_negatif + $solusi_positif);

                            $data['normalize_alt'][] = [
                                'university_id' => $univ['university_id'],
                                'reputation_na' => number_format($univ['rep_na'], 4),
                                'facilities_na' => number_format($univ['fac_na'], 4),
                                'accredication_na' => number_format($univ['acc_na'], 4),
                                'location_na' => number_format($univ['loc_na'], 4),
                                'rep_mktb' => number_format($univ['rep_mktb'], 4),
                                'fac_mktb' => number_format($univ['fac_mktb'], 4),
                                'acc_mktb' => number_format($univ['acc_mktb'], 4),
                                'loc_mktb' => number_format($univ['loc_mktb'], 4),
                                'solution_positif' => number_format($solusi_positif, 4),
                                'solution_negatif' => number_format($solusi_negatif, 4),
                                'distance' => number_format($distance, 4),
                            ];

                            $univ_data = collect($all_coordinate_breakdown)->firstWhere('university_id', $univ['university_id']);
                            $student_id = collect($all_coordinate_breakdown)->firstWhere('university_id', $univ_id)['student_id'];
                            
                            $data['final_log'][] = [
                                'university_id' => $univ['university_id'],
                                'session_id' => $session_id,
                                'student_id' => $student_id,
                                'reputation_rating' => $univ_data['reputation'],                        
                                'facilities_rating' => $univ_data['facilities'],                       
                                'location_rating' => $univ_data['location'],
                                'accredication_rating' => $univ_data['accredication'],                  
                                'reputation_nk' => $rep_nk,                
                                'facilities_nk' => $fac_nk,                
                                'location_nk' => $loc_nk,                  
                                'accredication_nk' => $acc_nk,             
                                'reputation_na' => $univ['rep_na'],
                                'facilities_na' => $univ['fac_na'],
                                'location_na' => $univ['loc_na'],
                                'accredication_na' => $univ['acc_na'],
                                'reputation_mktb' => $univ['rep_mktb'],
                                'facilities_mktb' => $univ['fac_mktb'],
                                'location_mktb' => $univ['loc_mktb'],
                                'accredication_mktb' => $univ['acc_mktb'],
                                'reputation_pos' => $positive['reputation'],
                                'facilities_pos' => $positive['facilities'],
                                'location_pos' => $positive['location'],
                                'accredication_pos' => $positive['accredication'],
                                'reputation_neg' => $negative['reputation'],
                                'facilities_neg' => $negative['facilities'],
                                'location_neg' => $negative['location'],
                                'accredication_neg' => $negative['accredication'],
                                'solusi_positif' => $solusi_positif,
                                'solusi_negatif' => $solusi_negatif,
                                'distance' => $distance,
                            ];
                        }

                            $sorted = collect($data['normalize_alt'])->sortByDesc('distance')->values();

                            $data['final_result'] = $sorted->all();
                            $top3 = $sorted->take(3);

                            foreach ($data['final_result'] as $item) {
                                $log = collect($data['final_log'])->firstWhere('university_id', $item['university_id']);
                                if ($log) {
                                    LogTopsis::create($log);
                                }

                                Log::info($log);
                            }

                            foreach ($top3 as $item) {
                                  $student = DB::table('table_student')
                                    ->select('student_id')
                                    ->where('user_id', '=', Auth::user()->user_id)
                                    ->first();


                                $university_data = DB::table('table_university')
                                    ->select('university_id', 'university_type', 'province_id', 'city_id')
                                    ->where('university_id', '=', $item['university_id'])
                                    ->first();

                                $result = ResultRecommendation::create([
                                    'student_id' => $student->student_id,
                                    'session_id' => $session_id,
                                    'result_date' => Carbon::now(),
                                    'university_id' => $item['university_id'],
                                    'province_id' => $university_data->province_id,
                                    'city_id' => $university_data->city_id,
                                    'university_type' => $university_data->university_type,
                                    'major_id' => session('selected_majors')[0],
                                    'result_score' => $item['distance'],
                                    'created_at' => Carbon::now(),
                                ]);

                                StudentPreference::create([
                                    'recommendation_id' => $result->recommendation_id,
                                    'session_id' => $session_id,
                                    'student_id' => $student->student_id,
                                    'location_preference' => $location,
                                    'coordinate' => $coordinate ,
                                    'enabled_dorm' => $enabled_dorm,
                                    'enable_scholarship' => $enabled_scholarship == NULL ? "0" : $enabled_scholarship,
                                    'other_major' => implode(',', array_slice(session('selected_majors'), 1)),
                                    'priority_1' => session('ranking')[0]['category_name'],
                                    'priority_2' => session('ranking')[1]['category_name'],
                                    'priority_3' => session('ranking')[2]['category_name'],
                                    'priority_4' => session('ranking')[3]['category_name'],
                                ]);
                            }
                    $saved_results = ResultRecommendation::where('session_id', $session_id)->get();

                    return response()->json([
                        'status' => 1,
                        'message' => 'Data rekomendasi berhasil disimpan.',
                        'intended_url' => route('home')
                    ]);

                    }

        }    
    }
            public function univ_filter_datatable() {        
                $filter_univ = DB::table('table_university')
                ->select('table_university.university_name', 'table_university.reputation_rating', 'table_university.facilities_rating', 'table_university.environment_rating', 'table_university.university_coordinate','table_univ_major.univ_major_accreditation')
                ->join('table_province', 'table_university.province_id', '=', 'table_province.province_id')
                ->join('table_city', 'table_university.city_id', '=', 'table_city.city_id')
                ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
                ->where('table_university.university_type', '=', session('univ_type'))
                ->where('table_province.province_name', '=', session('province_name'))
                ->where('table_city.city_name', '=', session('city_name'))
                ->where('table_univ_major.major_id', '=', session('selected_majors'))
                ->where('table_university.is_available_scholarship', '=', session('is_beasiswa'))
                ->get();
                
        return DataTables::of($filter_univ) 
            ->make(true);
    }

    public function topsisCalcDetail($session_id, $student_id) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('calculation_rs.topsiscalc')) {
             return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);           
        }     
        
        $data['topsis_detail'] = DB::table('table_result_recommendation')
            ->join('table_university','table_result_recommendation.university_id', 'table_university.university_id')
            ->where('table_result_recommendation.session_id', $session_id)
            ->where('table_result_recommendation.student_id', $student_id)
            ->get();

            $data['logfa'] = DB::table('table_log_filterawal')
                ->join('table_university','table_log_filterawal.university_id', '=', 'table_university.university_id')
                ->join('table_province','table_university.province_id', '=', 'table_province.province_id')
                ->join('table_city','table_university.city_id', '=', 'table_city.city_id')
                ->where('table_log_filterawal.session_id', $session_id)
                ->get();


        $data['logfh'] = DB::table('table_log_haversine')
            ->join('table_university','table_log_haversine.university_id', 'table_university.university_id')
            ->where('table_log_haversine.session_id', $session_id)
            ->get();

        $data['logtopsis'] = DB::table('table_log_topsis')
            ->join('table_university','table_log_topsis.university_id', 'table_university.university_id')
            ->where('table_log_topsis.session_id', $session_id)
            ->get();

        return view('recommendation.topsis_calc', $data);
    }

    public function getCityDatalk($province_id) {
        $city_data = DB::table('table_city')
            ->select('table_city.city_id', 'table_city.city_name')
            ->join('table_province', 'table_city.province_id', '=', 'table_province.province_id')
            ->where('table_city.province_id', '=', $province_id)
            ->whereNotIn('table_city.city_name', ['Kota Bandung'])
            ->whereNotIn('table_city.city_id', ['CT-027', 'CT-028','CT-029','CT-030','CT-031','CT-032'])
            ->get();
        
        return response()->json([
            'city_name' => $city_data,
        ]);
    }

    public function getMajorName($majorgroup) {
        $majorName = DB::table('table_major')
            ->select('table_major.major_id', 'table_major.major_name')
            ->where('table_major.major_group', '=', $majorgroup)
            ->get();        

        return response()->json([
            'major_name' => $majorName,
        ]);
    }

    public function getAdmissionPath ($univ_type) {
        $admissionPath = DB::table('table_admission_path')
            ->select('table_admission_path.admission_path_id', 'table_admission_path.admission_path_type')
            ->where('table_admission_path.university_type_id', '=', $univ_type)
            ->get();    
            
        return response()->json([
            'admission_path_type' => $admissionPath,
        ]);
    }

    public function university_detail($id, $session_id) {
        $data['university'] =  University::findOrFail($id);

        $univ_type = DB::table('table_result_recommendation')
            ->select('table_result_recommendation.university_type')
            ->where('table_result_recommendation.session_id', '=', $session_id)
            ->first();

        if ($univ_type->university_type == 'PTN') {
             $data['student_pre'] = DB::table('table_student_preference')
                ->select('*')
                ->join('table_result_recommendation', 'table_student_preference.session_id', '=', 'table_result_recommendation.session_id')
                ->where('table_result_recommendation.session_id', '=', $session_id)
                ->where('table_result_recommendation.university_id', '=', $id)
                ->first();
        }

        else {
            $data['student_pre'] = DB::table('table_student_preference')
                ->select('*')
                ->join('table_result_recommendation', 'table_student_preference.session_id', '=', 'table_result_recommendation.session_id')
                ->join('table_univ_scholarship', 'table_result_recommendation.university_id', '=', 'table_univ_scholarship.university_id')
                ->join('table_scholarship', 'table_univ_scholarship.scholarship_id', '=', 'table_scholarship.scholarship_id')
                ->where('table_result_recommendation.session_id', '=', $session_id)
                ->where('table_result_recommendation.university_id', '=', $id)
                ->first();
        }

        
            $other_majors = optional($data['student_pre'])->other_major;

            $major_names = collect();

            if ($other_majors) {
                $major_ids = array_map('trim', explode(',', $other_majors));

                $major_names = DB::table('table_univ_major')
                    ->join('table_major', 'table_univ_major.major_id', '=', 'table_major.major_id')
                    ->where('table_univ_major.university_id', $id) 
                    ->whereIn('table_univ_major.major_id', $major_ids) 
                    ->pluck('table_major.major_name');
            }


            $data['major_names'] = $major_names;

        
            
        $data['student_pre_ptn'] = DB::table('table_student_preference')
            ->select('*')
            ->join('table_result_recommendation', 'table_student_preference.session_id', '=', 'table_result_recommendation.session_id')
            ->where('table_result_recommendation.university_id', '=', $id)
            ->first();
        
        $session_enable_scholarship = DB::table('table_student_preference')
            ->select('recommendation_id', 'session_id')
            ->where('enable_scholarship', '=', '1')
            ->where('session_id', $session_id)
            ->get();

        $recommendation_ids = $session_enable_scholarship->pluck('recommendation_id')->toArray();
        $session_ids = $session_enable_scholarship->pluck('session_id')->toArray();

        $university_in_session = DB::table('table_result_recommendation')
            ->select('university_id')
            ->where('university_id', $id)
            ->whereIn('session_id', $session_ids)
            ->get();

        $university_ids = $university_in_session->pluck('university_id')->toArray();

        if (empty($recommendation_ids) || empty($university_ids)) {
            $data['scholarship_data'] = collect();
        } else {
            $data['scholarship_data'] = DB::table('table_univ_scholarship')
                ->select('*')
                ->join('table_university', 'table_univ_scholarship.university_id', '=', 'table_university.university_id')
                ->join('table_scholarship', 'table_univ_scholarship.scholarship_id', '=', 'table_scholarship.scholarship_id')
                ->join('table_result_recommendation', 'table_univ_scholarship.university_id', '=', 'table_result_recommendation.university_id')
                ->join('table_student_preference', 'table_result_recommendation.recommendation_id', '=', 'table_student_preference.recommendation_id')
                ->whereIn('table_university.university_id', $university_ids)
                ->whereIn('table_result_recommendation.recommendation_id', $recommendation_ids)
                ->where('table_student_preference.enable_scholarship', '=', '1')
                ->get();     
        }

        $data['admissionpath_data'] = DB::table('table_univ_admisson_path')
            ->select('*')
            ->join('table_admission_path', 'table_univ_admisson_path.admission_path_id', 'table_admission_path.admission_path_id')
            ->where('table_univ_admisson_path.university_id', '=', $id)
            ->get();

         $data['place_data'] = DB::table('table_university')
            ->select('table_province.province_name', 'table_city.city_name')
            ->join('table_province', 'table_university.province_id', '=','table_province.province_id')
            ->join('table_city', 'table_university.city_id','=','table_city.city_id')
            ->where('table_university.university_id', '=', $id)
            ->first();

        $data['test_result'] = DB::table('table_university')
            ->select('table_univ_major.snbp_capacity', 'table_univ_major.snbt_capacity', 'table_univ_major.mandiri_capacity', 'table_univ_major.required_portofolio')
            ->join('table_result_recommendation', 'table_university.university_id', '=', 'table_result_recommendation.university_id')
            ->join('table_univ_major', 'table_university.university_id', '=', 'table_univ_major.university_id')
            ->join('table_major', 'table_univ_major.major_id', '=', 'table_major.major_id')
            ->whereColumn('table_univ_major.major_id', '=', 'table_result_recommendation.major_id')
            ->where('table_result_recommendation.session_id', '=', $session_id)
            ->where('table_university.university_id', '=', $id)
            ->first();

        
       return view ('university_detail.index', $data);
    }

}
