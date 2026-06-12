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
                       
                        <table class="table">
                        	<thead>
	                        	<tr>
	                        		<th>#</th>
	                        		<th>Amount</th>
	                        		<th>Type</th>
                                    <th>Transaction Id</th>
	                        		<th>Invoice</th>
	                        	</tr>
                        	</thead>
                        	<tbody>
                        		@foreach($user_transactions as $value)
	                        		<tr>
	                        			<td>{{$value->id}}</td>
	                        			<td>{{$value->amount}}</td>
	                        			<td>{{$value->type}}</td>
                                        <td>{{$value->transaction_id}}</td>
	                        			<td> 
                                            <a class="btn btn-sm btn-icon btn-danger me-2" title="{{ __('message.update_form_title',['form' => __('message.user') ]) }}" onClick="view_invoice(`{{ url('/view-single-invoice')}}/{{$id}}/{{$user_id}}/{{$value->id}}`)" style="color:white">
                                                View Invoice
                                            </a>
                                        </td>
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
    
  
</x-app-layout>
