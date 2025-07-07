<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class LogFilterAwalController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('log_awal.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('log_awal')]);
        }

        return view ('log.log_awal');
    }

    public function datatable() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('log_awal.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('log_awal')]);
        }
        
        $filter_awal = DB::table('table_log_filterawal')
            ->select('*')
            ->join('table_university', 'table_log_filterawal.university_id', 'table_university.university_id')
            ->join('table_student', 'table_log_filterawal.student_id', 'table_student.student_id')
            ->join('table_province', 'table_university.province_id', 'table_province.province_id')
            ->join('table_city', 'table_university.city_id', 'table_city.city_id')
            ->get();

            
        return DataTables::of($filter_awal) 
            ->make(true);
        }
    }

