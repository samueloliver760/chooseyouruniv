<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class StudentPreferenceController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student_preference.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        return view ('log.log_student_preference');
    }

    public function datatable() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('student_preference.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }
        
        $student_pre = DB::table('table_student_preference')
            ->select(
                'table_student.student_name',
                'table_student_preference.session_id',
                'table_student_preference.location_preference',
                'table_province.province_name',
                'table_city.city_name',
                'table_university.university_type',
                'table_student_preference.other_major',
                'table_major.major_name',
                'table_student_preference.enabled_dorm',
                'table_student_preference.enable_scholarship',            
                'table_student_preference.priority_1',
                'table_student_preference.priority_2',
                'table_student_preference.priority_3',
                'table_student_preference.priority_4',
            )
            ->join('table_result_recommendation', 'table_student_preference.recommendation_id', '=', 'table_result_recommendation.recommendation_id')
            ->join('table_student', 'table_result_recommendation.student_id', '=', 'table_student.student_id')
            ->join('table_province', 'table_result_recommendation.province_id', '=', 'table_province.province_id')
            ->join('table_city', 'table_result_recommendation.city_id', '=', 'table_city.city_id')
            ->join('table_university','table_result_recommendation.university_id', '=', 'table_university.university_id')
            ->join('table_major','table_result_recommendation.major_id', '=', 'table_major.major_id')
            ->groupBy(
                'table_student.student_name',
                'table_student_preference.session_id',
                'table_student_preference.location_preference',
                'table_province.province_name',
                'table_city.city_name',
                'table_university.university_type',
                'table_major.major_name',
                'table_student_preference.priority_1',
                'table_student_preference.priority_2',
                'table_student_preference.priority_3',
                'table_student_preference.priority_4',
                'table_student_preference.other_major',
                'table_student_preference.enabled_dorm',
                'table_student_preference.enable_scholarship', 
            )
            ->get();         

            $student_pre->transform(function ($item) {
                if (!empty($item->other_major)) {
                    $ids = array_map('trim', explode(',', $item->other_major));
                    $majors = DB::table('table_major')
                        ->whereIn('major_id', $ids)
                        ->pluck('major_name')
                        ->implode(', ');
                    $item->other_major = $majors;
                }
                return $item;
            });

        return DataTables::of($student_pre) 
            ->make(true);
            
        }
    }

