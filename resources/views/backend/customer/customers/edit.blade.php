@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="align-items-center">
        <h1 class="h3">{{translate('Edit Customers')}}</h1>
    </div>
</div>


<div class="card">
    <form class=""  action="{{ route('customers.update' , $user) }}" method="POST">
        @csrf
        @method('patch')
        <div class="card-header row gutters-5">
            <div class="col">
                <h5 class="mb-0 h6">{{translate('Edit Customers')}}</h5>
            </div>
            

            
         
        </div>
    
        <div class="card-body">
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label for="">{{ __("Customer Name") }}</label>
                    <input type="text" class="form-control" name="name" placeholder="{{ translate('enter name') }}" value="{{ $user->name }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label for="">{{ __("Customer Email") }}</label>
                    <input type="text" class="form-control" name="email" placeholder="{{ translate('enter email') }}" value="{{ $user->email }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label for="">{{ __("Customer Phone") }}</label>
                    <input type="text" class="form-control" name="phone" placeholder="{{ translate('enter phone') }}" value="{{ $user->phone }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label for="">{{ __("Customer Wallet Balance") }}</label>
                    <input type="text" class="form-control" name="balance" placeholder="{{ translate('enter balance') }}" value="{{ $user->balance }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
                </div>
            </div>
     
        </div>
    </form>
</div>


<div class="modal fade" id="confirm-ban">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6">{{translate('Confirmation')}}</h5>
                <button type="button" class="close" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>{{translate('Do you really want to ban this Customer?')}}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">{{translate('Cancel')}}</button>
                <a type="button" id="confirmation" class="btn btn-primary">{{translate('Proceed!')}}</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirm-unban">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6">{{translate('Confirmation')}}</h5>
                <button type="button" class="close" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>{{translate('Do you really want to unban this Customer?')}}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">{{translate('Cancel')}}</button>
                <a type="button" id="confirmationunban" class="btn btn-primary">{{translate('Proceed!')}}</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
    <!-- Delete modal -->
    @include('modals.delete_modal')
    <!-- Bulk Delete modal -->
    @include('modals.bulk_delete_modal')
@endsection

@section('script')
    <script type="text/javascript">
        
        $(document).on("change", ".check-all", function() {
            if(this.checked) {
                // Iterate each checkbox
                $('.check-one:checkbox').each(function() {
                    this.checked = true;                        
                });
            } else {
                $('.check-one:checkbox').each(function() {
                    this.checked = false;                       
                });
            }
          
        });
        
        function sort_customers(el){
            $('#sort_customers').submit();
        }
        function confirm_ban(url)
        {
            $('#confirm-ban').modal('show', {backdrop: 'static'});
            document.getElementById('confirmation').setAttribute('href' , url);
        }

        function confirm_unban(url)
        {
            $('#confirm-unban').modal('show', {backdrop: 'static'});
            document.getElementById('confirmationunban').setAttribute('href' , url);
        }
        
        function bulk_delete() {
            var data = new FormData($('#sort_customers')[0]);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('bulk-customer-delete')}}",
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response == 1) {
                        location.reload();
                    }
                }
            });
        }
    </script>
@endsection
