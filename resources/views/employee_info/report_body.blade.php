@component('components.widget', ['class' => 'box-primary', 'title' => 'Target Report'])
    @slot('tool')
        <div class="box-tools">
            @if ($report)
                <button type="button" class="btn btn-block btn-primary btn-modal addTarget_btn" data-href="{{action('EmployeeController@editTarget', [$report->id])}}" data-container=".addEditTargetModal">
                <i class="fa fa-edit"></i> Edit Target</button>
            @else
                <button type="button" class="btn btn-block btn-primary btn-modal addTarget_btn" data-href="{{action('EmployeeController@addTarget')}}" data-container=".addEditTargetModal">
                <i class="fa fa-plus"></i> Add Target</button>
            @endif
        </div>
    @endslot
<div class="row">
    <div class="col-sm-12"> 
        <?php $target = $report->target ?? 0; $color = $target > $total_amount ? 'red' : 'green'; ?>
        <h4>Target: <strong>{{ number_format($target, 2) }}</strong>&nbsp;&nbsp;&nbsp; Total Collection: <strong>{{ number_format($total_amount, 2) }}</strong>&nbsp;&nbsp;&nbsp; Status: <span style="color: {{ $color }}">{{ number_format(abs($target - $total_amount), 2) }}</span></h4>
        @if ($sell_exists)
        {{-- @component('components.widget', ['class' => 'box-primary', 'title' => '']) --}}
        <canvas id="myChart" style="width:100%;"></canvas>
        {{-- @endcomponent --}}
        @endif
    </div>
</div>
{{-- {!! $sells_chart->script() !!} --}}
@endcomponent
<script>    
    new Chart("myChart", {
      type: "line",
      data: {
        labels: {!! json_encode($labels) !!},
        datasets: [
            {
                fill: false,
                lineTension: 0,
                backgroundColor: "rgba(0,0,255,1.0)",
                borderColor: "rgba(0,0,255,0.1)",
                data: {!! json_encode($all_sell_values) !!},
            },
            // {
            //     fill: false,
            //     lineTension: 0,
            //     backgroundColor: "red",
            //     borderColor: "red",
            //     data: {!! json_encode($target_values) !!},
            // },
    ]
      },
      options: {
        legend: {display: false},
        scales: {
          yAxes: [{ticks: {min: {!! json_encode($min) !!}, max:{!! json_encode($max) !!}}}],
        }
      }
    });
    </script>
{{-- @php() --}}
{{-- @endphp --}}
