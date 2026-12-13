<style>
	.extended_shipment_section{border: 1px solid #ccc;padding: 5px;margin: 5px auto;padding-top: 30px;
	position: relative;display: flex;}
	.extended_shipment_section .col-md{padding: 0px 2px;}
	.extended_shipment_label{position: absolute;left: 11px;top: 8px;font-weight: 900}
	.extended_shipment_delete_section{display: inline-block;width: 82%;padding: 6px 6px;}
	.not-allowed{pointer-events:none;cursor: not-allowed}
</style>

<div class="modal-dialog modal-xl" role="document">
	{!! Form::open(['url' => action('SellController@updateShipping', [$transaction->id]), 'method' => 'put', 'id' => 'edit_shipping_form' ]) !!}
	{!! Form::hidden('transaction_id', $transaction->id, []) !!}
	<div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h4 class="modal-title">@lang('lang_v1.edit_shipping') - @if($transaction->type == 'purchase_order') {{$transaction->ref_no}} @else {{$transaction->invoice_no}} @endif</h4>
		</div>
		<div class="modal-body">
			<div class="row">
			    <div class="col-md-6">
			        <div class="form-group">
			            {!! Form::label('shipping_address', __('lang_v1.shipping_address') . ':*' ) !!}
			            {!! Form::textarea('shipping_address',!empty($transaction->shipping_address) ? $transaction->shipping_address : '', ['class' => 'form-control','placeholder' => __('lang_v1.shipping_address'),'required' ,'rows' => '4']); !!}
			        </div>
			    </div>
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('shipping_details', __('sale.shipping_details') . ':' ) !!}
						{!! Form::textarea('shipping_details', !empty($transaction->shipping_details) ? $transaction->shipping_details : '', ['class' => 'form-control','placeholder' => __('sale.shipping_details'),'rows' => '4']); !!}
					</div>
				</div>
			    <div class="col-md-6">
			        <div class="form-group">
			            {!! Form::label('shipping_status', __('lang_v1.shipping_status') . ':' ) !!}
			            {!! Form::select('shipping_status',$shipping_statuses, !empty($transaction->shipping_status) ? $transaction->shipping_status : null, ['class' => 'form-control','placeholder' => __('messages.please_select')]); !!}
			        </div>
			    </div>
			</div>
			@if ($shipments->count() > 1)
			@foreach ($shipments as $shipment)
			<div class="row extended_shipment_section">
				{!! Form::hidden('shipments[]', $shipment->id, []) !!}
				{!! Form::hidden('shipping_status_extended_prev[]', $shipment->shipping_status) !!}
				{!! Form::hidden('shipping_date_extended_prev[]', @format_date($shipment->shipment_date)) !!}
				{!! Form::hidden('shipping_quantity_extended_prev[]', $shipment->quantity) !!}
				{!! Form::hidden('vehicle_extended_prev[]', $shipment->shipment_vehicle->vehicle_id ?? null) !!}
				{!! Form::hidden('vehicle_status_extended_prev[]', $shipment->shipment_vehicle->status ?? null) !!}
				{!! Form::hidden('vehicle_from_date_extended_prev[]', isset($shipment->shipment_vehicle->from_time) ? @format_datetime($shipment->shipment_vehicle->from_time) : null) !!}
				{!! Form::hidden('vehicle_to_date_extended_prev[]', isset(($shipment->shipment_vehicle->to_time)) ? @format_datetime($shipment->shipment_vehicle->to_time) : null) !!}
				{!! Form::label('shipping_status_extended', __('lang_v1.shipment').'-'.$loop->iteration.' :' ,['class' => 'extended_shipment_label']) !!}
					<div class="col-md col1">
						<div class="form-group">
							{!! Form::label('shipping_date_extended', __('lang_v1.shipping_date').':' ) !!}
							{!! Form::text('shipping_date_extended[]', @format_date($shipment->shipment_date) ?? null, ['class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control dob-date-picker' : 'form-control dob-date-picker','placeholder' => __('messages.please_enter')]) !!}
						</div>
					</div>
					<div class="col-md col1">
						<div class="form-group">
							{!! Form::label('shipping_status_extended', __('lang_v1.shipping_status').':' ) !!}
							{!! Form::select('shipping_status_extended[]',$shipping_statuses, !empty($shipment->shipping_status) ? $shipment->shipping_status : null, ['class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control' : 'form-control','placeholder' => __('messages.please_select')]) !!}
						</div>
					</div>
					<div class="col-md col1">
						<div class="form-group">
							{!! Form::label('shipping_quantity_extended', __('lang_v1.quantity').':' ) !!}
							{!! Form::number('shipping_quantity_extended[]', $shipment->quantity ?? null, ['style' => '','class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control input_quantity' : 'form-control input_quantity','placeholder' => __('messages.please_enter')]) !!}
						</div>
					</div>
					<div class="col-md col1" style="padding: 0px">
						<div class="form-group">
							{!! Form::label('vehicle_extended', __('lang_v1.vehicle').':' ) !!}
							{!! Form::select('vehicle_extended[]',$vehicles, !empty($shipment->shipment_vehicle->vehicle_id) ? $shipment->shipment_vehicle->vehicle_id : null, ['class' => $shipment->stock_reduced == 1 ? 'not-allowed form-control vehicle_dropdown extended_shipment_delete_section' : 'form-control vehicle_dropdown extended_shipment_delete_section','placeholder' => __('messages.please_select')]) !!}
							<button data-href="{{ route('delete-shipment',$shipment->id) }}" class="btn btn-xs btn-danger delete_shipment_button"><i class="glyphicon glyphicon-trash"></i></button>
						</div>
					</div>
					{{-- <div class="col-md col1" style="padding: 0px">
						<div class="form-group">
							{!! Form::label('vehicle_to_date_extended', __('lang_v1.vehicle_to_time').':' ) !!}
							{!! Form::text('vehicle_to_date_extended[]', isset($shipment->shipment_vehicle->to_time) ? @format_datetime($shipment->shipment_vehicle->to_time) : null, ['class' => 'form-control vehicle_time extended_shipment_delete_section','placeholder' => __('messages.please_enter')]); !!}
						</div>
					</div> --}}
					{{-- <div class="col-md col1">
						<div class="form-group">
							{!! Form::label('vehicle_status_extended', __('lang_v1.vehicle_status').':' ) !!}
							{!! Form::select('vehicle_status_extended[]',$shipping_statuses, !empty($shipment->shipment_vehicle->status) ? $shipment->shipment_vehicle->status : null, ['class' => 'form-control','placeholder' => __('messages.please_select')]); !!}
						</div>
					</div> --}}
					{{-- <div class="col-md col1">
						<div class="form-group">
							{!! Form::label('vehicle_from_date_extended', __('lang_v1.vehicle_from_time').':' ) !!}
							{!! Form::text('vehicle_from_date_extended[]', isset($shipment->shipment_vehicle->from_time) ? @format_datetime($shipment->shipment_vehicle->from_time) : null, ['class' => 'form-control vehicle_time','placeholder' => __('messages.please_enter')]); !!}
						</div>
					</div>
					 --}}
				</div>
				@endforeach
			@endif
			<div class="row">
			    {{-- <div class="col-md-6">
			        <div class="form-group">
			            {!! Form::label('delivered_to', __('lang_v1.delivered_to') . ':' ) !!}
			            {!! Form::text('delivered_to', !empty($transaction->delivered_to) ? $transaction->delivered_to : null, ['class' => 'form-control','placeholder' => __('lang_v1.delivered_to')]); !!}
			        </div>
			    </div> --}}
			    @php
			        $custom_labels = json_decode(session('business.custom_labels'), true);

			        $shipping_custom_label_1 = !empty($custom_labels['shipping']['custom_field_1']) ? $custom_labels['shipping']['custom_field_1'] : '';

			        $is_shipping_custom_field_1_required = !empty($custom_labels['shipping']['is_custom_field_1_required']) && $custom_labels['shipping']['is_custom_field_1_required'] == 1 ? true : false;

			        $shipping_custom_label_2 = !empty($custom_labels['shipping']['custom_field_2']) ? $custom_labels['shipping']['custom_field_2'] : '';

			        $is_shipping_custom_field_2_required = !empty($custom_labels['shipping']['is_custom_field_2_required']) && $custom_labels['shipping']['is_custom_field_2_required'] == 1 ? true : false;

			        $shipping_custom_label_3 = !empty($custom_labels['shipping']['custom_field_3']) ? $custom_labels['shipping']['custom_field_3'] : '';
			        
			        $is_shipping_custom_field_3_required = !empty($custom_labels['shipping']['is_custom_field_3_required']) && $custom_labels['shipping']['is_custom_field_3_required'] == 1 ? true : false;

			        $shipping_custom_label_4 = !empty($custom_labels['shipping']['custom_field_4']) ? $custom_labels['shipping']['custom_field_4'] : '';
			        
			        $is_shipping_custom_field_4_required = !empty($custom_labels['shipping']['is_custom_field_4_required']) && $custom_labels['shipping']['is_custom_field_4_required'] == 1 ? true : false;

			        $shipping_custom_label_5 = !empty($custom_labels['shipping']['custom_field_5']) ? $custom_labels['shipping']['custom_field_5'] : '';
			        
			        $is_shipping_custom_field_5_required = !empty($custom_labels['shipping']['is_custom_field_5_required']) && $custom_labels['shipping']['is_custom_field_5_required'] == 1 ? true : false;
		        @endphp

		        @if(!empty($shipping_custom_label_1))
		        	@php
		        		$label_1 = $shipping_custom_label_1 . ':';
		        		if($is_shipping_custom_field_1_required) {
		        			$label_1 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-6">
				        <div class="form-group">
				            {!! Form::label('shipping_custom_field_1', $label_1 ) !!}
				            {!! Form::text('shipping_custom_field_1', !empty($transaction->shipping_custom_field_1) ? $transaction->shipping_custom_field_1 : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_1, 'required' => $is_shipping_custom_field_1_required]); !!}
				        </div>
				    </div>
		        @endif
		        @if(!empty($shipping_custom_label_2))
		        	@php
		        		$label_2 = $shipping_custom_label_2 . ':';
		        		if($is_shipping_custom_field_2_required) {
		        			$label_2 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-6">
				        <div class="form-group">
				            {!! Form::label('shipping_custom_field_2', $label_2 ) !!}
				            {!! Form::text('shipping_custom_field_2', !empty($transaction->shipping_custom_field_2) ? $transaction->shipping_custom_field_2 : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_2, 'required' => $is_shipping_custom_field_2_required]); !!}
				        </div>
				    </div>
		        @endif
		        @if(!empty($shipping_custom_label_3))
		        	@php
		        		$label_3 = $shipping_custom_label_3 . ':';
		        		if($is_shipping_custom_field_3_required) {
		        			$label_3 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-6">
				        <div class="form-group">
				            {!! Form::label('shipping_custom_field_3', $label_3 ) !!}
				            {!! Form::text('shipping_custom_field_3', !empty($transaction->shipping_custom_field_3) ? $transaction->shipping_custom_field_3 : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_3, 'required' => $is_shipping_custom_field_3_required]); !!}
				        </div>
				    </div>
		        @endif
		        @if(!empty($shipping_custom_label_4))
		        	@php
		        		$label_4 = $shipping_custom_label_4 . ':';
		        		if($is_shipping_custom_field_4_required) {
		        			$label_4 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-6">
				        <div class="form-group">
				            {!! Form::label('shipping_custom_field_4', $label_4 ) !!}
				            {!! Form::text('shipping_custom_field_4', !empty($transaction->shipping_custom_field_4) ? $transaction->shipping_custom_field_4 : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_4, 'required' => $is_shipping_custom_field_4_required]); !!}
				        </div>
				    </div>
		        @endif
		        @if(!empty($shipping_custom_label_5))
		        	@php
		        		$label_5 = $shipping_custom_label_5 . ':';
		        		if($is_shipping_custom_field_5_required) {
		        			$label_5 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-6">
				        <div class="form-group">
				            {!! Form::label('shipping_custom_field_5', $label_5 ) !!}
				            {!! Form::text('shipping_custom_field_5', !empty($transaction->shipping_custom_field_5) ? $transaction->shipping_custom_field_5 : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_5, 'required' => $is_shipping_custom_field_5_required]); !!}
				        </div>
				    </div>
		        @endif
		        <div class="clearfix"></div>
		        <div class="col-md-12">
			        <div class="form-group">
			            {!! Form::label('shipping_note', __('lang_v1.shipping_note') . ':' ) !!}
			            {!! Form::textarea('shipping_note', null, ['class' => 'form-control','placeholder' => __('lang_v1.shipping_note') ,'rows' => '4']); !!}
			        </div>
			    </div>
		        <div class="col-md-12">
		        	<div class="form-group">
                        <label for="fileupload">
                            @lang('lang_v1.shipping_documents'):
                        </label>
                        <div class="dropzone" id="shipping_documents_dropzone"></div>
                        {{-- params for media upload --}}
					    <input type="hidden" id="media_upload_url" value="{{route('attach.medias.to.model')}}">
					    <input type="hidden" id="model_id" value="{{$transaction->id}}">
					    <input type="hidden" id="model_type" value="App\Transaction">
					    <input type="hidden" id="model_media_type" value="shipping_document">
                    </div>
		        </div>
		        <div class="col-md-12">
		        	@php
                    	$medias = $transaction->media->where('model_media_type', 'shipping_document')->all();
                    @endphp
                    @include('sell.partials.media_table', ['medias' => $medias, 'delete' => true])
		        </div>
			</div>
			@if(!empty($activities))
			  <div class="row">
			    <div class="col-md-12">
			          <strong>{{ __('lang_v1.activities') }}:</strong><br>
			          @includeIf('activity_log.activities', ['activity_type' => 'sell'])
			      </div>
			  </div>
			  @endif
		</div>
		<div class="modal-footer">
			<button type="submit" class="btn btn-primary">@lang('messages.update')</button>
		    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.cancel')</button>
		</div>
		{!! Form::close() !!}
	</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
<script>
	$('.dob-date-picker').datepicker({
		autoclose: true,
	});
	$('.vehicle_time').datetimepicker({
		format: moment_date_format + ' ' + moment_time_format,
		ignoreReadonly: true,
	});
	$(document).on('change','.vehicle_dropdown, .dob-date-picker, .input_quantity',function () {
		var the = $(this);
		var qty = the.closest('.extended_shipment_section').find('.input_quantity').val();
		var date = the.closest('.extended_shipment_section').find('.dob-date-picker').val();
		var vehicle_id = the.closest('.extended_shipment_section').find('.vehicle_dropdown').find(':selected').val();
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
</script>