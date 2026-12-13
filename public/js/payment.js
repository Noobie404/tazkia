$(document).ready(function() {
    // if ($('#spr_date_filter').length == 1) {
        $('#spr_date_filter').daterangepicker(dateRangeSettings, function(start, end) {
            $('#spr_date_filter span').val(
                start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format)
            );
            sell_payment_list.ajax.reload();
            sell_payment_list_detailed.ajax.reload();
        });
        $('#spr_date_filter').on('cancel.daterangepicker', function(ev, picker) {
            $('#spr_date_filter').val('');
            sell_payment_list.ajax.reload();
            sell_payment_list_detailed.ajax.reload();
        });
    // }
    $(document).on('change', '#customer_id, #employee_id, #payment_types, #variation_id, #region_id, #payment_brand_id', function(){
        sell_payment_list.ajax.reload();
        sell_payment_list_detailed.ajax.reload();
    });
    $(document).on('click', '.add_payment_modal', function(e) {
        e.preventDefault();
        var container = $('.payment_modal');
        console.log(1);
        
        $.ajax({
            url: $(this).attr('href'),
            dataType: 'json',
            success: function (result) {
                console.log(result);
                
                if (result.status == 'due') {
                    container.html(result.view).modal('show');
                    __currency_convert_recursively(container);
                    $('[id*=paid_on]').datepicker();
                    $('[id*=cheque_date]').datepicker();
                    container.find('form#transaction_payment_add_form').validate();
                    set_default_payment_account();

                    $('.payment_modal')
                        .find('input[type="checkbox"].input-icheck')
                        .each(function() {
                            $(this).iCheck({
                                checkboxClass: 'icheckbox_square-blue',
                                radioClass: 'iradio_square-blue',
                            });
                        });
                    setTimeout(() => {
                        $('#amount').trigger('input');
                    }, 500);
                } else {
                    toastr.error(result.msg);
                }
            },
        });
    });
    $(document).on('click', '.edit_payment', function(e) {
        e.preventDefault();
        var container = $('.edit_payment_modal');

        $.ajax({
            url: $(this).data('href'),
            dataType: 'html',
            success: function(result) {
                container.html(result).modal('show');
                __currency_convert_recursively(container);
                $('[id*=paid_on]').datepicker();
                $('[id*=cheque_date]').datepicker();
                $('[id*=deposit_bank]').select2({'width':'100%'});
                $('[id*=method]').select2({'width':'100%'});
                container.find('form#transaction_payment_add_form').validate();
            },
        });
    });

    $(document).on('click', '.view_payment_modal', function(e) {
        e.preventDefault();
        var container = $('.payment_modal');

        $.ajax({
            url: $(this).attr('href'),
            dataType: 'html',
            success: function(result) {
                $(container)
                    .html(result)
                    .modal('show');
                __currency_convert_recursively(container);
            },
        });
    });
    $(document).on('click', '.delete_payment', function(e) {
        swal({
            title: LANG.sure,
            text: LANG.confirm_delete_payment,
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then(willDelete => {
            if (willDelete) {
                $.ajax({
                    url: $(this).data('href'),
                    method: 'delete',
                    dataType: 'json',
                    success: function(result) {
                        if (result.success === true) {
                            $('div.payment_modal').modal('hide');
                            $('div.edit_payment_modal').modal('hide');
                            toastr.success(result.msg);
                            if (typeof purchase_table != 'undefined') {
                                purchase_table.ajax.reload();
                            }
                            if (typeof sell_table != 'undefined') {
                                sell_table.ajax.reload();
                            }
                            if (typeof sell_payment_list != 'undefined') {
                                sell_payment_list.ajax.reload();
                            }
                            if (typeof expense_table != 'undefined') {
                                expense_table.ajax.reload();
                            }
                            if (typeof ob_payment_table != 'undefined') {
                                ob_payment_table.ajax.reload();
                            }
                            if (typeof employee_payment_report != 'undefined') {
                                employee_payment_report.ajax.reload();
                            }
                            // project Module
                            if (typeof project_invoice_datatable != 'undefined') {
                                project_invoice_datatable.ajax.reload();
                            }
                            
                            if ($('#contact_payments_table').length) {
                                get_contact_payments();
                            }
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                });
            }
        });
    });

    //view single payment
    $(document).on('click', '.view_payment', function() {
        var url = $(this).data('href');
        var container = $('.view_modal');
        $.ajax({
            method: 'GET',
            url: url,
            dataType: 'html',
            success: function(result) {
                $(container)
                    .html(result)
                    .modal('show');
                __currency_convert_recursively(container);
            },
        });
    });

    //Sell Payment list
    var sell_payment_list = $('table#sell_payment_list_table').DataTable({
        processing: true,
        serverSide: true,
        // aaSorting: [[7, 'desc']],
        ajax: {
            url: '/payment-list',
            data: function(d) {
                d.brand_id = $('select#payment_brand_id').val();
                d.supplier_id = $('select#customer_id').val();
                d.employee_id = $('select#employee_id').val();
                d.location_id = $('select#location_id').val();
                d.payment_types = $('select#payment_types').val();
                d.variation_id = $('#variation_id').val();
                d.region_id = $('#region_id').val();
                d.customer_group_id = $('select#customer_group_filter').val();
                var start = '';
                var end = '';
                // if ($('input#spr_date_filter').val()) {
                    start = $('input#spr_date_filter')
                        .data('daterangepicker')
                        .startDate.format('YYYY-MM-DD');
                    end = $('input#spr_date_filter')
                        .data('daterangepicker')
                        .endDate.format('YYYY-MM-DD');
                // }
                d.start_date = start;
                d.end_date = end;
            },
        },
        columns: [
            { data: 'id',searchable: false,sortable:false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'action', orderable: false, searchable: false },
            { data: 'contact_id', name: 'c.contact_id' },
            { data: 'customer', name: 'c.name', orderable: false },
            { data: 'employee_name', name: 'c.employee_name', orderable: false },
            { data: 'invoice_no', name: 't.invoice_no' },
            { data: 'amount', name: 'transaction_payments.amount' },
            { data: 'quantity', name: 'quantity' },
            { data: 'product_name', name: 'products.name' },
            { data: 'brand_name', name: 'brands.name' },
            { data: 'paid_on', name: 'paid_on' },
            { data: 'method', name: 'method' },
            { data: 'cheque_number', name: 'cheque_number' },
            { data: 'cheque_date', name: 'cheque_date' },
            { data: 'issue_bank', name: 'issue_bank' },
            { data: 'deposit_bank', name: 'deposit_bank' },
            { data: 'note', name: 'note' },
        ],
        fnDrawCallback: function(oSettings) {
            var total_amount = sum_table_col($('#sell_payment_list_table'), 'paid-amount');
            var total_qty = sum_table_col($('#sell_payment_list_table'), 'quantity');
            $('#footer_total_amount').text(total_amount);
            $('#footer_total_qty').text(total_qty);
            __currency_convert_recursively($('#sell_payment_list_table'));
        },
    });

    //Sell Payment list Detailed
    var sell_payment_list_detailed = $('table#sell_payment_list_detailed_table').DataTable({
        processing: true,
        serverSide: true,
        // aaSorting: [[7, 'desc']],
        ajax: {
            url: '/reports/sell-payment-report-detailed',
            data: function(d) {
                d.supplier_id = $('select#customer_id').val();
                d.employee_id = $('select#employee_id').val();
                d.location_id = $('select#location_id').val();
                d.payment_types = $('select#payment_types').val();
                d.variation_id = $('#variation_id').val();
                d.region_id = $('#region_id').val();
                d.customer_group_id = $('select#customer_group_filter').val();
                var start = '';
                var end = '';
                // if ($('input#spr_date_filter').val()) {
                    start = $('input#spr_date_filter')
                        .data('daterangepicker')
                        .startDate.format('YYYY-MM-DD');
                    end = $('input#spr_date_filter')
                        .data('daterangepicker')
                        .endDate.format('YYYY-MM-DD');
                // }
                d.start_date = start;
                d.end_date = end;
            },
        },
        columns: [
            { data: 'id',searchable: false,sortable:false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'contact_id', name: 'c.contact_id' },
            { data: 'customer', name: 'c.name', orderable: false },
            { data: 'employee_name', name: 'c.employee_name', orderable: false },
            { data: 'invoice_no', name: 't.invoice_no' },
            { data: 'amount', name: 'transaction_payments.amount' },
            { data: 'quantity', name: 'quantity' },
            { data: 'product_name', name: 'products.name' },
            { data: 'paid_on', name: 'paid_on' },
            { data: 'method', name: 'method' },
            { data: 'cheque_number', name: 'cheque_number' },
            { data: 'cheque_date', name: 'cheque_date' },
            { data: 'issue_bank', name: 'issue_bank' },
            { data: 'deposit_bank', name: 'deposit_bank' },
            { data: 'note', name: 'note' },
        ],
        fnDrawCallback: function(oSettings) {
            var total_amount = sum_table_col($('#sell_payment_list_detailed_table'), 'paid-amount');
            var total_qty = sum_table_col($('#sell_payment_list_detailed_table'), 'quantity');
            $('#footer_total_amount').text(total_amount);
            $('#footer_total_qty').text(total_qty);
            __currency_convert_recursively($('#sell_payment_list_detailed_table'));
        },
    });
});

$(document).on('change', '#transaction_payment_add_form .payment_types_dropdown', function(e) {
    set_default_payment_account();
});

function set_default_payment_account() {
    var default_accounts = {};

    if (!_.isUndefined($('#transaction_payment_add_form #default_payment_accounts').val())) {
        default_accounts = JSON.parse($('#transaction_payment_add_form #default_payment_accounts').val());
    }

    var payment_type = $('#transaction_payment_add_form .payment_types_dropdown').val();
    if (payment_type && payment_type != 'advance') {
        var default_account = !_.isEmpty(default_accounts) && default_accounts[payment_type]['account'] ? 
            default_accounts[payment_type]['account'] : 8;
        $('#transaction_payment_add_form #account_id').val(default_account);
        $('#transaction_payment_add_form #account_id').change();
    }
}

$(document).on('change', '.payment_types_dropdown', function(e) {
    var payment_type = $('#transaction_payment_add_form .payment_types_dropdown').val();
    account_dropdown = $('#transaction_payment_add_form #account_id');
    if (payment_type == 'advance') {
        if (account_dropdown) {
            account_dropdown.prop('disabled', true);
            account_dropdown.closest('.form-group').addClass('hide');
        }
    } else {
        if (account_dropdown) {
            account_dropdown.prop('disabled', false); 
            account_dropdown.closest('.form-group').removeClass('hide');
        }    
    }
});
$(document).on('input', '.input_quantity', function(e) {
    var max = Number($(this).attr('max'));
    var val = Number($(this).val());
    if (val > max) {
        $(this).val(max);
    }
});
