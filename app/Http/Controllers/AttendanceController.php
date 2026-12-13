<?php

namespace App\Http\Controllers;

use DB;
use DataTables;
use App\Holiday;
use App\SetTime;
use App\Employee;
use App\Attendance;
use App\Utils\Util;
use App\WorkingDay;
use App\AccountType;
use App\LeaveCategory;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    protected $commonUtil;

    public function __construct(Util $commonUtil) {
        $this->commonUtil = $commonUtil;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $is_holiday = 0;

        if (!auth()->user()->can('attendance.view') && !auth()->user()->can('attendance.create')) {
            abort(403, 'Unauthorized action.');
        }
        $attendance_day = date("D", strtotime($request['date']));

        $weekly_holidays = WorkingDay::where('working_status', 0)
            ->get(['day'])
            ->toArray();


        $settime = SetTime::first();
        
                
        foreach ($weekly_holidays as $weekly_holiday) {
            if ($attendance_day == $weekly_holiday['day']) {
                $output = ['success' => true,
                    'msg' => __("attendance.attendance_success"),
                ];
                $is_holiday = 1;
                $employees = [];

            }
        }
        $leave_category_array = LeaveCategory::pluck('leave_category','id')->toArray();
        if (request()->ajax()) {
            $monthly_holidays = Holiday::where('date', $this->commonUtil->uf_date($request['date']))->where('deletion_status',0)->first(['date']);

            if (isset($monthly_holidays['date']) && ($monthly_holidays['date'] == $this->commonUtil->uf_date($request['date']))) {
                $is_holiday = 1;
            }
            $date = $this->commonUtil->uf_date($request['date']);
            if ($is_holiday == 0) {
                $employees = Employee::query()
                    // ->leftjoin('attendances', 'attendances.user_id', '=', 'employees.id')
                    ->leftjoin('attendances', function ($join) use ($date) {
                        $join->on('attendances.user_id', '=', 'employees.id')
                            ->where('attendances.attendance_date', '=', $date);
                    })
                    // ->orderBy('employees.name', 'ASC')
                    ->get(['attendances.check_in','attendances.check_out','attendances.leave_category_id','attendances.attendance_status','employees.first_name','employees.last_name', 'employees.id','employees.email','employees.type','attendances.id as attendance_id']);
            }else{
                $employees = [];
            }
    
            $leave_categories = LeaveCategory::forDropdown(true);
            return Datatables::of($employees)
                ->addColumn(
                    'action',
                    '@can("attendance.update")
                        <button type="button" data-toggle="modal" data-employee_id="{{ $id }}" data-type="punch_in" data-attendance_id="{{ $attendance_id ?? null }}" data-target="#modal-sm" class="btn btn-xs btn-primary punch_in_out_btn"><i class="glyphicon glyphicon-edit"></i> @lang("attendance.punch_in")</button>
                        &nbsp;
                    @endcan
                    @can("attendance.update")
                        <button type="button" data-toggle="modal" data-employee_id="{{ $id }}" data-type="punch_out" data-attendance_id="{{ $attendance_id ?? null }}" data-target="#modal-sm" class="btn btn-xs btn-danger punch_in_out_btn"><i class="glyphicon glyphicon-trash"></i> @lang("attendance.punch_out")</button>
                    @endcan
                        '
                )
                ->addColumn('full_name', function ($row) {
                    $full_name = $row->first_name.' '.$row->last_name;
                    return $full_name;
                })
                ->addColumn('leave_category', function ($row) use ($leave_categories) {
                    // $leave = '{!! Form::select("asdasd", $leave_category, 1, []) !!}';
                    return $leave_categories;
                })
                // ->removeColumn('id')
                // ->removeColumn('product_id')
                // ->removeColumn('updated_at')
                // ->removeColumn('created_at')
                ->rawColumns(['action','full_name','leave_category'])->with('is_holiday',$is_holiday)
                ->make(true);
        }else{
            return view('attendance.index', compact('settime','leave_category_array'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('account.access')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = session()->get('user.business_id');

        $account_types = AccountType::where('business_id', $business_id)
                                     ->whereNull('parent_account_type_id')
                                     ->get();

        return view('account_types.create')
                ->with(compact('account_types'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('account.access')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only(['name', 'parent_account_type_id']);
            $input['business_id'] = $request->session()->get('user.business_id');

            AccountType::create($input);
            $output = ['success' => true,
                            'msg' => __("lang_v1.added_success")
                        ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }

        return redirect()->back()->with('status', $output);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\AccountType  $accountType
     * @return \Illuminate\Http\Response
     */
    public function show(AccountType $accountType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\AccountType  $accountType
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('account.access')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = session()->get('user.business_id');

        $account_type = AccountType::where('business_id', $business_id)
                                     ->findOrFail($id);

        $account_types = AccountType::where('business_id', $business_id)
                                     ->whereNull('parent_account_type_id')
                                     ->get();

        return view('account_types.edit')
                ->with(compact('account_types', 'account_type'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\AccountType  $accountType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('account.access')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only(['name', 'parent_account_type_id']);
            $business_id = $request->session()->get('user.business_id');

            $account_type = AccountType::where('business_id', $business_id)
                                     ->findOrFail($id);

            //Account type is changed to subtype update all its sub type's parent type
            if (empty($account_type->parent_account_type_id) && !empty($input['parent_account_type_id'])) {
                AccountType::where('business_id', $business_id)
                        ->where('parent_account_type_id', $account_type->id)
                        ->update(['parent_account_type_id' => $input['parent_account_type_id']]);
            }

            $account_type->update($input);
                                    
            $output = ['success' => true,
                            'msg' => __("lang_v1.updated_success")
                        ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }

        return redirect()->back()->with('status', $output);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\AccountType  $accountType
     * @return \Illuminate\Http\Response
     */
    public function getPunchData(Request $request)
    {
        $data = (object)[];
        if ($request->attendance_id) { // punch in already done
            $attendance = Attendance::find($request->attendance_id);
            $data->check_in  = $attendance->check_in;
            $data->check_out = $attendance->check_out ?? date('H:i:s');
            $data->attendance_id = $attendance->id;

        }else{
            $settime = SetTime::first();
            $data->check_in  = date('H:i:s');
            $data->check_out = date('H:i:s');
        }
        $data->employee_id  = $request->employee_id;
        $data->date         = $request->date;

        $html = view('attendance.partial.punch_in_out')->withData($data)->withType($request->type)->render();
        $output = ['success' => true,
                            'msg' => '',
                            'html' => $html
                        ];
        return $output;
        // return redirect()->back()->with('status', $output);
    }

    public function postTimeSet(Request $request)
    {
        try {
            DB::beginTransaction();

            if ($request->id == 0) { // new entry
                $settime = SetTime::first();

                $attendance = new Attendance();
                $attendance->created_by = auth()->user()->id;
                $attendance->user_id = $request->employee_id;
                $attendance->attendance_status = 1;
                $attendance->default_in_time = $settime->in_time;
                $attendance->attendance_date = $this->commonUtil->uf_date($request->date);
                // $attendance->attendance_status = $request->attendance_status[$i];
                // $attendance->leave_category_id = $request->leave_category_id[$i];
                if ($request->check_in) {
                    $attendance->check_in = $request->check_in;
                    if ($request->check_in > $settime->in_time) {
                        $attendance->status = 'Late';
                    }else{
                        $attendance->status = 'Present';
                    }
                }else{
                    $attendance->check_out = $request->check_out;
                }
                $attendance->save();
                // dd($attendance);
            }else{
                $attendance = Attendance::find($request->id);
                $attendance->attendance_date = $this->commonUtil->uf_date($request->date);
                // $attendance->attendance_status = $request->attendance_status[$i];
                // $attendance->leave_category_id = $request->leave_category_id[$i];

                if ($request->check_in) {
                    $attendance->check_in = $request->check_in;
                }else{
                    $attendance->check_out = $request->check_out;
                }
                $attendance->update();
            }
            $output = ['success' => true,
                                'msg' => __("attendance.attendance_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }

    public function updateLeave(Request $request)
    {
        try {
            DB::beginTransaction();

            Attendance::where('id',$request->id)->update(['leave_category_id' => $request->value]);
            $output = ['success' => true,
                                'msg' => __("attendance.leave_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }

    public function getReport() {
        $employee = Employee::forDropdown(true);
        return view('attendance.report',compact('employee'));
    }

    public function getStatement() {
        $employee = Employee::forDropdown(true);
        return view('attendance.statement',compact('employee'));
    }

    public function createHoliday()
    {
        return view('attendance.partial.holiday_add');
    }

    public function postStatement(Request $request) {

        if (!$request->employee) {
            return ['success' => false,
                'msg' => __('messages.please_select_employee'),
            ];
        }
        $settime = SetTime::first();

        $daterange  = $request->date;
        $empid = $request->employee;
        // $dates = explode(' - ', $request->date);

        // $date1 = $dates[0];
        // $date2 = $dates[1];
        $late = 0;
        $leave = 0;
        $present = 0;
        $absence = 0;
        $sum =  strtotime('00:00:00');
        $totaltime = 0;
        // $startdate = date("Y-m-d", strtotime($date1));
        // $enddate = date("Y-m-d", strtotime($date2));


        // $attendances = DB::table('attendances')
        //             ->select('attendances.*','leave.leave_category')
        //             ->leftjoin('leave_categories as leave', 'attendances.leave_category_id', '=', 'leave.id')
        //             ->whereBetween('attendances.attendance_date', [$startdate, $enddate])
        //             ->where('attendances.user_id', $empid)
        //             ->orderBy('attendances.attendance_date')->get();

    
        $date = $request->date;
        $month = date("m", strtotime($date));
        $year = date("Y", strtotime($date));

        $number_of_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $attendances = Attendance::query()
            ->leftjoin('leave_categories as leave', 'attendances.leave_category_id', '=', 'leave.id')
            ->whereYear('attendances.attendance_date', '=', $year)
            ->whereMonth('attendances.attendance_date', '=', $month)
            ->where('user_id',$request->employee)
            ->get(['attendances.*', 'leave.leave_category']);
        
        $employee = Employee::where('id',$request->employee)->first();

        $weekly_holidays = WorkingDay::where('working_status', 0)
            ->get()
            ->toArray();

        $monthly_holidays = Holiday::whereYear('date', '=', $year)
            ->whereMonth('date', '=', $month)
            ->where('deletion_status',0)
            ->get(['date', 'holiday_name'])
            ->toArray();

        foreach ($attendances as $key => $attendance) {
            if ($attendance->leave_category_id) {
                $leave++;
            }elseif ($attendance->status == 'Late') {
                $late++;
            }elseif($attendance->status == 'Present'){
                $present++;
            }elseif($attendance->status == 'Absent'){
                $absence++;
            }

            $startTime = \Carbon::parse($attendance->check_in);
            $endTime = \Carbon::parse($attendance->check_out ?? $settime->out_time);
            $diff = $endTime->diffInSeconds($startTime);
            $attendance->working_time = $startTime->diff($endTime)->format('%H:%I:%S')." Minutes";

            $totaltime += $diff;
        }
        $dtF = new \DateTime('@0');
        $dtT = new \DateTime("@$totaltime");
        // dd($dtF->diff($dtT)->format('%d days '));
        $totaltime = $dtF->diff($dtT)->format('%d days %H:%I:%S')." Minutes";        
        // $attds = DB::table('attendances')->where('attendance_status', 1)->where('user_id', $empid)->whereBetween('attendance_date', [$startdate, $enddate])->get();

        // $abs = DB::table('attendances')->where('attendance_status', 0)->where('user_id', $empid)->whereBetween('attendance_date', [$startdate, $enddate])->get();

        $html = view('attendance.partial.statement_body2', compact('attendances','employee', 'empid', 'present', 'late','leave','absence','totaltime','date', 'number_of_days', 'weekly_holidays', 'monthly_holidays'))->render();
        return ['success' => true,
            'msg' => '',
            'html' => $html
        ];
    }

    public function postReport(Request $request)
    {
        $date = $request->date;
        // dd($date);
        $month = date("m", strtotime($date));
        $year = date("Y", strtotime($date));
        // $date = explode('-',$date);
        // $month = $date[0];
        // $year = $date[1];
        // dd($month);

        $number_of_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $attendances = Attendance::query()
            ->leftjoin('leave_categories as leave', 'attendances.leave_category_id', '=', 'leave.id')
            ->whereYear('attendances.attendance_date', '=', $year)
            ->whereMonth('attendances.attendance_date', '=', $month);
        if ($request->employee) {
            $attendances = $attendances->where('user_id',$request->employee);
        }
        $attendances = $attendances->get(['attendances.*', 'leave.leave_category'])
        ->toArray();
        
        $employees = Employee::query();
        if ($request->employee) {
            $employees = $employees->where('id',$request->employee);
        }
            $employees = $employees->get(['employees.first_name','employees.last_name', 'employees.id'])
            ->toArray();

        $weekly_holidays = WorkingDay::where('working_status', 0)
            ->get()
            ->toArray();

        $monthly_holidays = Holiday::whereYear('date', '=', $year)
            ->whereMonth('date', '=', $month)
            ->where('deletion_status',0)
            ->get(['date', 'holiday_name'])
            ->toArray();
            // dd($monthly_holidays);
        $html = view('attendance.partial.report_body', compact('date', 'attendances', 'employees', 'number_of_days', 'weekly_holidays', 'monthly_holidays'))->render();
        return ['success' => true,
            'msg' => '',
            'html' => $html
        ];
    }

    public function storeHoliday(Request $request)
    {
        try {
            DB::beginTransaction();
            $this->validate($request, [
                'event_name' => 'required',
                'date' => 'required',
                'status' => 'required',
                'description' => 'required',
            ]);

            $date = strtolower(date("D", strtotime($request->date)));

            $weekly_holidays = WorkingDay::where('working_status', 0)
                ->get(['day']);

            foreach ($weekly_holidays as $weekly_holiday) {
                if ($date == strtolower(date("D", strtotime($weekly_holiday['day'])))) {
                    return ['success' => false,
                        'msg' => __("attendance.holiday_exists")
                    ];
                }
            }

            Holiday::create([
                'holiday_name' => $request['event_name'],
                'date' => $this->commonUtil->uf_date($request['date']),
                'description' => $request['description'],
                'publication_status' => $request['status'],
                'created_by' => auth()->user()->id
            ]);

            $output = ['success' => true,
                                'msg' => __("attendance.holdiay_added_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }

    public function updateHoliday(Request $request,$id)
    {
        try {
            DB::beginTransaction();
            $this->validate($request, [
                'event_name' => 'required',
                'date' => 'required',
                'status' => 'required',
                'description' => 'required',
            ]);

            $date = strtolower(date("D", strtotime($request->date)));

            $weekly_holidays = WorkingDay::where('working_status', 0)
                ->get(['day']);

            foreach ($weekly_holidays as $weekly_holiday) {
                if ($date == strtolower(date("D", strtotime($weekly_holiday['day'])))) {
                    return ['success' => false,
                        'msg' => __("attendance.holiday_exists")
                    ];
                }
            }
            $holiday = Holiday::find($id);
            $holiday->holiday_name  = $request['event_name'];
            $holiday->date          = $request['date'];
            $holiday->description   = $request['description'];
            $holiday->publication_status = $request['status'];
            $holiday->update();
            $output = ['success' => true,
                                'msg' => __("attendance.holdiay_added_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }

    public function deleteHoliday(Request $request,$id)
    {
        try {
            DB::beginTransaction();
            Holiday::where('id', $id)
            ->update(['deletion_status' => 1]);

            $output = ['success' => true,
                                'msg' => __("attendance.holdiay_deleted_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }

    public function getHolidays(Request $request) {

        if (request()->ajax()) {
            $holidays = Holiday::query()
            ->orderBy('holidays.date', 'DESC')
            ->where('holidays.deletion_status', 0)
            ->get([
                'holidays.*'
            ]);
            foreach ($holidays as $key => $value) {
                $value->description = str_limit($value->description, 65);
            }
            return Datatables::of($holidays)
                ->addColumn(
                    'action',
                    '@can("attendance.update")
                        <button type="button" data-href="{{ action(\'AttendanceController@editHoliday\', [$id]) }}" data-container=".holiday_info_modal" class="btn btn-xs btn-primary btn-modal"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                    @endcan
                    @can("attendance.update")
                        <button type="button" data-href="{{ action(\'AttendanceController@deleteHoliday\', [$id]) }}" data-container=".employee_info_modal" class="btn btn-xs btn-danger delete_holiday_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                    @endcan
                        '
                )
                ->rawColumns(['action'])
                ->make(true);
        }else{
            return view('attendance.holidays');
        }
    }

    public function editHoliday($id)
    {
        $holiday = Holiday::findOrFail($id);

        return view('attendance.partial.holiday_edit')->with(compact('holiday'));
    }

    public function getLeaveCategory(Request $request) {

        if (request()->ajax()) {
            $leave_categories = LeaveCategory::query()
            ->where('leave_categories.deletion_status', 0)
            ->get([
                'leave_categories.*'
            ]);
            foreach ($leave_categories as $key => $value) {
                $value->description = str_limit($value->description, 65);
            }
            return Datatables::of($leave_categories)
                ->addColumn(
                    'action',
                    '@can("attendance.update")
                        <button type="button" data-href="{{ action(\'AttendanceController@editLeaveCategory\', [$id]) }}" data-container=".leave_cat_info_modal" class="btn btn-xs btn-primary btn-modal"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                    @endcan
                    @can("attendance.update")
                        <button type="button" data-href="{{ action(\'AttendanceController@deleteLeaveCategory\', [$id]) }}" data-container=".employee_info_modal" class="btn btn-xs btn-danger delete_leave_cat_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                    @endcan
                        '
                )
                ->rawColumns(['action'])
                ->make(true);
        }else{
            return view('attendance.leave_category');
        }
    }

    public function createLeaveCategory()
    {
        return view('attendance.partial.leave_cat_add');
    }

    public function storeLeaveCategory(Request $request)
    {
        try {
            DB::beginTransaction();
            $this->validate($request, [
                'leave_name' => 'required',
                'status' => 'required',
                'description' => 'required',
            ]);

            LeaveCategory::create([
                'leave_category'            => $request['leave_name'],
                'leave_category_description'=> $request['description'],
                'publication_status'        => $request['status'],
                'created_by'                => auth()->user()->id
            ]);

            $output = ['success' => true,
                                'msg' => __("attendance.Leave_category_added_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }

    public function editLeaveCategory($id)
    {
        $leave_cat = LeaveCategory::findOrFail($id);

        return view('attendance.partial.leave_cat_edit')->with(compact('leave_cat'));
    }

    public function updateLeaveCategory(Request $request,$id)
    {
        try {
            DB::beginTransaction();
            $this->validate($request, [
                'leave_name' => 'required',
                'status' => 'required',
                'description' => 'required',
            ]);


            $leave_cat = LeaveCategory::find($id);
            $leave_cat->leave_category            = $request['leave_name'];
            $leave_cat->leave_category_description = $request['description'];
            $leave_cat->publication_status        = $request['status'];
            $leave_cat->update();
            $output = ['success' => true,
                                'msg' => __("attendance.Leave_category_added_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }

    public function deleteLeaveCategory(Request $request,$id)
    {
        try {
            DB::beginTransaction();
            LeaveCategory::where('id', $id)
            ->update(['deletion_status' => 1]);

            $output = ['success' => true,
                                'msg' => __("attendance.Leave_category_deleted_success"),
                            ];
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }
}
