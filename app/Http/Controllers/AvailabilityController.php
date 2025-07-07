<?php

namespace App\Http\Controllers;

use App\Models\Availabilities;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;


class AvailabilityController extends Controller
{
    
    public function index() {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('schedule_availability.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => redirect('home')]);
        }

        return view ('schedule_availability.index');
    }

    public function create() {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('schedule_availability.create')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('schedule_availability.index')]);
        }

        $data['teachers'] = DB::table('table_teacher')
        ->select('teacher_id', 'teacher_name')
        ->get();

        return view ('schedule_availability.create', $data);
    }

    public function store(Request $request) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('schedule_availability.create')) {
            return response()->json(['status' => 0, 'message' => __('masterdata.not_access'), 'intended_url' => route('schedule_availability.index')]);
        }

        $lastAvailability = Availabilities::select('availability_id')
        ->orderByDesc('availability_id')
        ->first();

        if ($lastAvailability) {
            $lastNumber = (int) substr($lastAvailability->availability_id,3);
            $nextnumber = $lastNumber + 1;
        }

        else {
            $nextnumber = 1;
        }
        $availability_id = 'AV-' . $nextnumber;

        try {
            DB::beginTransaction();

            $messages = array(
                'teacher_name.required' => __('fitur2.teacher_id_required'),
                'available_date.required' => __('fitur2.available_date_required'),
                'consult_place.required' => __('fitur2.consult_place_required'),
                'consult_place.max' => __('fitur2.consult_place_max'),
                'start_time.required' => __('fitur2.starttime_required'),
                'end_time.required' => __('fitur2.endtime_required'),
                'availability_status.required' => __('fitur2.availability_status_required'),
            );

            $rules = array(
                'teacher_name' => ['required', 'not_in:0'],
                'available_date' => ['required'],
                'consult_place' => ['required', 'max:50'],
                'start_time' => ['required'],
                'end_time' => ['required'],
                'availability_status' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $teacher_name = $request->input('teacher_name');
            $available_date = $request->input('available_date');
            $consult_place = $request->input('consult_place');
            $start_time = $request->input('start_time');
            $end_time = $request->input('end_time');
            $availability_status = $request->input('availability_status');

            $available = Availabilities::create([
                'availability_id' => $availability_id,
                'teacher_id' => $teacher_name,
                'available_date' => $available_date,
                'consult_place' => $consult_place,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'availability_status' => $availability_status,
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]);

            $available->save();
            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_roles'), 'intended_url' => route('schedule_availability.index')]);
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
        if (!$user || !$user->authorize('schedule_availability.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('category.index')]);

        }

        $data['availability'] = Availabilities::findOrFail($id);

        $data['teachers'] = DB::table('table_teacher')
        ->select('teacher_id', 'teacher_name')
        ->get();

        return view('schedule_availability.edit', $data);
    }

    public function update (Request $request, $id) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('schedule_availability.edit')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('schedule_availability.index')]);

        }

        try {
            DB::beginTransaction();

            Log::info($request->all()); 
            $message = array(
                'teacher_name.required' => __('fitur2.teacher_id_required'),
                'available_date.required' => __('fitur2.available_date_required'),
                'consult_place.required' => __('fitur2.consult_place_required'),
                'consult_place.max' => __('fitur2.consult_place_max'),
                'start_time.required' => __('fitur2.starttime_required'),
                'end_time.required' => __('fitur2.endtime_required'),
                'availability_status.required' => __('fitur2.availability_status_required'),
            );

            $rules = array(
                'teacher_name' => ['required', 'not_in:0'],
                'available_date' => ['required'],
                'consult_place' => ['required', 'max:50'],
                'start_time' => ['required'],
                'end_time' => ['required'],
                'availability_status' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $message);

            if ($validator->fails()) {
                Log::info('Validation errors: ', $validator->errors()->all());
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_teacher_name = $request->input('teacher_name');
            $new_available_date = $request->input('available_date');
            $new_consult_place = $request->input('consult_place');
            $new_start_time = $request->input('start_time');
            $new_end_time = $request->input('end_time');
            $new_availability_status = $request->input('availability_status');

            Availabilities::findOrFail($id)->update([
                'teacher_id' => $new_teacher_name,
                'available_date' => $new_available_date,
                'consult_place' => $new_consult_place,
                'start_time' => $new_start_time,
                'end_time' => $new_end_time,
                'availability_status' => $new_availability_status,
                'updated_at' => Carbon::now(),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_edit_student'), 'intended_url' => route('schedule_availability.index')]);
        }

        catch (Exception $e) {
            DB::rollBack();
            Log::error($e);

        }  
    }

    public function destroy ($id) {
    /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !$user->authorize('schedule_availability.destroy')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('schedule_availability.index')]);
        }

        DB::beginTransaction();

        try {
            $post = Availabilities::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => __('masterdata.success_message_delete_user'), 'intended_url' => route('schedule_availability.index')]);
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
        if (!$user || !$user->authorize('schedule_availability.index')) {
            return response()->json(['status' => 0, 'message' => __('message.not_access'), 'intended_url' => route('schedule_availability.index')]);
        }
        

        $schedule_availabilities = DB::table('table_avilabilities')
        ->join('table_teacher', 'table_avilabilities.teacher_id', '=', 'table_teacher.teacher_id')
        ->select(
            'table_avilabilities.*', // Ambil semua kolom utama
            'table_teacher.teacher_name'
        );

            
        
        return DataTables::of($schedule_availabilities) 
            ->addColumn('action', function ($schedule_availability) {
                $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                                
                $buttons .= '<li>
                                <a href="' . url('schedule_availability/' . $schedule_availability->availability_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . __('masterdata.edit') . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="'.$schedule_availability->availability_id.'" onclick="deleteAvailability($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . __('masterdata.delete') . '
                                </a>
                            </li>
                            ';

                $buttons .= '<ul>
                        </div>
                    </div>';

                return $buttons;
            })

            ->editColumn('created_at', function ($category) {
                Carbon::setLocale(session('language_switched'));
                return $category->created_at ? with(new Carbon($category->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($category) {
                Carbon::setLocale(session('language_switched'));
                return $category->updated_at ? with(new Carbon($category->updated_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('available_date', function ($category) {
                Carbon::setLocale(session('language_switched'));
                return $category->available_date ? with(new Carbon($category->available_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('start_time', function ($category) {
                Carbon::setLocale(session('language_switched'));
                return $category->start_time ? with(new Carbon($category->start_time))->translatedFormat('H:i') : '';
            })
            ->editColumn('end_time', function ($category) {
                Carbon::setLocale(session('language_switched'));
                return $category->end_time ? with(new Carbon($category->end_time))->translatedFormat('H:i') : '';
            })
            ->make(true);
        }
    }


