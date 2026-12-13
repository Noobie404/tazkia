@extends('layouts.app')

@php
	$title = __('office.add_production_rate');
@endphp

@section('title', $title)

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{$title}}</h1>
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
	{!! Form::open(['url' => action('ProductionRateController@store'), 'method' => 'post', 'id' => 'add_rate_form']) !!}
	<div class="row">
		<div class="col-md-12 col-sm-12">
			@component('components.widget', ['class' => 'box-solid'])
			<div class="offset-md-1 col-md-3">
				<div class="form-group">
					{!! Form::label('type', __('office.type') . ':*') !!}
					{!! Form::select('type', ['daily'=>'Daily','weekly'=>'Weekly'], null, ['class' => 'form-control select2', 'required']); !!}
				</div>
			</div>
				<div class="col-sm-10 col-sm-offset-1">
					<div class="form-group">
						<div class="input-group">
							<div class="input-group-btn">
								<button type="button" class="btn btn-default bg-white btn-flat" data-toggle="modal" data-target="#configure_search_modal" title="{{__('lang_v1.configure_product_search')}}"><i class="fas fa-search-plus"></i></button>
							</div>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('lang_v1.search_product_placeholder'),
							'autofocus' => true,
							]); !!}
							<span class="input-group-btn">
								<button type="button" class="btn btn-default bg-white btn-flat pos_add_quick_product" data-href="{{action('ProductController@quickAdd')}}" data-container=".quick_add_product_modal"><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
							</span>
						</div>
					</div>
				</div>
				

				<div class="row col-sm-12 pos_product_div" style="min-height: 0">

					<div class="table-responsive">
					<table class="table table-condensed table-bordered table-striped table-responsive" id="rate_table">
						<thead>
							<tr>
								<th class="text-center">	
									@lang('sale.product')
								</th>
								<th class="text-center">
									@lang('sale.production_rate')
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
			<button type="submit" id="submit-production-rate" class="btn btn-primary btn-big">@lang('messages.save')</button>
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
    		var index=0;
			$( "#search_product" )
			.autocomplete({
				delay: 1500,
				source: function(request, response) {
					$.getJSON("/products/list-no-variation", { term: request.term, invent_type:'sellable' }, response);
				},
				minLength: 1,
				// appendTo: "#add_rate_form",
				response: function(event,ui) {
					if (ui.content.length == 1)
					{
						ui.item = ui.content[0];
						$(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
						$(this).autocomplete('close');
					} else if (ui.content.length == 0) {
						swal(LANG.no_products_found)
							.then((value) => {
							$('input#search_product').select();
						});
					}
				},
				select: function( event, ui ) {
					if ($("input[id="+ui.item.product_id+"]").val()) {
						toastr.warning(LANG.duplicate_product);

					}else{
						var newRowContent = "<tr class=\"product_row\">"+
							"<td><input type=\"hidden\"  name=\"rates[" + index + "][product_id]\" id=\"" + ui.item.product_id + "\" value=\"" + ui.item.product_id + "\">"+ui.item.name+"</td>"+
							"<td><input type=\"number\" class=\"form-control mousetrap input_quantity valid\" name=\"rates[" + index + "][production_rate]\" id=\"production_rate" + ui.item.product_id + "\" value=\"\" min=\"0\"></td>"
							+
							"<td><span>"+
								"<i class=\"fa fa-times remove_product_row text-danger\" title=\"Remove\" style=\"cursor:pointer;\"></i>"+
							"</span></td>"+"</tr>";
						$(newRowContent).appendTo($("#rate_table"));
						index++;
					}
				}
			})
			.autocomplete( "instance" )._renderItem = function( ul, item ) {
				var string =  "<div>" + item.name;
				string += ' (' + item.sku + ')' + "</div>";
				return $( "<li>" ).append(string).appendTo( ul );
			};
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

	
    //rate form submit
    req_form = $('form#add_rate_form');
	
    $('button#submit-production-rate').click(function(e) {
        //Check if product is present or not.
        if ($('table#rate_table tbody').find('.product_row').length <= 0) {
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
