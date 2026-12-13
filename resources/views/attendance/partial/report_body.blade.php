<div class="col-md-12 table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>{{ __('Employee Name') }}</th>
                @for($i=1; $i<=$number_of_days; $i++) <th class="text-center">{{ $i }}</th>
                    @endfor
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>
                    <a href="#!">{{ $employee['first_name'] }} {{ $employee['last_name'] }}</a>
                </td>
                @for($i = 1; $i <= $number_of_days; $i++) 
                    <?php $is_fill = 0; ?>
                    <td class="text-center">
                        @if($i>=1 AND $i<=9) @php($day=$date."-0".$i) @else @php($day=$date."-".$i) @endif
                        @php($day_name=date("D", strtotime($day))) 
                        @foreach($monthly_holidays as $monthly_holiday)
                            @if($day==$monthly_holiday['date']) 
                                <span class="btn btn-xs btn-danger btn-flat" data-toggle="tooltip" data-original-title="{{ $monthly_holiday['holiday_name'] }}">{{ __('H') }}</span>
                                <?php $is_fill = 1; ?>
                            @endif
                        @endforeach

                        @foreach($weekly_holidays as $weekly_holiday)
                            @if($day_name == $weekly_holiday['day'])
                            <?php $is_fill = 1; ?>
                            <span class="btn btn-xs btn-danger btn-flat" data-toggle="tooltip"
                                data-original-title="Weekly Holiday">{{ __('H') }}</span>
                            @endif
                        @endforeach

                        @foreach($attendances as $attendance)
                            @if($attendance['user_id'] == $employee['id'])
                                @if($attendance['attendance_date'] == $day)
                                <?php $is_fill = 1; ?>
                                    @if($attendance['status'] == 'Present')
                                        <span class="btn btn-xs btn-success btn-flat" data-toggle="tooltip" data-html="true" data-original-title="Check in {{ $attendance['check_in'] ?? '----' }} {{ '<br>' }} Check out {{ $attendance['check_out'] ?? '----' }}"> {{ __('P') }} </span>
                                    @endif
                                    @if($attendance['attendance_status'] == 1)

                                        @if($attendance['leave_category_id'])
                                            <span class="btn btn-xs btn-primary btn-flat" data-toggle="tooltip" data-original-title="{{ $attendance['leave_category'] }}">{{ __('L') }}</span>
                                        @elseif($attendance['status'] == 'Late')
                                            <span class="btn btn-xs btn-info btn-flat" data-toggle="tooltip" data-html="true" data-original-title="Check in {{ $attendance['check_in'] ?? '----' }}{{ '<br>' }}Check out {{ $attendance['check_out'] ?? '----' }}">{{ __('L') }}</span>
                                        @elseif($attendance['status'] == 'Absent')
                                            <span class="btn btn-xs btn-warning btn-flat" data-toggle="tooltip" data-original-title="Absence">{{ __('A') }}</span>
                                        @endif

                                    @endif
                                @endif
                            @endif
                        @endforeach
                        @if ($is_fill == 0)
                        <span class="btn btn-xs btn-warning btn-flat" data-toggle="tooltip" data-original-title="Absence">{{ __('A') }}</span>
                        @endif
                    </td>
                @endfor
            </tr>
            @endforeach
        </tbody>
        <tfoot>
        </tfoot>
    </table>
</div>