<div class="modal-dialog" role="document">
  <div class="modal-content">

    
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'contact.edit_deposite_bank' )</h4>
    </div>
    {!! Form::open(array('url' => action('DepositeBankController@update', [$deposite_bank->id]), 'method' => 'put' , 'id' => 'deposite_bank_info_form')) !!}
    <div class="modal-body">
      <div class="row">        
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('name', __( 'office.name' ) . ':*') !!}
            {!! Form::text('name', $deposite_bank->name, ['id'=>'name','class' => 'form-control', 'required', 'placeholder' => __( 'office.name' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('account_id', __( 'lang_v1.payment_account' ) . ':*') !!}
            {!! Form::select('account_id', $accounts, $deposite_bank->account_id, ['id'=>'account_id','class' => 'form-control', 'required' ]); !!}
          </div>
        </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.save' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->