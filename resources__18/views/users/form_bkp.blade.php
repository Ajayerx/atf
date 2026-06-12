<x-app-layout :assets="$assets ?? []">
    <div>
        <?php
            $id = $id ?? null;
        ?>
        @if(isset($id))
            {!! Form::model($data, ['route' => ['users.update', $id], 'method' => 'patch' , 'enctype' => 'multipart/form-data']) !!}
        @else
            {!! Form::open(['route' => ['users.store'], 'method' => 'post', 'enctype' => 'multipart/form-data']) !!}
        @endif
        <div class="row">
            <div class="col-xl-3 col-lg-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }}</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <div class="profile-img-edit position-relative">
                                <img src="{{ $profileImage ?? asset('images/avatars/01.png')}}" alt="User-Profile" class="profile-pic rounded avatar-100">
                                <div class="upload-icone bg-primary">
                                    <svg class="upload-button" width="14" height="14" viewBox="0 0 24 24">
                                        <path fill="#ffffff" d="M14.06,9L15,9.94L5.92,19H5V18.08L14.06,9M17.66,3C17.41,3 17.15,3.1 16.96,3.29L15.13,5.12L18.88,8.87L20.71,7.04C21.1,6.65 21.1,6 20.71,5.63L18.37,3.29C18.17,3.09 17.92,3 17.66,3M14.06,6.19L3,17.25V21H6.75L17.81,9.94L14.06,6.19Z" />
                                    </svg>
                                    <input class="file-upload" type="file" accept="image/*" name="profile_image">
                                </div>
                            </div>
                            
                            <div class="img-extension mt-3">
                                <div class="d-inline-block align-items-center">
                                    <span>{{ __('message.only') }}</span>

                                    @foreach(config('constant.IMAGE_EXTENTIONS') as $extention)
                                        <a href="javascript:void();">.{{  __('message.'.$extention) }}</a>
                                    @endforeach
                                    <span>{{ __('message.allowed') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('message.status') }}</label>
                            <div class="grid" style="--bs-gap: 1rem">
                                <div class="form-check g-col-6">
                                    {{ Form::radio('status', 'active', old('status') || true, ['class' => 'form-check-input', 'id' => 'status-active' ]) }}
                                    {{ Form::label('status-active', __('message.active'), ['class' => 'form-check-label' ]) }}
                                </div>
                                <div class="form-check g-col-6">
                                    {{ Form::radio('status', 'inactive', old('status') , ['class' => 'form-check-input', 'id' => 'status-inactive' ]) }}
                                    {{ Form::label('status-inactive', __('message.inactive'), ['class' => 'form-check-label' ]) }}
                                </div>
                                <div class="form-check g-col-6">
                                    {{ Form::radio('status', 'pending', old('status') , ['class' => 'form-check-input', 'id' => 'status-pending' ]) }}
                                    {{ Form::label('status-pending', __('message.pending'), ['class' => 'form-check-label' ]) }}
                                </div>
                                <div class="form-check g-col-6">
                                    {{ Form::radio('status', 'banned', old('status') , ['class' => 'form-check-input', 'id' => 'status-banned' ]) }}
                                    {{ Form::label('status-banned', __('message.banned'), ['class' => 'form-check-label' ]) }}
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            {{ Form::label('role', __('message.role').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }} 
                            {{ Form::select('user_type', $roles, old('user_type'), [
                                    'class' => 'select2js form-group role',
                                    'data-placeholder' => __('message.select_name',[ 'select' => __('message.role') ]),
                                    'required'
                                ])
                            }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-9 col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }} {{ __('message.information') }}</h4>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('users.index') }} " class="btn btn-sm btn-primary void-fwd" role="button">{{ __('message.back') }}</a>
                            <a href="javascript:void(0)" onclick="backToUserInfo()" class="btn btn-sm btn-primary void-back" role="button">{{ __('message.back') }}</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="new-user-info">
                           <div class="userInfo">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    {{ Form::label('first_name',__('message.first_name').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                    {{ Form::text('first_name',old('first_name'),['placeholder' => __('message.first_name'),'class' =>'form-control','required']) }}
                                </div>

                                <div class="form-group col-md-6">
                                    {{ Form::label('last_name',__('message.last_name').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                    {{ Form::text('last_name',old('last_name'),['placeholder' => __('message.last_name'),'class' =>'form-control','required']) }}
                                </div>
                                
                                <div class="form-group col-md-6">
                                    {{ Form::label('email',__('message.email').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                    {{ Form::email('email', old('email'), [ 'placeholder' => __('message.email'), 'class' => 'form-control', 'required' ]) }}
                                </div>

                                <div class="form-group col-md-6">
                                    {{ Form::label('username',__('message.username').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                    {{ Form::text('username', old('username'), ['class' => 'form-control', 'required', 'placeholder' => __('message.username') ]) }}
                                </div>

                                @if(!isset($id))
                                    <div class="form-group col-md-6">
                                        {{ Form::label('password',__('message.password').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::password('password', ['class' => 'form-control', 'placeholder' =>  __('message.password') ]) }}
                                    </div>
                                @endif

                                <div class="form-group col-md-6">
                                    {{ Form::label('phone_number',__('message.phone_number').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                    {{ Form::text('phone_number', old('phone_number'), [ 'placeholder' => __('message.phone_number'), 'class' => 'form-control mobile_no']) }}
                                </div>

                                <div class="form-group col-md-6">
                                    {{ Form::label('gender',__('message.gender').' <span class="text-danger">*</span>',['class'=>'form-control-label'],false) }}
                                    {{ Form::select('gender',[ 'male' => __('message.male') ,'female' => __('message.female') , 'other' => __('message.other') ], old('gender') ,[ 'class' =>'form-control select2js','required']) }}
                                </div>

                               
                                    <div class="form-group col-md-6">
                                        {{ Form::label('gym', __('message.gym').' <span class="text-danger">*</span>',[ 'class' => 'form-control-label' ], false) }} 
                                        {{ Form::select('gym_id', $gym_list, old('id'), [
                                                'class' => 'select2js form-group gym',
                                                'data-placeholder' => __('message.select_name',[ 'select' => __('message.gym') ]),
                                                'required',
                                                'onchange' => 'get_trainer()',
                                                'id' => 'gym_id'
                                            ])
                                        }}
                                    </div>
                             
                                <div class="form-group col-md-6">
                                    Trainer<span class="text-danger">*</span>
                                    <select class="select2js" name="trainer_id" id="trainer_id">
                                        <option value="">Select Trainer</option>
                                        @foreach($trainer_list as $key => $value)
                                            <option value="{{$key}}" <?php if(isset($data->trainer_id) && $key==$data->trainer_id){ echo "selected"; } ?> >{{$value}}</option>
                                        @endforeach
                                    </select>
                                  
                                </div>
                                <div class="form-group col-md-6">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    Package<span class="text-danger">*</span>
                                    <select class="select2js package_id" name="package_id" onchange="update_package_expiry()">
                                        @foreach($package_list as $key => $value)
                                            <option value="{{$value->id}}" data-month="{{$value->duration}}" data-price="{{$value->price}}" <?php if(isset($data->package_id) && $data->package_id==$value->id){ echo "selected"; } ?> >{{$value->name}} ({{$value->duration}} Month)</option>
                                        @endforeach
                                    </select>
                                  
                                </div>

                               <div class="form-group col-md-4">
                                    <label for="datetime" class="form-control-label">Subscription Start Date <span class="text-danger">*</span></label>
                                    <input placeholder="Datetime" class="datepicker form-control" required name="subscription_start_date" type="text" id="subscription_start_date" onchange="update_package_expiry()" style="background-color: #ffffff !important;">
                                </div>    

                                <div class="form-group col-md-4">
                                    <label for="" class="form-control-label">Subscription End Date <span class="text-danger">*</span></label>
                                    <input placeholder="Datetime" class=" form-control" required name="subscription_end_date" type="text" id="subscription_end_date" readonly onchange="update_package_expiry()" style="background-color: #ffffff !important;;">
                                </div>    


                            </div>
                            <hr>
                            <a class="btn btn-md btn-primary float-end'" onclick="showPaymentDiv()" style="float: right;">Next</a>
                           </div>
                            <div class="paymentInfo">
                                <div class="row">

                                    <div class="form-group col-md-12">
                                        Package Amount : <span id="package_amount"></span>
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('settlement_amount',__('message.settlement_amount').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('settlement_amount',old('settlement_amount'),['placeholder' => __('message.settlement_amount'),'id'=>'settlement_amount','class' =>'form-control','required','onkeyup' => 'set_final_amount()']) }}
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('final_amount',__('message.final_amount').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('final_amount',old('final_amount'),['placeholder' => __('message.final_amount'),'id'=>'final_amount','class' =>'form-control','required','readonly']) }}
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('deposit_amount',__('message.deposit_amount').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('deposit_amount',old('deposit_amount'),['placeholder' => __('message.deposit_amount'),'class' =>'form-control','required']) }}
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
                                        {{ Form::text('cgst',old('cgst',0),['placeholder' => __('message.cgst'),'class' =>'form-control','id'=>'cgst_persent','required','onkeyup' => 'update_deposit_amount()']) }}
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('sgst',__('message.sgst').' <span class="text-danger">*</span>',['class'=>'form-control-label'], false ) }}
                                        {{ Form::text('sgst',old('sgst',0),['placeholder' => __('message.sgst'),'class' =>'form-control','id'=>'sgst_persent','required','onkeyup' => 'update_deposit_amount()']) }}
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

            var price = selectedOption.data('price');
            $('#package_amount').text(price);
            $('#settlement_amount').val(price);

          

        }

        function convertToYMD(dateString) 
        {
            var date = new Date(dateString);

            var year = date.getFullYear();
            var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
            var day = String(date.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        }

        function get_trainer() 
        {
            var gym_id = $('#gym_id').val();
            $.ajax({
                url: '{{url("/get-trainer-according-gym")}}?gym_id='+gym_id,
                type: 'GET',
                dataType: 'JSON',
                success: function (res)
                {
                        console.log(res);

                    var html = '';

                    $.each( res.data, function( key, value ) 
                    {  
                        html += '<option value='+value.id+'>'+value.first_name+'</option>'; 
                    });

                    $('#trainer_id').html(html);

                }
            });
        }

        function showPaymentDiv(){
            $(".userInfo").hide();
            $(".paymentInfo").show();
            $(".void-back").show();
            $(".void-fwd").hide();
        }

        function selectPaymentMethod(){
            var paymentMethod = document.getElementById('payment_method').value;
              if (paymentMethod === 'online') 
              {
                $(".transactionDetail").show();
                $(".partial").hide();
              } else if(paymentMethod === 'partial')
              { 
                $(".transactionDetail").show();
                $(".partial").show();
                
              }else{
                $(".transactionDetail").hide();
                $(".partial").hide();
              }
        }

        function backToUserInfo() {
            $(".userInfo").show();
            $(".paymentInfo").hide();
            $(".void-fwd").show();
            $(".void-back").hide();
        }

    </script>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            $(".paymentInfo").hide();
            $(".transactionDetail").hide();
            $(".partial").hide();
            $(".void-back").hide();
            get_trainer();

            var selectedOption2 = $('.package_id').find(':selected');
            var price2 = selectedOption2.data('price');
            $('#package_amount').text(price2); 
        });



        function is_gst_exist() 
        {
            if ($("#is_gst").is(":checked")) 
            {
                $('.gst_detail_box').show();
            }else{
                $('.gst_detail_box').hide();
            }
        }

        function update_deposit_amount()
        {
            var settlement_amount = parseFloat($('#settlement_amount').val());
            var cgst_persent = parseFloat($('#cgst_persent').val());
            var sgst_persent = parseFloat($('#sgst_persent').val());

            total_gst = cgst_persent + sgst_persent;
            grand_total = settlement_amount + (settlement_amount*total_gst/100);

            $('#deposit_amount').val(grand_total);
            $('#final_amount').val(grand_total);
        }

        function set_final_amount()
        {


            var settlement_amount = parseFloat($('#settlement_amount').val());

            var package_mount = $('#package_amount').text();
            if(settlement_amount > package_mount)
            {
                alert('Settlement Amount can not be greater then package amount');
                $('#settlement_amount').val(package_mount)
                settlement_amount = parseFloat($('#settlement_amount').val());
            }
            


            $('#deposit_amount').val(settlement_amount);
            $('#final_amount').val(settlement_amount);
        }


        
    </script>
</x-app-layout>
