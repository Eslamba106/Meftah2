<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\DemoRequest;
use App\Models\City;
use App\Models\State;
use App\Models\BranchTranslation;
use App\Models\Product;
use Illuminate\Support\Str;

class BranchController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_all_branches'])->only('index');
        $this->middleware(['permission:add_branch'])->only('create');
        $this->middleware(['permission:edit_branch'])->only('edit');
        $this->middleware(['permission:delete_branch'])->only('destroy');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $sort_search =null;
        $branches = Branch::orderBy('name', 'asc');
        if ($request->has('search')){
            $sort_search = $request->search;
            $branches = $branches->where('name', 'like', '%'.$sort_search.'%');
        }
        $branches = $branches->paginate(15);
        return view('backend.branches.index', compact('branches', 'sort_search'));
    }
    public function quoterequestlist(Request $request)
    {
        
        $sort_search =null;
        $branches = DemoRequest::orderBy('id', 'desc');

        if ($request->has('search')){
            $sort_search = $request->search;
            $branches = $branches->where('name', 'like', '%'.$sort_search.'%')->orwhere('email', 'like', '%'.$sort_search.'%')->orwhere('phone', 'like', '%'.$sort_search.'%')->orwhere('company_name', 'like', '%'.$sort_search.'%');
        }
        $branches = $branches->paginate(15);
        return view('backend.quoterequest.index', compact('branches', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
		
        
        return view('backend.branches.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $branch = new branch;
        $branch->name = $request->name;
        $branch->address       = $request->address;
        $branch->country_id    = $request->country_id;
        $branch->state_id      = $request->state_id;
        $branch->city_id       = $request->city_id;
        $branch->longitude     = $request->longitude;
        $branch->latitude      = $request->latitude;
        $branch->postal_code   = $request->postal_code;
        $branch->phone         = $request->phone;
        $branch->save();
		

       

        flash(translate('Branch has been inserted successfully'))->success();
        return redirect()->route('branches.index');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $lang   = $request->lang;
        $branch  = Branch::findOrFail($id);
         $states = State::where('status', 1)->where('country_id', $branch->country_id)->get();
         $cities = City::where('status', 1)->where('state_id', $branch->state_id)->get();
        return view('backend.branches.edit', compact('branch','states','cities','lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);
        $branch->name = $request->name;
        $branch->address       = $request->address;
        $branch->country_id    = $request->country_id;
        $branch->state_id      = $request->state_id;
        $branch->city_id       = $request->city_id;
        $branch->longitude     = $request->longitude;
        $branch->latitude      = $request->latitude;
        $branch->postal_code   = $request->postal_code;
        $branch->phone         = $request->phone;
        $branch->save();

       
        flash(translate('Branch has been updated successfully'))->success();
        return back();

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       // $branch = Branch::findOrFail($id);
       // Product::where('branch_id', $branch->id)->delete();
       
        Branch::destroy($id);

        flash(translate('Branch has been deleted successfully'))->success();
        return redirect()->route('branches.index');

    }

    public function getStates(Request $request) {
        $states = State::where('status', 1)->where('country_id', $request->country_id)->get();
        $html = '<option value="">'.translate("Select State").'</option>';
        
        foreach ($states as $state) {
            $html .= '<option value="' . $state->id . '">' . $state->name . '</option>';
        }
        
        echo json_encode($html);
    }
    
    public function getCities(Request $request) {
        $cities = City::where('status', 1)->where('state_id', $request->state_id)->get();
        $html = '<option value="">'.translate("Select City").'</option>';
        
        foreach ($cities as $row) {
            $html .= '<option value="' . $row->id . '">' . $row->getTranslation('name') . '</option>';
        }
        
        echo json_encode($html);
    }
}
