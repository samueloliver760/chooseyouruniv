<?php

namespace App\Http\Controllers;

use App\Models\Availabilities;
use App\Models\ConsultSchedule;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScheduledConsultController extends Controller
{
    public function index() {
        /** @var \App\Models\User|null $user */
            $user = Auth::user();
        if (!$user || !$user->authorize('consult_schedule.scheduled')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        $student_id = DB::table('table_student') 
            ->select('table_student.student_id', 'table_student.student_name')
            ->join('table_user', 'table_student.user_id', '=', 'table_user.user_id')
            ->where('table_student.user_id', '=',  Auth::user()->user_id)
            ->first();

        $teacher_id = DB::table('table_teacher') 
            ->select('table_teacher.teacher_id', 'table_teacher.teacher_name')
            ->join('table_user', 'table_teacher.user_id', '=', 'table_user.user_id')
            ->where('table_teacher.user_id', '=',  Auth::user()->user_id)
            ->first();
        
        if (Auth::user()->user_role_id === 'R-001') {
            $data['consult'] = DB::table('table_avilabilities')
                ->select('table_teacher.teacher_name', 'table_avilabilities.availability_id','table_avilabilities.available_date', 'table_avilabilities.consult_place', 'table_avilabilities.start_time', 'table_avilabilities.end_time', 'table_teacher.teacher_name', 'table_consult_schedule.schedule_id', 'table_consult_schedule.schedule_status',  DB::raw('GROUP_CONCAT(table_student.student_name SEPARATOR ", ") as all_students'))
                ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
                ->join('table_consult_schedule', 'table_avilabilities.availability_id', '=', 'table_consult_schedule.availability_id')
                ->join('table_student', 'table_consult_schedule.student_id', '=', 'table_student.student_id')
                ->groupBy('table_avilabilities.availability_id','table_teacher.teacher_name','table_avilabilities.available_date','table_avilabilities.consult_place','table_avilabilities.start_time','table_avilabilities.end_time','table_consult_schedule.schedule_id','table_consult_schedule.schedule_status')
                ->get();
        }

        if (Auth::user()->user_role_id === 'R-002') {
             $data['consult'] = DB::table('table_avilabilities')
                ->select('table_teacher.teacher_name', 'table_avilabilities.availability_id','table_avilabilities.available_date', 'table_avilabilities.consult_place', 'table_avilabilities.start_time', 'table_avilabilities.end_time', 'table_teacher.teacher_name', 'table_consult_schedule.schedule_id', 'table_consult_schedule.schedule_status',  DB::raw('GROUP_CONCAT(table_student.student_name SEPARATOR ", ") as all_students'))
                ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
                ->join('table_consult_schedule', 'table_avilabilities.availability_id', '=', 'table_consult_schedule.availability_id')
                ->join('table_student', 'table_consult_schedule.student_id', '=', 'table_student.student_id')
                ->groupBy('table_avilabilities.availability_id','table_teacher.teacher_name','table_avilabilities.available_date','table_avilabilities.consult_place','table_avilabilities.start_time','table_avilabilities.end_time','table_consult_schedule.schedule_id','table_consult_schedule.schedule_status')
                ->havingRaw("GROUP_CONCAT(table_student.student_id SEPARATOR ',') LIKE ?", ["%{$student_id->student_id}%"])
                ->get();
        }   

        if (Auth::user()->user_role_id === 'R-003') {
            $data['consult'] = DB::table('table_avilabilities')
                ->select('table_teacher.teacher_name', 'table_avilabilities.availability_id','table_avilabilities.available_date', 'table_avilabilities.consult_place', 'table_avilabilities.start_time', 'table_avilabilities.end_time', 'table_teacher.teacher_name', 'table_consult_schedule.schedule_id', 'table_consult_schedule.schedule_status',  DB::raw('GROUP_CONCAT(table_student.student_name SEPARATOR ", ") as all_students'))
                ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
                ->join('table_consult_schedule', 'table_avilabilities.availability_id', '=', 'table_consult_schedule.availability_id')
                ->join('table_student', 'table_consult_schedule.student_id', '=', 'table_student.student_id')
                ->where('table_avilabilities.teacher_id', '=', $teacher_id->teacher_id)
                ->groupBy('table_avilabilities.availability_id','table_teacher.teacher_name','table_avilabilities.available_date','table_avilabilities.consult_place','table_avilabilities.start_time','table_avilabilities.end_time','table_consult_schedule.schedule_id','table_consult_schedule.schedule_status')
                ->get();
        }

        $data['user'] = DB::table('table_user')
            ->select('table_user.user_id','table_user.user_role_id')
            ->get();

        return view ('scheduled_consult.index', $data);
    }

    public function accept($schedule_id, $availabiliy_id) {
        try {
            DB::beginTransaction();
             $approve = ConsultSchedule::findorFail($schedule_id)
                ->update([
                    'schedule_status' => 'Aktif',
                    'is_active' => '1',
                    'updated_at' => Carbon::now(),
                ]);


            
            $unavailable = Availabilities::findorFail($availabiliy_id)
                ->update([
                    'availability_status' => '0',
                    'updated_at' => Carbon::now(),
                ]);
            
            
            if ($approve && $unavailable) {
                DB::commit();
            } 
        }
    
        catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));
        }
    }

    public function cancel($schedule_id, $availabiliy_id) {
        try {
            DB::beginTransaction();
             ConsultSchedule::findorFail($schedule_id)
                ->update([
                    'schedule_status' => 'Batal oleh Siswa',
                    'is_active' => '0',
                    'updated_at' => Carbon::now(),
                ]);

            Availabilities::findorFail($availabiliy_id)
                ->update([
                    'availability_status' => '3',
                    'updated_at' => Carbon::now(),
                ]);
            
            
            DB::commit();
                return response()->json([
                'status' => 1,
                'message' => __('masterdata.success_message_roles'),
            ]);
        }
    
        catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));
        }
    }

    public function unavailable($schedule_id, $availabiliy_id) {
        try {
            DB::beginTransaction();
             ConsultSchedule::findorFail($schedule_id)
                ->update([
                    'schedule_status' => 'Batal oleh Guru',
                    'is_active' => '0',
                    'updated_at' => Carbon::now(),
                ]);

            Availabilities::findorFail($availabiliy_id)
                ->update([
                    'availability_status' => '0',
                    'updated_at' => Carbon::now(),
                ]);
            
            
            DB::commit();
                return response()->json([
                'status' => 1,
                'message' => __('masterdata.success_message_roles'),
            ]);
        }
    
        catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));
        }
    }

    public function finish($schedule_id, $availabiliy_id) {
        try {
            DB::beginTransaction();
             ConsultSchedule::findorFail($schedule_id)
                ->update([
                    'schedule_status' => 'Selesai',
                    'updated_at' => Carbon::now(),
                    'is_active' => '0',
                ]);

            Availabilities::findorFail($availabiliy_id) 
                 ->update([
                    'availability_status' => '0',
                ]);               

            DB::commit();
            response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles')]);
        }
    
        catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));
        }
    }
}
