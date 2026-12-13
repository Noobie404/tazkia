<div class="st-left-body">
    <h4>
        <?php
    $users = \App\Employee::all()->where('id', $empid);
    foreach($users as $user){
        $empname    = $user->first_name.' '.$user->last_name;
        $idno       = $user->id_number;
        $joindate   = $user->joining_date;
        $contact    = $user->contact_no_one;
        $datebirth  = $user->dob;
        $prsaddress = $user->present_address;
        $prmaddress = $user->permanent_address;
    }
    
    ?>
        {{-- {{ __('EMP ID NO:') }} {{$empid}}<br> --}}
        {{ __('Name:') }} {{ $empname }}<br>
        {{ __('Date of Birth:') }} {{ $datebirth }}<br>
        {{ __('Joining Date:') }} {{ $joindate }}<br>
        {{-- {{ __('Contact:') }} {{ $contact }}<br> --}}
    </h4>
</div>
<div class="st-center-body text-center">
    {{-- <div class="img-body"><img src="{{ asset('public/profile_picture/'.auth()->user()->avatar) }}"
            class="img"></div> --}}
    <h2>{{ __('Attendence Statement') }}</h2>
    {{-- <center><b>{{ date("F Y", strtotime($startdate)) }} to {{ date("F Y", strtotime($enddate)) }}<br> --}}
    <center><b>{{ date("F Y", strtotime($date)) }}<br>

        </b></center>
</div>
<div class="st-right-body">
    {{-- <h4>
        {{ __('Present Address: ') }}{{$prsaddress}}<br>
        {{ __('Permanent Address:') }} {{$prmaddress}}

    </h4> --}}
