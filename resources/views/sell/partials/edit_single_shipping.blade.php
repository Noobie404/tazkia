<style>
	.extended_shipment_section{border: 1px solid #ccc;padding: 5px;margin: 5px auto;padding-top: 30px;
	position: relative;display: flex;}
	.extended_shipment_section .col-md{padding: 0px 2px;}
	.extended_shipment_label{position: absolute;left: 11px;top: 8px;font-weight: 900}
	.extended_shipment_delete_section{display: inline-block;width: 82%;padding: 6px 6px;}
	.not-allowed{pointer-events:none;cursor: not-allowed}
</style>

<div class="modal-dialog modal-md" role="document">
	{!! Form::open(['url' => action('SellController@updateSingleShipping', [$shipment->transaction_id]), 'method' => 'put', 'id' => 'edit_single_shipping_form' ]) !!}
	{!! Form::hidden('transaction_id', $shipment->transaction_id, []) !!}
	<div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h4 class="modal-title">@lang('lang_v1.edit_shipping') - @if($shipment->transaction->type == 'purchase_order') {{$shipment->transaction->ref_no}} @else {{$shipment->transaction->invoice_no}} @endif</h4>
		</div>
		<div class="modal-body">

			<div class="extended_shipment_section">
				<div class="row">
					{!! Form::hidden('shipments[]', $shipment->id, []) !!}
					{!! Form::hidden('shipping_status_extended_prev[]', $shipment->shipping_status) !!}
					{!! Form::hidden('shipping_date_extended_prev[]', @format_date($shipment->shipment_date)) !!}
					{!! Form::hidden('shipping_quantity_extended_prev[]', $shipment->quantity) !!}
					{!! Form::hidden('vehicle_extended_prev[]', $shipment->shipment_vehicle->vehicle_id ?? null) !!}
					{!! Form::hidden('vehicle_status_extended_prev[]', $shipment->shipment_vehicle->status ?? null) !!}
					{!! Form::hidden('vehicle_from_date_extended_prev[]', isset($shipment->shipment_vehicle->from_time) ? @format_datetime($shipment->shipment_vehicle->from_time) : null) !!}
					{!! Form::hidden('vehicle_to_date_extended_prev[]', isset(($shipment->shipment_vehicle->to_time)) ? @format_datetime($shipment->shipment_vehicle->to_time) : null) !!}
					<div class="col-md-12">
						<div class="form-group">
							{!! Form::label('shipping_date_extended', __('lang_v1.shipping_date').':' ) !!}
							{!! Form::text('shipping_date_extended[]', @format_date($shipment->shipment_date) ?? null, ['class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control single_ship-date-picker' : 'form-control single_ship-date-picker','placeholder' => __('messages.please_enter')]) !!}
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							{!! Form::label('shipping_status_extended', __('lang_v1.shipping_status').':' ) !!}
							{!! Form::select('shipping_status_extended[]',$shipping_statuses, !empty($shipment->shipping_status) ? $shipment->shipping_status : null, ['class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control' : 'form-control','placeholder' => __('messages.please_select')]) !!}
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							{!! Form::label('shipping_quantity_extended', __('lang_v1.quantity').':' ) !!}
							{!! Form::number('shipping_quantity_extended[]', $shipment->quantity ?? null, ['style' => '','class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control single_input_quantity' : 'form-control single_input_quantity','placeholder' => __('messages.please_enter')]) !!}
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							{!! Form::label('vehicle_extended', __('lang_v1.vehicle').':' ) !!}
							{!! Form::select('vehicle_extended[]',$vehicles, !empty($shipment->shipment_vehicle->vehicle_id) ? $shipment->shipment_vehicle->vehicle_id : null, ['class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control single_vehicle_dropdown' : 'form-control single_vehicle_dropdown','placeholder' => __('messages.please_select')]) !!}
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" class="btn btn-primary">@lang('messages.update')</button>
		    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.cancel')</button>
		</div>
		{!! Form::close() !!}
	</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
<script>
	$('.single_ship-date-picker').datepicker({
		autoclose: true,
	});
	$('.vehicle_time').datetimepicker({
		format: moment_date_format + ' ' + moment_time_format,
		ignoreReadonly: true,
	});
	$(document).on('change','.single_vehicle_dropdown, .single_ship-date-picker, .single_input_quantity',function () {
		var the = $(this);
		var qty = the.closest('.extended_shipment_section').find('.single_input_quantity').val();
		var date = the.closest('.extended_shipment_section').find('.single_ship-date-picker').val();
		var vehicle_id = the.closest('.extended_shipment_section').find('.single_vehicle_dropdown').find(':selected').val();
		date = moment(date).format('YYYY-MM-DD');;
		$.ajax({
			type:'get',
			url:'{{ url("get-partial-shipment-schedule") }}'+'/'+qty+'/'+date+'/'+vehicle_id,
			async :false,
			beforeSend: function () {
				$("body").css("cursor", "wait");
			},
			success: function (result) {
				if(result.success){
					$("#shipment_table").append(result.html);
					if (result.is_new_qty == 1) {
						$('#shipment_number').val(result.new_qty);
						val = result.new_qty;
					}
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
	})
	$(document).on('submit', 'form#edit_single_shipping_form', function(e){
		e.preventDefault();
		var form = $(this);
		var data = form.serialize();
		$.ajax({
			method: $(this).attr('method'),
			url: $(this).attr('action'),
			dataType: 'json',
			data: data,
			beforeSend: function(xhr) {
				__disable_submit_button(form.find('button[type="submit"]'));
			},
			success: function(result) {
				if (result.success == true) {
					toastr.success(result.msg);
				} else {
					toastr.error(result.msg);
				}

				$('.view_modal').modal('hide');
			},
		});
	});
</script>