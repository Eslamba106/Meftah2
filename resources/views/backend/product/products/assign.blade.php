@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <h5 class="mb-0 h6">{{translate('Assign branch to product : ').$product->name."( QTY : ".$product->current_stock.")"}}</h5>
</div>

<div class="col-lg-10 mx-auto">
    <div class="card">
        <div class="card-body p-0">
            
            <form class="form-default" role="form" action="{{ route('products.storeassign') }}" method="POST">
                @csrf
                <div class="modal-body c-scrollbar-light">
                    <div class="p-4">
						 <div class="col-sm-12 col-md-12">
							 <table class="table table-bordered" id="dynamicTable">

                <tr>

                    <th>Branch</th>

                    <th>Qty</th>

                    
                    <th>Action</th>

                </tr>
				<?php $boptions='<option value="" >Select</option>'; ?>
				@if(!empty($branches))
											@foreach($branches as $id => $name)
												<?php $boptions.='<option value="'.$id.'" >'.$name.'</option>' ?>
											@endforeach
										@endif
					<?php
					$j=0;
					
					if(!empty($product->branchstocks) && count($product->branchstocks)!=0)
					{ 
						foreach($product->branchstocks as $key=>$val)
						{
							?>
									<tr>

										<td>
										<select name="addmore[{{$key}}][branch_id]" class="form-control" required>
										<option value="" >Select</option>
										@if(!empty($branches))
											@foreach($branches as $id => $name)
												<option value="{{ $id }}" {{ ($val->branch_id==$id)?"selected":"" }}>{{ $name }}</option>
											@endforeach
										@endif
										</select>
										</td>
										
										

										<td><input type="text" name="addmore[{{$key}}][qty]" value="{{$val->qty}}" placeholder="Enter Qty" class="form-control" required /></td>
										<?php if($j==0){?>
														<td><button type="button" name="add" id="add" class="btn btn-xs btn-success">Add More</button></td>
										<?php }
										else{ ?>
														<td><button type="button" class="btn btn-xs btn-danger remove-tr">Remove</button></td>
										<?php }$j++;?>

									</tr>
						<?php
						}
					}
					else{
						?>
						<tr>
						<td>
						<select name="addmore[0][branch_id]" class="form-control" required>
						<option value="" >Select</option>
									@if(!empty($branches))
										@foreach($branches as $id => $name)
											<option value="{{ $id }}" 0>{{ $name }}</option>
										@endforeach
									@endif
									</select>
									</td>
									
									<td><input type="text" name="addmore[0][qty]" value="" placeholder="Enter Qty" class="form-control" required /></td>
									<td><button type="button" name="add" id="add" class="btn btn-xs btn-success">Add More</button></td>
									</tr>
					<?php }
					?>


            </table>
						</div>
                        <!-- Save button -->
                        <div class="form-group text-right">
						<input type="hidden" name="product_id" value="{{$product->id}}">
                            <button type="submit" class="btn btn-primary rounded-0 w-150px">{{translate('Save')}}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
   <script type="text/javascript">
    var i = {{(count($product->branchstocks)>0)?count($product->branchstocks)-1:0}};
	var boptions=<?php echo json_encode($boptions) ?> ;
    $("#add").click(function(){
        ++i;
        $("#dynamicTable").append('<tr><td><select name="addmore['+i+'][branch_id]" class="form-control" required>'+boptions+'</select></td><td><input type="text" name="addmore['+i+'][qty]" placeholder="Enter Qty" class="form-control" required/></td><td><button type="button" class="btn btn-xs btn-danger remove-tr">Remove</button></td></tr>');
    });
    $(document).on('click', '.remove-tr', function(){
         $(this).parents('tr').remove();
    });
</script>

    
    
@endsection
