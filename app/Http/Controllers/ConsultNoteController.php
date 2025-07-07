<?php

namespace App\Http\Controllers;

use App\Models\ConsultNote;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class ConsultNoteController extends Controller
{
    public function index() {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        $data['student'] = DB::table('table_student')
            ->select('student_id','student_name')
            ->get();

        $student_id = DB::table('table_student') 
            ->select('table_student.student_id', 'table_student.student_name')
            ->join('table_user', 'table_student.user_id', '=', 'table_user.user_id')
            ->where('table_student.user_id', '=',  Auth::user()->user_id)
            ->first();
        
        if (Auth::user()->user_role_id == 'R-002') {
            $data['note_student'] = DB::table('table_consult_note')
                ->select('table_consult_note.note_id', 'table_avilabilities.available_date', 'table_avilabilities.start_time', 'table_avilabilities.end_time', 'table_student.student_name', 'table_teacher.teacher_name', 'table_consult_schedule.schedule_status', 'table_consult_note.note_topic', 'table_consult_note.note_description', 'table_consult_note.note_summary', 'table_consult_note.created_at', 'table_consult_note.updated_at')
                ->join('table_consult_schedule','table_consult_note.schedule_id', 'table_consult_schedule.schedule_id')
                ->join('table_avilabilities', 'table_consult_schedule.availability_id', '=', 'table_avilabilities.availability_id')
                ->join('table_student', 'table_consult_note.student_id', '=', 'table_student.student_id')
                ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
                ->whereIn('table_consult_schedule.schedule_status', ['Selesai', 'Aktif'])
                ->where('table_student.student_id', $student_id->student_id)
                ->get();
        }
        
        return view('consult_note.index', $data);
    }
    
    public function view($id) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.view')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('consult_note.index')]);
        }       

        $data['student_cn'] = ConsultNote::findOrFail($id);

        $data['available'] = DB::table('table_avilabilities')
                ->select('table_avilabilities.available_date', 'table_avilabilities.start_time', 'table_avilabilities.end_time')
                ->join('table_consult_schedule', 'table_avilabilities.availability_id', 'table_consult_schedule.availability_id')
                ->join('table_consult_note', 'table_consult_schedule.schedule_id', 'table_consult_note.schedule_id')                
                ->where('table_consult_note.note_id', '=', $id)
                ->first();
    
        return view ('consult_note.view', $data);

    }
    public function create() {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        $data['schedule_id'] = DB::table('table_consult_schedule')
            ->select('table_consult_schedule.schedule_id', 'table_avilabilities.available_date', 'table_avilabilities.start_time', 'table_avilabilities.end_time' )
            ->join('table_avilabilities','table_consult_schedule.availability_id','table_avilabilities.availability_id')
            ->whereIn('table_consult_schedule.schedule_status', ['Selesai', 'Aktif'])
            ->get();
        
        return view ('consult_note.create', $data);
    }

    public function getData($schedule_id) {
        $schedule_data = DB::table('table_consult_schedule')
            ->select('*')
            ->join('table_avilabilities', 'table_consult_schedule.availability_id', '=', 'table_avilabilities.availability_id')
            ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
            ->join('table_student', 'table_consult_schedule.student_id', '=', 'table_student.student_id')
            ->where('table_consult_schedule.schedule_id', '=', $schedule_id)
            ->first();
        
        return response()->json([
            'consult_date' => $schedule_data->available_date,
            'start_time' => $schedule_data->start_time,
            'end_time' => $schedule_data->end_time,
            'teacher_name' => $schedule_data->teacher_name,
            'student_id' => $schedule_data->student_id,
            'student_name' => $schedule_data->student_name,
        ]);
    }

    public function store(Request $request) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('schedule_availability.index')]);
        }       

        $lastNote = ConsultNote::select('note_id')
            ->orderByDesc('note_id')
            ->first();

        if ($lastNote) {
            $lastNumber = (int) substr($lastNote->note_id,2);
            $nextnumber = $lastNumber + 1;
        }

        else {
            $nextnumber = 1;
        }
        $note_id = 'N-' . str_pad($nextnumber, 3, '0', STR_PAD_LEFT); 
        
        try {
            DB::beginTransaction();

            $messages = array(
                'schedule_id.required' => __('fitur3.schedule_id_required'),
                'student_name.required' => __('fitur3.studentname_required'),
                'note_topic.required' => __('fitur3.notetopic_required'),
                'note_topic.max' => __('fitur3.notetopic_max'),
                'note_desc.required' => __('fitur3.notedesc_required'),
                'note_summary.required' => __('fitur3.notesummary_required'),
            );

            $rules = array(
                'schedule_id' => ['required', 'not_in:0'],
                'student_name' => ['required', 'not_in:0'],
                'note_topic' => ['required', 'max:256'],
                'note_desc' => ['required', 'min:1'],
                'note_summary' => ['required', 'max:256'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $schedule_id = $request->input('schedule_id');
            $student_name = $request->input('student_id');
            $note_topic = $request->input('note_topic');
            $note_desc = $request->input('note_desc');
            $note_summary = $request->input('note_summary');

            Log::info($student_name);

            $note = ConsultNote::create([
                'note_id' => $note_id,
                'schedule_id' => $schedule_id,
                'student_id' => $student_name,
                'note_topic' => $note_topic,
                'note_description' => $note_desc,
                'note_summary' => $note_summary,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $note->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('consult_note.index')]);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
             return response()->json(array('status' => 0, 'message' => 'Something went wrong.'));           
        }
    }

    public function edit($id) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('consult_note.index')]);
        }       

        $data['notes'] = ConsultNote::findOrFail($id);
        
        $data['schedule_id'] = DB::table('table_consult_schedule')
            ->select('schedule_id')->distinct()
            ->whereIn('schedule_status', ['Selesai', 'Aktif'])
            ->get();

        $data['student'] = DB::table('table_consult_note')
            ->select('table_student.student_name')
            ->join('table_student', 'table_consult_note.student_id', '=', 'table_student.student_id')
            ->where('table_consult_note.note_id', $id)
            ->first();
        
        $data['consult_data'] = DB::table('table_consult_note')
            ->select('table_avilabilities.available_date', 'table_avilabilities.start_time', 'table_avilabilities.end_time')
            ->join('table_consult_schedule', 'table_consult_note.schedule_id', '=', 'table_consult_schedule.schedule_id')
            ->join('table_avilabilities', 'table_consult_schedule.availability_id', '=', 'table_avilabilities.availability_id')
            ->where('table_consult_note.note_id', $id)
            ->first();
            
        return view('consult_note.edit', $data);
    }

    public function update (Request $request, $id) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('consult_note.index')]);
        }
        
        try {
            DB::beginTransaction();
            
            Log::info($request->all());

            $message = array(
                'note_topic.required' => __('fitur3.notetopic_required'),
                'note_topic.max' => __('fitur3.notetopic_max'),
                'note_summary.required' => __('fitur3.notesummary_required'),               
            );

            $rules = array(
                'note_topic' => 'required|max:256',
                'note_summary' => 'required|max:256',
            );

            $validator = Validator::make($request->all(), $rules, $message);

            if ($validator->fails()) {
                Log::info('Validation errors: ', $validator->errors()->all());
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $newtopic = $request->input('note_topic');
            $newdesc = $request->input('note_desc');
            $new_summary = $request->input('note_summary');

            if ($request->input('note_desc') == "<p>&nbsp;</p>") {
                return response()->json(array('status' => 0, 'message' => __('fitur3.notedesc_required')));
            }
            ConsultNote::findorFail($id)->update([
                'note_topic' => $newtopic,
                'note_description' => $newdesc,
                'note_summary' => $new_summary,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('consult_note.index')]);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
        }
    }

    public function destroy($id) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('consult_note.index')]);
        }

        DB::beginTransaction();

        try {
            $delete_note = ConsultNote::findOrFail($id);
            $delete_note->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('consult_note.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong.',
            ]);
        }
    }    
    
    public function datatable(Request $request) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('consult_note.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('consult_note.index')]);
        }

        $studentChoosen = $request->student_name;
        $dateChoosen = $request->available_date;
        $carbonDate = Carbon::createFromFormat('F Y', $dateChoosen);
        $year = $carbonDate->year;
        $month = $carbonDate->month;

        Log::info($year);

        if ($studentChoosen === 'all_student') {
            $query = DB::table('table_consult_note')
                ->select('table_consult_note.note_id', 'table_avilabilities.available_date', 'table_avilabilities.start_time', 'table_avilabilities.end_time', 'table_student.student_name', 'table_teacher.teacher_name', 'table_consult_schedule.schedule_status', 'table_consult_note.note_topic', 'table_consult_note.note_description', 'table_consult_note.note_summary', 'table_consult_note.created_at', 'table_consult_note.updated_at')
                ->join('table_consult_schedule','table_consult_note.schedule_id', 'table_consult_schedule.schedule_id')
                ->join('table_avilabilities', 'table_consult_schedule.availability_id', '=', 'table_avilabilities.availability_id')
                ->join('table_student', 'table_consult_note.student_id', '=', 'table_student.student_id')
                ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
                ->whereIn('table_consult_schedule.schedule_status', ['Selesai', 'Aktif'])
                ->whereYear('table_avilabilities.available_date', $year)
                ->whereMonth('table_avilabilities.available_date', $month);
        }

        if ($studentChoosen != 'all_student') {
            $query = DB::table('table_consult_note')
                    ->select('table_consult_note.note_id', 'table_avilabilities.available_date', 'table_avilabilities.start_time', 'table_avilabilities.end_time', 'table_student.student_name', 'table_teacher.teacher_name', 'table_consult_schedule.schedule_status', 'table_consult_note.note_topic', 'table_consult_note.note_description', 'table_consult_note.note_summary', 'table_consult_note.created_at', 'table_consult_note.updated_at')
                    ->join('table_consult_schedule','table_consult_note.schedule_id', 'table_consult_schedule.schedule_id')
                    ->join('table_avilabilities', 'table_consult_schedule.availability_id', '=', 'table_avilabilities.availability_id')
                    ->join('table_student', 'table_consult_note.student_id', '=', 'table_student.student_id')
                    ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
                    ->whereIn('table_consult_schedule.schedule_status', ['Selesai', 'Aktif'])
                    ->where('table_student.student_id', $studentChoosen);
        }

        return DataTables::of($query) 
            ->addColumn('action', function ($cn) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('consult_note/' . $cn->note_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$cn->note_id.'" onclick="deleteNote($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })
            
            ->editColumn('available_date', function($cn) {
                 Carbon::setLocale(session('language_switched'));
                return $cn->available_date ? with(new Carbon($cn->available_date))->translatedFormat('d F Y') : '';               
            })

            ->editColumn('created_at', function ($cn) {
                Carbon::setLocale(session('language_switched'));
                return $cn->created_at ? with(new Carbon($cn->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($cn) {
                Carbon::setLocale(session('language_switched'));
                return $cn->updated_at ? with(new Carbon($cn->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('note_description', function($cn) {
                 return strip_tags(Str::limit($cn->note_description, 70, '...'));
            })
            ->make(true);
        }
    }
