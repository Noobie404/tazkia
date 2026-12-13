@extends('layouts.app')

@php
	$title = __('office.stock_reduction');
@endphp

@section('title', $title)

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{$title}} ({{ request()->get('type') }})</h1>
</section>
<!-- Main content -->
<section class="content no-print">
<input type="hidden" id="amount_rounding_method" value="{{$pos_settings['amount_rounding_method'] ?? ''}}">
@if(!empty($pos_settings['allow_overselling']))
	<input type="hidden" id="is_overselling_allowed">
@endif
@if(session('business.enable_rp') == 1)
    <input type="hidden" id="reward_point_enabled">
@endif

@php
	$custom_labels = json_decode(session('business.custom_labels'), true);
	$common_settings = session()->get('business.common_settings');
@endphp
	{!! Form::open(['url' => action('RequisitionController@postStoreStockReduce'), 'method' => 'post', 'id' => 'add_requisition_form']) !!}
	{!! Form::hidden('form_adjust_type', request()->get('type'), []) !!}
	<div class="row">
		<div class="col-md-12 col-sm-12">
			@component('components.widget', ['class' => 'box-solid'])
				{{-- <div class="col-sm-offset-1 col-sm-4">
					<div class="form-group">
					{!! Form::label('name', __('product.invent_type') . ':*') !!}
					{!! Form::select('invent_type', array_slice($inventory_type,0,2), 'office-non-returnable', ['class' => 'form-control select2','id' => 'invent_type', 'required']); !!}
					</div>
				</div> --}}
				@if (request()->get('type') == 'office-returnable')
					<div class="col-sm-offset-1 col-sm-4">
						<div class="form-group">
						{!! Form::label('name', __('office.select_action') . ':*') !!}
						{!! Form::select('action_type', array('lend' => 'Lend','receive' => 'Receive'), null, ['class' => 'form-control select2','id' => 'action_type']) !!}
						</div>
					</div>
				@endif
				<div class="col-sm-10 col-sm-offset-1">
					<div class="form-group">
						<div class="input-group">
							<div class="input-group-btn">
								<button type="button" class="btn btn-default bg-white btn-flat" data-toggle="modal" data-target="#configure_search_modal" title="{{__('lang_v1.configure_product_search')}}"><i class="fas fa-search-plus"></i></button>
							</div>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('lang_v1.search_product_placeholder'),
							'disabled' => is_null($default_location)? true : false,
							'autofocus' => is_null($default_location)? false : true,
							]); !!}
							<span class="input-group-btn">
								<button type="button" class="btn btn-default bg-white btn-flat pos_add_quick_product" data-href="{{action('ProductController@quickAdd')}}" data-container=".quick_add_product_modal"><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
							</span>
						</div>
					</div>
				</div>

				<div class="row col-sm-12">

					<div class="table-responsive" style="height: 390px;">
					<table class="table table-condensed table-bordered table-striped table-responsive" id="requisition_table">
						<thead>
							<tr>
								<th class="text-center">	
									@lang('sale.product')
								</th>
								<th class="text-center">
									@lang('sale.qty')
								</th>
								<th class="@if(!auth()->user()->can('edit_product_price_from_sale_screen')) hide @endif">
									@lang('sale.unit_price')
								</th>
								<th class="text-center">
									@lang('sale.subtotal')
								</th>
								<th class="text-center"><i class="fas fa-times" aria-hidden="true"></i></th>
							</tr>
						</thead>
						<tbody>
							{{-- @foreach($modifer_set->modifier_products as $product)
								<tr>
								<td>{{$product->name}} ({{$product->sku}})</td>
								<input type="hidden" name="products[]" value="{{$product->id}}">
								<td><button type="button" class="btn btn-danger btn-xs remove_modifier_product"><i class="fa fa-times"></i></button></td>
								</tr>
							@endforeach --}}
						</tbody>
					</table>
					</div>
					<div class="table-responsive">
					<table class="table table-condensed table-bordered table-striped">
						<tr>
							<td>
								<div class="pull-right">
								&nbsp;&nbsp;&nbsp;&nbsp;
								<b>@lang('sale.total'): </b>
									<span class="price_total">0</span>
								</div>
							</td>
						</tr>
					</table>
					</div>
				</div>
			@endcomponent
		</div>
	</div>
	
	<div class="row">
		<div class="col-sm-12 text-center">
			<button type="submit" id="submit-requisition" class="btn btn-primary btn-big">@lang('messages.save')</button>
		</div>
	</div>
	
	@if(empty($pos_settings['disable_recurring_invoice']))
		@include('sale_pos.partials.recurring_invoice_modal')
	@endif
	
	{!! Form::close() !!}