</div>
<div id="printable_area">

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>{{ __('SL') }}</th>
                {{-- <th>{{ __('User ID') }}</th> --}}
                {{-- <th>{{ __('Attendend By') }}</th> --}}
                <th>{{ __('Attendance Date') }}</th>
                <th>{{ __('Attendance Status') }}</th>
                {{-- <th>{{ __('Leave Category') }}</th> --}}
                <th>{{ __('In Time') }}</th>
                <th>{{ __('Out Time') }}</th>
                <th>{{ __('Working Time') }}</th>
            </tr>
        </thead>
        <tbody>
            <?php $sl=1;?>
            {{-- @foreach($attendances as $attd)
            <tr>
                <td>{{$sl++}}</td>
                <td>ATTD{{$attd->id}}</td>
                <td>{{ $attd->attendance_date }}</td>
                <td>
                    @if($attd->attendance_status == 1)
                    <b class="btn btn-success">{{ __('Present') }}</b>
                    @else
                    <b class="btn btn-danger">{{ __('Absence') }}</b>
                    @endif
                </td>
                <td>
                    @if($attd->leave_category_id == 0)
                    <b class="btn btn-primary">{{ __('No Leave') }}</b>
                    @else
                    <b class="btn btn-success">{{ __('Leave') }}</b>
                    @endif
                </td>
                <td>{{ $attd->check_in }}</td>
                <td>{{ $attd->check_out }}</td>
                <td>{{ $attd->working_time }}</td>

            </tr>
            @endforeach --}}


            @for($i = 1; $i <= $number_of_days; $i++) 
                <?php $is_fill = 0; $status = ''; $in_time = null; $out_time = null; $work_time = null; ?>
                <tr>
                    <td>{{$sl++}}</td>

                    {{-- <td class="text-center"> --}}
                        @if($i>=1 AND $i<=9) @php($day=$date."-0".$i) @else @php($day=$date."-".$i) @endif
                        @php($day_name=date("D", strtotime($day))) 
                        @foreach($monthly_holidays as $monthly_holiday)
                            @if($day == $monthly_holiday['date']) 
                                <?php $status = '<span class="btn btn-xs btn-danger btn-flat" data-toggle="tooltip" data-original-title="'.$monthly_holiday['holiday_name'] .'">Holiday</span>'; ?>
                                {{-- <span class="btn btn-xs btn-danger btn-flat" data-toggle="tooltip" data-original-title="{{ $monthly_holiday['holiday_name'] }}">{{ __('H') }}</span> --}}
                                <?php $is_fill = 1; ?>
                            @endif
                        @endforeach

                        @foreach($weekly_holidays as $weekly_holiday)
                            @if($day_name == $weekly_holiday['day'])
                            <?php $is_fill = 1; ?>
                            <?php $status = '<span class="btn btn-xs btn-danger btn-flat" data-toggle="tooltip" data-original-title="Weekly Holiday">Weekly Holiday</span>'; ?>
                            {{-- <span class="btn btn-xs btn-danger btn-flat" data-toggle="tooltip" data-original-title="Weekly Holiday">{{ __('H') }}</span> --}}
                            @endif
                        @endforeach

                        @foreach($attendances as $attendance)
                            @if($attendance['user_id'] == $employee->id)
                                @if($attendance['attendance_date'] == $day)
                                    <?php $is_fill = 1; ?>
                                    @if($attendance['status'] == 'Present')
                                        <?php $status = '<span class="btn btn-xs btn-success btn-flat" data-toggle="tooltip" data-original-title="Present">Present</span>'; ?>
                                        {{-- <span class="btn btn-xs btn-success btn-flat" data-toggle="tooltip" data-html="true" data-original-title="Check in {{ $attendance['check_in'] ?? '----' }} {{ '<br>' }} Check out {{ $attendance['check_out'] ?? '----' }}"> {{ __('P') }} </span> --}}
                                    @endif
                                    @if($attendance['attendance_status'] == 1)

                                        @if($attendance['leave_category_id'])
                                            <?php $status = '<span class="btn btn-xs btn-primary btn-flat" data-toggle="tooltip" data-original-title="'.$attendance['leave_category'].'">Leave</span>'; ?>
                                            {{-- <span class="btn btn-xs btn-primary btn-flat" data-toggle="tooltip" data-original-title="{{ $attendance['leave_category'] }}">{{ __('L') }}</span> --}}
                                        @elseif($attendance['status'] == 'Late')
                                            <?php $status = '<span class="btn btn-xs btn-info btn-flat" data-toggle="tooltip" data-original-title="Late">Late</span>'; ?>
                                            {{-- <span class="btn btn-xs btn-info btn-flat" data-toggle="tooltip" data-html="true" data-original-title="Check in {{ $attendance['check_in'] ?? '----' }}{{ '<br>' }}Check out {{ $attendance['check_out'] ?? '----' }}">{{ __('L') }}</span> --}}
                                            @elseif($attendance['status'] == 'Absent')
                                            <?php $status = '<span class="btn btn-xs btn-warning btn-flat" data-toggle="tooltip" data-original-title="Absence">Absence</span>'; ?>
                                            {{-- <span class="btn btn-xs btn-warning btn-flat" data-toggle="tooltip" data-original-title="Absence">{{ __('A') }}</span> --}}
                                        @endif

                                    @endif
                                    <?php 
                                        $in_time    = $attendance['check_in'] ?? '------';
                                        $out_time   = $attendance['check_out'] ?? '------';
                                        $work_time  = $attendance['working_time'] ?? '------';
                                    ?>
                                @endif
                            @endif
                        @endforeach
                        @if ($is_fill == 0)
                        <?php $status = '<span class="btn btn-xs btn-warning btn-flat" data-toggle="tooltip" data-original-title="Absence">Absence</span>'; ?>
                        {{-- <span class="btn btn-xs btn-warning btn-flat" data-toggle="tooltip" data-original-title="Absence">{{ __('A') }}</span> --}}
                        @endif
                    {{-- </td> --}}
                    <td>{{ $i }}-{{ date("m-Y", strtotime($date)) }}</td>
                    <td>{!! $status !!}</td>
                    <td>{{ $in_time ?? '------' }}</td>
                    <td>{{ $out_time ?? '------' }}</td>
                    <td>{{ $work_time ?? '------' }}</td>
                </tr>
            @endfor


        </tbody>
        <hr>
        <tfoot>
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{ $number_of_days }} days</th>
            </tr>
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{ $present }} {{ __('Present') }}</th>
            </tr>
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{ $late }} {{ __('Late') }}</th>
            </tr>
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{ $leave }} {{ __('Leave') }}</th>
            </tr>
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{ $number_of_days - ($present+$late+$leave) }} {{ __('Absence') }}</th>
            </tr>
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{ $totaltime }} {{ __('Working time') }}</th>
            </tr>

        </tfoot>
    </table>
</div>
<!--printable-->
{{-- <div class="sign-body-l">-----------------------------------<br>{{ __('Employee') }}</div>
<div class="sign-body-r">-----------------------------------<br>{{ __('Authorized') }}</div> --}}