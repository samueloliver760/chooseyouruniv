<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class LogHaversineController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('log_haversine.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('log_haversine')]);
        }

        return view ('log.log_haversine');
    }

        public function datatable() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('log_haversine.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('log_haversine')]);
        }
        
        $filter_awal = DB::table('table_log_haversine')
            ->select('*')
            ->join('table_university', 'table_log_haversine.university_id', 'table_university.university_id')
            ->join('table_student', 'table_log_haversine.student_id', 'table_student.student_id')
            ->get();

            
        return DataTables::of($filter_awal) 
            ->make(true);
        }
    }
