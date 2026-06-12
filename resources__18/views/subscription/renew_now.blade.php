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
                            <a href="{{ route('users.index') }} " class="btn btn-sm btn-primary void-fwd" role="button">{{ __('message.back') }}</a>
                            
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="new-user-info">
                           <form action="{{url('/renew-now-api')}}" method="POST">
                           	@csrf
	                            <div class="paymentInfo">
	                                <div class="row">
								
		                                  <input type="hidden" value="{{$subscription_detail->package->id}}" id="current_package_id" name="current_package_id"> 
		                                  <input type="hidden" value="{{$user_id}}" id="user_id" name="user_id"> 

										<div class="form-group col-md-12">
		                                   Current Package : {{$subscription_detail->package->name}}
		                                </div>
		                                <div class="form-group col-md-12">
		                                    Package Start : {{$subscription_detail->subscription_start_date}}
		                                </div>
		                                <div class="form-group col-md-12">
		                                    Package End : {{$subscription_detail->subscription_end_date}}
		                                </div>
		                           
		                            </div>
		                            <hr>
		                            <div class="row">

	                                <div class="form-group col-md-6">
	                               		Select Package
	                                    <select class="select2js package_id" name="new_package_id" id="package_id" onchange="update_package_detail()">
	                                        <option value="">Select Package</option>
	                                        @foreach($package_list as $key => $value)
	                                            <option value="{{$value->id}}" data-month="{{$value->duration}}" data-price="{{$value->price}}" <?php if(isset($subscription_detail->package_id) && $subscription_detail->package_id==$value->id){ echo "selected"; } ?> >{{$value->name}}</option>
	                                        @endforeach
	                                    </select>
	                                </div>
	                                <div class="form-group col-md-6">
	                                	Package Amount: <span id="package_amount_text"></span>
	                                </div>

	                                <div class="form-group col-md-6">
	                                    <label for="datetime" class="form-control-label">Final Amount <span class="text-danger">*</span></label>
	                                    <input  class="form-control" required id="final_amount" name="final_amount" type="text" onkeyup="update_deposit_amount()">
	                                </div> 

	                                <div class="form-group col-md-6">
	                                    <label for="datetime" class="form-control-label">Deposit Amount <span class="text-danger">*</span></label>
	                                    <input  class="form-control" required id="deposit_amount" name="deposit_amount" type="text" >
	                                </div> 

	                                <div class="form-group col-md-4">
	                                    <label for="datetime" class="form-control-label">Subscription Start Date <span class="text-danger">*</span></label>
	                                    <input placeholder="Datetime" class="datepicker form-control" required name="subscription_start_date" type="text" id="subscription_start_date" onchange="update_package_expiry()" style="background-color: #ffffff !important;">
	                                </div>    

	                                <div class="form-group col-md-4">
	                                    <label for="" class="form-control-label">Subscription End Date <span class="text-danger">*</span></label>
	                                    <input placeholder="Datetime" class=" form-control" required name="subscription_end_date" type="text" id="subscription_end_date" readonly onchange="update_package_expiry()" style="background-color: #ffffff !important;;">
	                                </div>    


	                                <div class="form-group col-md-4">
	                                    {{ Form::label('payment_method',__('message.payment_method').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
	                                    {{ Form::select('payment_method',[ 'cash' => __('message.cash') ,'online' => __('message.online')], old('payment_method') ,[ 'class' =>'form-control select2js','required', 'onchange' => 'selectPaymentMethod()']) }}
	                                </div>
	                                     <div class="form-group col-md-6 transactionDetail">
	                                    {{ Form::label('transaction_id',__('message.transaction_id').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
	                                    {{ Form::text('transaction_id',old('transaction_id'),['placeholder' => __('message.transaction_id'),'class' =>'form-control']) }}
	                                </div>
	                                 <div class="form-group col-md-6 transactionDetail">
	                                    {{ Form::label('transaction_detail',__('message.transaction_detail').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
	                                    {{ Form::text('transaction_detail',old('transaction_detail'),['placeholder' => __('message.transaction_detail'),'class' =>'form-control']) }}
	                                </div>

                                    <div class="form-group col-md-6">
                                        <br>
                                        <span class="text-danger">Add GST Detail</span>
                                        <input type="checkbox" name="is_gst" id="is_gst" onclick="is_gst_exist()">
                                    </div>

	          
	                            </div>

                                <div class="row gst_detail_box" style="display:none;">

                                    <div class="form-group col-md-12">
                                        Package Amount : <span id="package_amount"></span>
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('cgst',__('message.cgst').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('cgst',old('cgst',0),['placeholder' => __('message.cgst'),'class' =>'form-control','id'=>'cgst_persent','onkeyup' => 'update_deposit_amount()']) }}
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('sgst',__('message.sgst').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('sgst',old('sgst',0),['placeholder' => __('message.sgst'),'class' =>'form-control','id'=>'sgst_persent','onkeyup' => 'update_deposit_amount()']) }}
                                    </div>

                                   <div class="form-group col-md-6">
                                        {{ Form::label('company_name',__('message.company_name').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('company_name',old('company_name'),['placeholder' => __('message.company_name'),'class' =>'form-control']) }}
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('gst_number',__('message.gst_number').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('gst_number',old('gst_number'),['placeholder' => __('message.gst_number'),'class' =>'form-control']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('details',__('message.details').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('details',old('details'),['placeholder' => __('message.details'),'class' =>'form-control']) }}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{ Form::label('address',__('message.address').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('address',old('address'),['placeholder' => __('message.address'),'class' =>'form-control']) }}
                                    </div>

                                    
                                </div>
	                           
	                            <input class="btn btn-md btn-primary float-end" type="submit" value="Renew Now">
	                            </div>

                            </form>

                        </div>
                    
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>

    <script type="text/javascript">
    	function update_package_expiry()
        {
            var selectedOption = $('.package_id').find(':selected');
            var package_id = selectedOption.val(); 
            var month_count = selectedOption.data('month');


            var date = $('#subscription_start_date').val();

            if(month_count && date)
            {
                var d = new Date(date);
                d.setMonth(d.getMonth() + month_count);

                var formattedDate = convertToYMD(d);
                $('#subscription_end_date').val(formattedDate);
            }

            // var current_package_price = selectedOption.data('price');

            // $('#final_amount').val(current_package_price);
            // $('#deposit_amount').val(current_package_price);

            // $('#package_amount_text').text(current_package_price);
          

        }

        function update_package_detail()
        {
            var selectedOption = $('.package_id').find(':selected');
            // var package_id = selectedOption.val(); 
            // var month_count = selectedOption.data('month');


            // var date = $('#subscription_start_date').val();

            // if(month_count && date)
            // {
            //     var d = new Date(date);
            //     d.setMonth(d.getMonth() + month_count);

            //     var formattedDate = convertToYMD(d);
            //     $('#subscription_end_date').val(formattedDate);
            // }

            var current_package_price = selectedOption.data('price');

            $('#final_amount').val(current_package_price);
            $('#deposit_amount').val(current_package_price);
            
            $('#package_amount_text').text(current_package_price);
          

        }

        function convertToYMD(dateString) 
        {
            var date = new Date(dateString);

            var year = date.getFullYear();
            var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
            var day = String(date.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        }

        function selectPaymentMethod()
        {
            var paymentMethod = document.getElementById('payment_method').value;
              if (paymentMethod === 'online') {
                 $(".transactionDetail").show();
              } else {
                $(".transactionDetail").hide();
              }
        }
    </script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            
            $(".transactionDetail").hide();

            var selectedOption = $('.package_id').find(':selected');
            var current_package_price = selectedOption.data('price');

            $('#final_amount').val(current_package_price);
            $('#deposit_amount').val(current_package_price);

            $('#package_amount_text').text(current_package_price);
         
        });

        function is_gst_exist() 
        {
            if ($("#is_gst").is(":checked")) 
            {
                $('.gst_detail_box').show();
                setRequiredFields(true);
            }else{
                $('.gst_detail_box').hide();
                setRequiredFields(false);
            }
        }
        
        function setRequiredFields(isRequired) {
            $('.gst_detail_box').find('input, select, textarea').each(function() {
                if (isRequired) {
                    $(this).attr('required', 'required');
                } else {
                    $(this).removeAttr('required');
                }
            });
        }


        function update_deposit_amount()
        {
            var final_amount = parseFloat($('#final_amount').val());
            var cgst_persent = parseFloat($('#cgst_persent').val());
            var sgst_persent = parseFloat($('#sgst_persent').val());

            total_gst = cgst_persent + sgst_persent;
            grand_total = final_amount + (final_amount*total_gst/100);

            $('#deposit_amount').val(grand_total);
        }

    </script>
    
  
</x-app-layout>
