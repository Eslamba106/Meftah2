@extends('backend.layouts.app')

@section('content')
<style>

.long-message {
    max-width: 300px; /* Example: Limit width of long message */
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    word-wrap: break-word;
}
</style>
<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="align-items-center">
		<h1 class="h3">{{translate('All Requests')}}</h1>
	</div>
</div>

<div class="row">
	<div class="@if(auth()->user()->can('add_brand')) col-lg-12 @else col-lg-12 @endif">
		<div class="card">
		    <div class="card-header row gutters-5">
				<div class="col text-center text-md-left">
					<h5 class="mb-md-0 h6">{{ translate('Branches') }}</h5>
				</div>
				<div class="col-md-4">
					<form class="" id="sort_branches" action="" method="GET">
						<div class="input-group input-group-sm">
					  		<input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">
						</div>
					</form>
				</div>
		    </div>
		    <div class="card-body">
		        <table class="table aiz-table mb-0">
		            <thead>
		                <tr>
		                    <th>#</th>
		                    <th>{{translate('Name')}}</th>
		                    <th>{{translate('Phone')}}</th>
							<th>{{translate('Email')}}</th>
							<th>{{translate('Country')}}</th>
							<th>{{translate('Message')}}</th>
							<th>{{translate('document')}}</th>
							<!-- <th class="text-right">{{translate('Options')}}</th> -->
		                </tr>
		            </thead>
		            <tbody>
		                @foreach($branches as $key => $branch)
		                    <tr>
		                        <td>{{ ($key+1) + ($branches->currentPage() - 1)*$branches->perPage() }}</td>
		                        <td>{{ $branch->name }}</td>
								<td>{{ $branch->phone }}</td>
								<td>{{ @$branch->email }}</td>
								<td>{{ @$branch->country }}</td>
								<td class='long-message'>{{ @$branch->message }}</td>
								<td><button class="download-btn" onclick='downloadFile("{{ $branch->document }}")' data-file="{{ $branch->document }}">Download</button></td>
								
		                        <!-- <td class="text-right">
										<a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('products.allbranchproducts', ['id'=>$branch->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Products') }}">
											<i class="las la-product-hunt"></i>
										</a>
									@can('edit_brand')
										<a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('branches.edit', ['id'=>$branch->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
											<i class="las la-edit"></i>
										</a>
									@endcan
									@can('delete_brand')
										<a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('branches.destroy', $branch->id)}}" title="{{ translate('Delete') }}">
											<i class="las la-trash"></i>
										</a>
									@endcan
		                        </td> -->
		                    </tr>
		                @endforeach
		            </tbody>
		        </table>
		        <div class="aiz-pagination">
                	{{ $branches->appends(request()->input())->links() }}
            	</div>
		    </div>
		</div>
	</div>
	
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection

@section('script')
<script>
function downloadFile(url) {
	url="https://meftah.techzone.so/"+url;
    fetch(url)
        .then(response => response.blob())
        .then(blob => {
            // Create a temporary URL for the Blob
            const blobUrl = window.URL.createObjectURL(blob);
            
            // Create a temporary anchor element
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = blobUrl;
            
            // Set the filename for the download
            a.download = url.split('/').pop();
            
            // Append the anchor to the body and trigger the download
            document.body.appendChild(a);
            a.click();
            
            // Clean up: remove the anchor and revoke the Blob URL
            document.body.removeChild(a);
            window.URL.revokeObjectURL(blobUrl);
        })
        .catch(error => {
            console.error('Error fetching file:', error);
        });
}
</script>
    <script type="text/javascript">
        function sort_branches(el){
        $('#sort_branches').submit();
    }
        $(document).on('change', '[name=country_id]', function() {
			
            var country_id = $(this).val();
            get_states(country_id);
        });

        $(document).on('change', '[name=state_id]', function() {
            var state_id = $(this).val();
            get_city(state_id);
        });
        
        function get_states(country_id) {
            $('[name="state"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('get-state')}}",
                type: 'POST',
                data: {
                    country_id  : country_id
                },
                success: function (response) {
                    var obj = JSON.parse(response);
                    if(obj != '') {
                        $('[name="state_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        function get_city(state_id) {
            $('[name="city"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('get-city')}}",
                type: 'POST',
                data: {
                    state_id: state_id
                },
                success: function (response) {
                    var obj = JSON.parse(response);
                    if(obj != '') {
                        $('[name="city_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }
    </script>

    
    
@endsection
