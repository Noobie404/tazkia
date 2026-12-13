<script type="text/javascript">
function get_shipment_table() {
    if($('#shipment_list_filter_date_range').val()) {
        var start = $('#shipment_list_filter_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
        var end = $('#shipment_list_filter_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
        var start_date = start;
        var end_date = end;
    }
    var shipping_status = $('#shipping_filter_status').find(':selected').val();
    var customer_id = $('#sell_list_filter_customer_id').find(':selected').val();
    $.ajax({
        type:'get',
        url:'{{ url("/all-shipment-vehicle") }}',
        data : {
            start_date: start_date,
            end_date: end_date,
            shipping_status: shipping_status,
            customer_id: customer_id,
        },
        beforeSend: function () {
            $("body").css("cursor", "wait");
        },
        success: function (result) {
            if(result.success){
                $("#all_shipment_vehicles").html(result.html);
            } else {
                if (result.msg) {
                    toastr.error(result.msg);
                }
            }
        },
        complete: function (data) {
            $("body").css("cursor", "default");
        }
    });
}
// $(document).ready( function(){
    $('#shipping_filter_status').select2();
    $('#shipment_list_filter_date_range').daterangepicker({
        ranges: ranges,
        startDate: moment().startOf('month'),
        endDate: moment().endOf('month'),
        autoUpdateInput: true,
        locale: {
            format: moment_date_format,
            cancelLabel: LANG.clear,
            applyLabel: LANG.apply,
            customRangeLabel: LANG.custom_range,
        },
        function(start, end,label) {
            $('#shipment_list_filter_date_range').val(
                start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format)
            );
            expense_table.ajax.reload();
        }
    });
    $('#shipment_list_filter_date_range').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(
            picker.startDate.format(moment_date_format) +
                ' ~ ' +
                picker.endDate.format(moment_date_format)
        );
    });

    $('#shipment_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });
    //Date range as a button
    // $('#shipment_list_filter_date_range').daterangepicker(
    //     dateRangeSettings,
    //     function (start, end) {
    //         $('#shipment_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
    //         sell_table.ajax.reload();
    //     }
    // );
    $('#shipment_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
        $('#shipment_list_filter_date_range').val('');
        get_shipment_table();
    });
    get_shipment_table();

    
    $(document).on('change', '#shipment_list_filter_date_range, #sell_list_filter_location_id, #sell_list_filter_customer_id, #sell_list_filter_payment_status, #created_by, #shipping_filter_status, #service_staffs',  function() {
        get_shipment_table();
    });
// });
$(document).on('click', '.show-invoice', function(e) {
    $.ajax({
        url: $(this).data('href'),
        dataType: 'html',
        success: function(result) {
            $('.view_modal')
                .html(result)
                .modal('show');
        },
    });
});
</script>