</section>

{{-- <div class="modal fade contact_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
	@include('contact.create', ['quick_add' => true])
</div> --}}
<!-- /.content -->
<div class="modal fade register_details_modal" tabindex="-1" role="dialog" 
	aria-labelledby="gridSystemModalLabel">
</div>
<div class="modal fade close_register_modal" tabindex="-1" role="dialog" 
	aria-labelledby="gridSystemModalLabel">
</div>

<!-- quick product modal -->
<div class="modal fade quick_add_product_modal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"></div>

@include('sale_pos.partials.configure_search_modal')

@stop

@section('javascript')
	{{-- <script src="{{ asset('js/pos.js?v=' . $asset_v) }}"></script> --}}
	<script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
	<script src="{{ asset('js/opening_stock.js?v=' . $asset_v) }}"></script>

	<!-- Call restaurant module if defined -->
    @if(in_array('tables' ,$enabled_modules) || in_array('modifiers' ,$enabled_modules) || in_array('service_staff' ,$enabled_modules))
    	<script src="{{ asset('js/restaurant.js?v=' . $asset_v) }}"></script>
    @endif
    <script type="text/javascript">
    	$(document).ready( function() {
    		var index = 0;
			// var invent_type = $('#invent_type').find('option:selected').val();
			var invent_type = '{{ request()->get("type") }}';
			 $( "#search_product" ).autocomplete({
				source: function(request, response) {
					$.getJSON("/products/list-no-variation", { term: request.term, invent_type:invent_type, type:'requisition-reduce',action_type:$('#action_type').find('option:selected').val() }, response);
				},
				minLength: 2,
				appendTo: "#add_requisition_form",
				response: function(event,ui) {
					if (ui.content.length == 1)
					{
						ui.item = ui.content[0];
						$(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
						$(this).autocomplete('close');
						$('input#search_product').val('');
						$('input#search_product').select();
						
					} else if (ui.content.length == 0) {
						swal(LANG.no_products_found)
						.then((value) => {
							$('input#search_product').val('');
							$('input#search_product').select();
						});
					}
				},
				select: function( event, ui ) {
					if ($("input[id="+ui.item.product_id+"]").val()) {
						toastr.warning(LANG.duplicate_product);

					}else if (!ui.item.qty_available) {
						toastr.warning(LANG.no_quantity_available);
					}else{
						var newRowContent = '';
						var max_value = $('#action_type').val() == 'receive' ? ui.item.qty_lend : ui.item.qty_available;
						newRowContent += "<tr class=\"product_row\">"+
							"<td><input type=\"hidden\"  name=\"product[" + index + "][id]\" id=\"" + ui.item.product_id + "\" value=\"" + ui.item.product_id + "\"><input type=\"hidden\" class=\"form-control mousetrap input_quantity valid\" name=\"stocks["+ui.item.location_id+"]["+ui.item.variation_id+"]["+ui.item.index+"][product_id]\" value=\"" + ui.item.product_id + "\">"+ui.item.name+"</td>"+
							"<td><input type=\"number\" class=\"form-control mousetrap input_quantity valid\" name=\"stocks["+ui.item.location_id+"]["+ui.item.variation_id+"]["+ui.item.index+"][quantity]\" id=\"quantity" + ui.item.product_id + "\" value=\"\" min=\"0\"  max=\""+max_value+"\"></td>"+
							"<td><input type=\"number\" class=\"form-control unit_cost input_number mousetrap input_price valid\" name=\"stocks["+ui.item.location_id+"]["+ui.item.variation_id+"]["+ui.item.index+"][purchase_price]\" id=\"purchase_price" + ui.item.product_id + "\" value=\""+ui.item.purchase_price+"\" min=\"0\"></td>"+
							"<td class=\"subtotal_cost\"></td>";
						// if (invent_type == 'office-returnable') {
						// 	newRowContent += "<td><div class=\"row\"><div class=\"col-md-12\"><div class=\"form-group\"><input type=\"text\" class=\"form-control datetime\" name=\"product[" + index + "][from_time]\" value=\"\" ></td>"+"</div></div></div>";
						// 	// "<td><div class=\"row\"><div class=\"col-md-12\"><div class=\"form-group\"><input type=\"text\" class=\"form-control datetime\" name=\"product[" + index + "][to_time]\" value=\"\" ></div></div></div></td>";
						// }
						newRowContent += "<td><span>"+
								"<i class=\"fa fa-times remove_product_row text-danger\" title=\"Remove\" style=\"cursor:pointer;\"></i>"+
							"</span></td>"+"</tr>";
						$(newRowContent).appendTo($("#requisition_table"));
						index++;
						$('.datetime').datetimepicker({
							format: moment_date_format + ' ' + moment_time_format,
							ignoreReadonly: true,
						});
					}
					$('input#search_product').val('');
					$('input#search_product').select();
				}
			})
			.autocomplete( "instance" )._renderItem = function( ul, item ) {
				var string =  "<div>" + item.name;
				string += ' (' + item.sku + ')' + "</div>";
				return $( "<li>" ).append(string).appendTo( ul );
			};

			// $(document).on('change','#invent_type',function() {
			// 	$('#requisition_table tbody').html('');
			// 	var option = $(this).find('option:selected');
			// 	invent_type = option.val();
			// 	var check_th = $('#requisition_table thead').find("th:eq(4)").html();
			// 	// if (check_th != 'From time' && invent_type == 'office-returnable') {
			// 	// 	$('#requisition_table thead th:last-child').before('<th>From time</th>');
			// 	// }else{
			// 	// 	$('#requisition_table thead').find("th:eq(4)").remove();
			// 	// }
			// 	if (invent_type == 'office-returnable') {
			// 		$('#action_type').val('lend');
			// 	}else{
			// 		$('#action_type').val('reduce');
			// 	}
			// });
			$(document).on('change','#action_type',function() {
				// console.log($('#action_type').val());
				// if ($('#action_type').val() == 'reduce') {
				// 	$('#invent_type').val('office-non-returnable').change();
				// }else{
				// 	$('#invent_type').val('office-returnable').change();
				// }
				$('#requisition_table tbody').html('');
			});
    	});
		
		$(document).on('click', '.remove_product_row', function() {
			swal({
				title: LANG.sure,
				icon: 'warning',
				buttons: true,
				dangerMode: true,
			}).then(value => {
				if (value) {
					$(this)
						.closest('tr')
						.remove();
					total_cost();
				}
			});
		});

    //On Change of quantity
    $(document).on('change', '.input_quantity', function() {
        var quantity = this.value;
        var unit_cost = $(this).closest('tr').find('input.unit_cost').val();

        //Calculate sub totals
        var sub_total = quantity * unit_cost;
		$(this).closest('tr').find('td.subtotal_cost').text(sub_total);
		total_cost();
    });

    //On Change of unit cost
    $(document).on('change', '.unit_cost', function() {
        var unit_cost = this.value;
        var quantity = $(this).closest('tr').find('input.input_quantity').val();

        //Calculate sub totals
        var sub_total = quantity * unit_cost;
		$(this).closest('tr').find('td.subtotal_cost').text(sub_total);
		total_cost();
    });

	//total cost
	function total_cost() {
		var sum = 0;
		var sub_totals = document.getElementsByClassName('subtotal_cost');
		Array.from(sub_totals).forEach(element => {
			sum+=parseInt(element.innerText);
		});
		if (isNaN(sum)) {
			$('.price_total').text('0');
		} else {
			$('.price_total').text(sum);
		}
	}
	
    //Direct sell submit
    req_form = $('form#add_requisition_form');
	
    $('button#submit-requisition').click(function(e) {
        //Check if product is present or not.
        if ($('table#requisition_table tbody').find('.product_row').length <= 0) {
            toastr.warning(LANG.no_products_added);
            return false;
        }

        if (req_form.valid()) {
            window.onbeforeunload = null;
            $(this).attr('disabled', true);
            req_form.submit();
        }
    });
    </script>
@endsection
