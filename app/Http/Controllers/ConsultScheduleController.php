<?php

namespace App\Http\Controllers;

use App\Models\Availabilities;
use App\Models\ConsultSchedule;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ConsultScheduleController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_schedule.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        $data['teacher'] = DB::table('table_teacher')
                ->select('table_teacher.teacher_id', 'table_teacher.teacher_name')
                ->get();
        
    $userId = Auth::user()->user_id;

    $data['currentStudentId'] = DB::table('table_student')
        ->where('user_id', $userId)
        ->value('student_id');


        return view ('consult_schedule.index', $data);
    }

    public function showAvailable() {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_schedule.show')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);    
        }

        $availabilities =  DB::table('table_avilabilities')
            ->select('table_avilabilities.availability_id', 'table_teacher.teacher_name', 'table_avilabilities.available_date', 'table_avilabilities.consult_place', 'table_avilabilities.start_time', 'table_avilabilities.end_time', 'table_avilabilities.availability_status', 'table_consult_schedule.schedule_status')
            ->join('table_teacher', 'table_avilabilities.teacher_id', '=','table_teacher.teacher_id')
            ->leftJoin('table_consult_schedule', function($join) {
                $join->on('table_avilabilities.availability_id', '=', 'table_consult_schedule.availability_id')
                    ->where('table_consult_schedule.is_active', '=', '1')
                    ->where('table_consult_schedule.schedule_status', '!=', 'Batal oleh Siswa');
            })            
            ->whereIn('table_avilabilities.availability_status', ['0','1', '2','3'])
            ->groupBy('table_avilabilities.availability_id','table_teacher.teacher_name','table_avilabilities.available_date','table_avilabilities.consult_place','table_avilabilities.start_time','table_avilabilities.end_time','table_avilabilities.availability_status','table_consult_schedule.schedule_status')
            ->get();
        
        $now = Carbon::now();
        $expiredEvent = DB::table('table_avilabilities')
            ->where(DB::raw("CONCAT(table_avilabilities.available_date, ' ', table_avilabilities.start_time)"), '<', $now)
            ->pluck('table_avilabilities.availability_id');

        
        Availabilities::whereIn('table_avilabilities.availability_id', $expiredEvent)
            ->update([
                'availability_status' => '0',
            ]);
    
        $events = $availabilities->map(function ($item) {
            if ($item->availability_status == 0) {
                $color = '#FF746C';
            }

            else if ($item->availability_status == 1) {
                $color = '#77DD77';

            }

            else if ($item->availability_status == 2) {
                $color = '#96E0FD';
            }

            else if ($item->availability_status == 3) {
                $color = '#800080';
            }

            else {
                $color = '#808080';
            }
            
        return [
                'id' => $item->availability_id,
                'title' => $item->teacher_name,
                'body' => $item->consult_place,
                'start' => $item->available_date . 'T' . $item->start_time,
                'end' => $item->available_date . 'T' . $item->end_time,
                'extendedProps' => [
                    'place' => $item->consult_place,
                    'status' => $item->availability_status,
                    'teacher' => $item->teacher_name,
                    'availability_status' => $item->availability_status,
                    'schedule_status' => $item->schedule_status,
                ],                    
                'color' => $color,
            ];
        });

        return response()->json($events);
    }


    public function store(Request $request) {
        $lastSchedule = DB::table('table_consult_schedule')
            ->selectRaw('MAX(CAST(SUBSTRING(schedule_id, 4) AS UNSIGNED)) as max_number')
            ->value('max_number');

        $nextNumber = $lastSchedule ? $lastSchedule + 1 : 1;
        $schedule_id = 'SH-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();
            
            $availability_id = $request->input('availability_id');
            $user = Auth::user();

            Log::info($user->user_id);

            $student_id = DB::table('table_student')
                ->where('user_id', $user->user_id)
                ->value('student_id');

            if (!$student_id) {
                throw new Exception("Student ID tidak ditemukan.");
            }        

                ConsultSchedule::create([
                    'schedule_id' => $schedule_id,
                    'student_id' => $student_id,
                    'availability_id' => $availability_id,
                    'schedule_status' => 'Menunggu',
                    'created_at' => Carbon::now(),
                    'updated_at' => NULL
                ],
                
                Availabilities::findorFail($availability_id)
                    ->update([
                        'availability_status' => '2',
                    ])   
            
            );

            DB::commit();
            
            return response()->json([
                'status' => 1,
                'message' => __('masterdata.success_message_student')
            ]);
        }

        catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(),
            ]);
            return response()->json(['status' => 0, 'message' => __('message.error')]);
        }
    }
}
