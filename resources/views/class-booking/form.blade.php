<x-app-layout :assets="$assets ?? []">
    <div>
        <?php
            $id = $id ?? null;
        ?>
        @if(isset($id))
            {!! Form::model($data, ['route' => ['class-booking.update', $id], 'method' => 'patch' , 'enctype' => 'multipart/form-data']) !!}
        @else
            {!! Form::open(['route' => ['class-booking.store'], 'method' => 'post', 'enctype' => 'multipart/form-data']) !!}
        @endif
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }} {{ __('message.information') }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('class-booking.index') }} " class="btn btn-sm btn-primary void-fwd" role="button">{{ __('message.back') }}</a>
                            
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="new-user-info">
                           <div class="userInfo">
                            <div class="row">

                                <div class="form-group col-md-6">
                                    Branch<span class="text-danger">*</span>
                                    <select class="select2js" name="branch_id" id="branch_id" required class="form-control">
                                        <option value="">Select Branch</option>
                                        @foreach($branch_list as $key => $value)
                                            <option value="{{$key}}" >{{$value}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    User<span class="text-danger">*</span>
                                    <select class="select2js" name="user_id" id="user_id" required>
                                        <option value="">Select User</option>
                                        @foreach($user_list as $key => $value)
                                            <option value="{{$key}}" >{{$value}}</option>
                                        @endforeach
                                    </select>
                                  
                                </div>

                                <div class="form-group col-md-6">
                                    Class Category<span class="text-danger">*</span>
                                    <select class="select2js" name="class_category_id" id="class_category_id">
                                        <option value="0" >Select category</option>
                                        @foreach($class_category_list as $key => $value)
                                            <option value="{{$key}}" >{{$value}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="datetime" class="form-control-label">Select Class Date <span class="text-danger">*</span></label>
                                    <input placeholder="Datetime" class="datepicker form-control" required name="start_date" type="text" id="start_date" onchange="get_class()" style="background-color: #ffffff !important;">
                                </div>    


                                <div class="form-group col-md-6">
                                    Class<span class="text-danger">*</span>
                                    <select class="select2js" name="class_id" id="class_id" onchange="get_class_detail()" required>
                                        <option value="">Select Class</option>
                                        @foreach($class_list as $key => $value)
                                            <option value="{{$key}}" >{{$value}}</option>
                                        @endforeach
                                    </select>
                                  
                                </div>

                               
                                  
                             
                             
                                <div class="form-group col-md-6">
                                    <div class="form-group col-md-12">
                                    Class Amount : <span id="package_amount"></span>
                                </div>
                                </div>
                            </div>
                          
                          
                           </div>
                            <div class="paymentInfo">
                                <div class="row">

                                

                               <h4>Payment</h4>
                               <br>
                               <br>
                                <div class="form-group col-md-6">
                                    {{ Form::label('deposit_amount',__('message.deposit_amount').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                    {{ Form::text('deposit_amount',old('deposit_amount'),['placeholder' => __('message.deposit_amount'),'class' =>'form-control','id' =>'deposit_amount','required','readonly']) }}
                                </div>

                                <div class="form-group col-md-6">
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
                            </div>
                            <hr>
                            {{ Form::submit( __('message.save'), ['class'=>'btn btn-md btn-primary float-end']) }}
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>

    <script type="text/javascript">
      

        function get_class() 
        {
            var class_category_id = $('#class_category_id :selected').val();
            var branch_id = $('#branch_id :selected').val();
            var date = $('#start_date').val();
            $.ajax({
                url: '{{url("/get-class-according-category-and-date")}}?date='+date+'&class_category_id='+class_category_id+'&branch_id='+branch_id,
                type: 'GET',
                dataType: 'JSON',
                success: function (res)
                {
                    console.log(res);
                    var html = '';
                     html += '<option value="">Please Select Class</option>';
                    $.each( res, function( key, value ) 
                    {  
                        html += '<option value='+value.id+'>'+value.title+'</option>'; 
                    });

                    $('#class_id').html(html);

                }
            });
        }

        function get_class_detail() 
        {
            var class_id = $('#class_id :selected').val();
            $.ajax({
                url: '{{url("/get-class-detail")}}?class_id='+class_id,
                type: 'GET',
                dataType: 'JSON',
                success: function (resp)
                {
                    console.log(resp);

                    $('#package_amount').text('');
                    $('#package_amount').text(resp.price);
                    $('#deposit_amount').val(resp.price);
                }
            });
        }

        function showPaymentDiv(){
           
            $(".paymentInfo").show();
        
        }

        function selectPaymentMethod(){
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
            $(".void-back").hide();
            // get_trainer();

            var selectedOption2 = $('.package_id').find(':selected');
            var price2 = selectedOption2.data('price');
            $('#package_amount').text(price2); 
        });

    </script>
</x-app-layout>
