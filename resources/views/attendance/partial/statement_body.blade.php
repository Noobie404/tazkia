<div class="st-left-body">
    <h4>
        <?php
    $users = \App\Employee::all()->where('id', $empid);
    foreach($users as $user){
        $empname    = $user->first_name.' '.$user->last_name;
        $idno       = $user->id_number;
        $joindate   = $user->joining_date;
        $contact    = $user->contact_no_one;
        $datebirth  = $user->date_of_birth;
        $prsaddress = $user->present_address;
        $prmaddress = $user->permanent_address;
    }
    
    ?>
        {{-- {{ __('EMP ID NO:') }} {{$empid}}<br> --}}
        {{ __('Name:') }} {{ $empname }}<br>
        {{ __('Date of Birth:') }} {{ $datebirth }}<br>
        {{ __('Joining Date:') }} {{ $joindate }}<br>
        {{ __('Contact:') }} {{ $contact }}<br>
    </h4>
</div>
<div class="st-center-body text-center">
    {{-- <div class="img-body"><img src="{{ asset('public/profile_picture/'.auth()->user()->avatar) }}"
            class="img"></div> --}}
    <h2>{{ __('Attendence Statement') }}</h2>
    <center><b>{{ date("F Y", strtotime($startdate)) }} to {{ date("F Y", strtotime($enddate)) }}<br>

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
                <th>{{ __('User ID') }}</th>
                {{-- <th>{{ __('Attendend By') }}</th> --}}
                <th>{{ __('Attendance Date') }}</th>
                <th>{{ __('Attendance Status') }}</th>
                <th>{{ __('Leave Category') }}</th>
                <th>{{ __('In Time') }}</th>
                <th>{{ __('Out Time') }}</th>
                <th>{{ __('Working Time') }}</th>
            </tr>
        </thead>
        <tbody>
            <?php $sl=1;?>
            @foreach($attendances as $attd)
            <tr>
                <td>{{$sl++}}</td>
                <td>ATTD{{$attd->id}}</td>
                {{-- <td>{{ Auth::user()->name }}</td> --}}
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
            @endforeach
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{$attendances->count()}} days</th>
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
                <th>{{ $absence }} {{ __('Absence') }}</th>
            </tr>
            <tr>
                <th>{{ __('Total') }}</th>
                <th>{{ $totaltime }} {{ __('Working time') }}</th>
            </tr>
        </tbody>
    </table>
</div>
<!--printable-->
{{-- <div class="sign-body-l">-----------------------------------<br>{{ __('Employee') }}</div>
<div class="sign-body-r">-----------------------------------<br>{{ __('Authorized') }}</div> --}}