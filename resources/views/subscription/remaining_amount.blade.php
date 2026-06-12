<x-app-layout :assets="$assets ?? []">
    <div>
        <?php
            $id = $id ?? null;
        ?>
        
        <div class="row">
           
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }} {{ __('message.information') }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('subscription.index') }} " class="btn btn-sm btn-primary void-fwd" role="button">{{ __('message.back') }}</a>
                            
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="new-user-info">
                           <form action="{{url('/pay-remaining-amount')}}" method="POST">
                           	@csrf
	                            <div class="paymentInfo">
	                                <div class="row">
											<input type="hidden" name="id" value="{{$user_subscriptions->id}}">
											<input type="hidden" name="user_id" value="{{$user_subscriptions->user_id}}">
		                                <div class="form-group col-md-4">
		                                    Package Amount : {{$user_subscriptions->package_amount}}
		                                </div>
		                                <div class="form-group col-md-4">
		                                    Settlement Amount : {{$user_subscriptions->settlement_amount}}
		                                </div>
		                                <div class="form-group col-md-4">
		                                    Deposit Amount : {{$user_subscriptions->settlement_amount-$user_subscriptions->remaining_amount}}
		                                </div>

		                                <div class="form-group col-md-4">
		                                    Remaining Amount : {{$user_subscriptions->remaining_amount}}
		                                </div>

		                            </div>
		                            <div class="row">

	                                <div class="form-group col-md-6">
	                                    {{ Form::label('pay_amount',__('message.pay_amount').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
	                                    {{ Form::text('pay_amount',$user_subscriptions->remaining_amount,['placeholder' => __('message.pay_amount'),'class' =>'form-control','required']) }}
	                                </div>

	                                <div class="form-group col-md-6">
	                                    {{ Form::label('payment_method',__('message.payment_method').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
	                                    {{ Form::select('payment_method',[ 'cash' => __('message.cash') ,'online' => __('message.online'),'partial'=>'partial'], old('payment_method') ,[ 'class' =>'form-control select2js','required', 'onchange' => 'selectPaymentMethod()']) }}
	                                </div>
	                                <div class="form-group col-md-6 partial">
                                        {{ Form::label('partial_cash',__('message.partial_cash').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('partial_cash',old('partial_cash',0),['placeholder' => __('message.partial_cash'),'class' =>'form-control','required']) }}
                                    </div>
                                    <div class="form-group col-md-6 partial">
                                        {{ Form::label('partial_online',__('message.partial_online').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('partial_online',old('partial_online',0),['placeholder' => __('message.partial_online'),'class' =>'form-control','required']) }}
                                    </div>
	                                <div class="form-group col-md-6 transactionDetail">
	                                    {{ Form::label('transaction_id',__('message.transaction_id').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
	                                    {{ Form::text('transaction_id',old('transaction_id'),['placeholder' => __('message.transaction_id'),'class' =>'form-control']) }}
	                                </div>
	                                 <div class="form-group col-md-6 transactionDetail">
	                                    {{ Form::label('transaction_detail',__('message.transaction_detail').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
	                                    {{ Form::text('transaction_detail',old('transaction_detail'),['placeholder' => __('message.transaction_detail'),'class' =>'form-control']) }}
	                                </div>
	                            </div>
	                           
	                            <input class="btn btn-md btn-primary float-end" type="submit" value="Save">
	                            </div>

                            </form>

                        </div>

                        <br><br>
	                             <hr>
                        <br>

                        <h4 class="card-title">Transaction Details</h4>

                        <table class="table">
                        	<thead>
	                        	<tr>
	                        		<th>#</th>
	                        		<th>Amount</th>
	                        		<th>Type</th>
	                        		<th>Transaction Id</th>
	                        	</tr>
                        	</thead>
                        	<tbody>
                        		@foreach($user_transactions as $value)
	                        		<tr>
	                        			<td>{{$value->id}}</td>
	                        			<td>{{$value->amount}}</td>
	                        			<td>{{$value->type}}</td>
	                        			<td>{{$value->transaction_id}}</td>
	                        		</tr>
                        		@endforeach
                        	</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>

    <script type="text/javascript">
       

        function selectPaymentMethod(){
            var paymentMethod = document.getElementById('payment_method').value;
			if (paymentMethod === 'online') 
			{
				$('#pay_amount').prop('readonly',false);
				$(".transactionDetail").show();
				$(".partial").hide();
			} else if(paymentMethod === 'partial')
			{ 
				$('#pay_amount').prop('readonly',true);
				$(".transactionDetail").show();
				$(".partial").show();

			}else{
				$('#pay_amount').prop('readonly',false);
				$(".transactionDetail").hide();
				$(".partial").hide();
			}
        }

    </script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            
            $(".transactionDetail").hide();
            $(".partial").hide();
         
        });

    </script>
    
  
</x-app-layout>
