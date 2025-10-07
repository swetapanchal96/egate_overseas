<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CountryQueAns;
use App\Models\Country;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class CountryQueAnsController extends Controller
{
public function index($country_id, Request $request)
{
    $query = CountryQueAns::where('isDelete', 0)->where('country_id', $country_id);

    if ($request->has('search')) {
        $query->where('question', 'like', '%' . $request->search . '%');
    }

    $data = $query->orderBy('id', 'desc')->paginate(10);
    return view('admin.country_que_ans.index', compact('data', 'country_id'));
}

public function create($country_id)
{
    return view('admin.country_que_ans.add_edit', compact('country_id'));
}

public function store(Request $request, $country_id)
{
    $rules = [
        'question' => 'required',
        'answer' => 'required',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    CountryQueAns::create([
        'country_id' => $country_id,
        'question' => $request->question,
        'answer' => $request->answer,
        'iStatus' => $request->iStatus ?? 1,
        'created_at' => Carbon::now(),
    ]);

    return redirect()->route('country.qa.index', $country_id)->with('success', 'Question & Answer added.');
}

public function edit($country_id, $id)
{
    $data = CountryQueAns::where('country_id', $country_id)->findOrFail($id);
    return view('admin.country_que_ans.add_edit', compact('data', 'country_id'));
}

public function update(Request $request, $country_id, $id)
{
    $rules = [
        'question' => 'required',
        'answer' => 'required',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    CountryQueAns::where('id', $id)->where('country_id', $country_id)->update([
        'question' => $request->question,
        'answer' => $request->answer,
        'iStatus' => $request->iStatus ?? 1,
        'updated_at' => Carbon::now(),
    ]);
    
        return redirect()->route('country.qa.index', $country_id)->with('success', 'Updated successfully.');
    }
    
    public function destroy($country_id, $id)
    {
        CountryQueAns::where('id', $id)->where('country_id', $country_id)->update(['isDelete' => 1]);
        return redirect()->back()->with('success', 'Deleted successfully.');
    }
    
    public function bulkDelete(Request $request, $country_id)
    {
        if ($request->ids) {
            CountryQueAns::whereIn('id', $request->ids)->where('country_id', $country_id)->update(['isDelete' => 1]);
            return response()->json(['status' => true]);
        }
        return response()->json(['status' => false]);
    }
    
    public function toggleStatus($country_id, $id)
    {
        $item = CountryQueAns::where('id', $id)->where('country_id', $country_id)->firstOrFail();
        $item->iStatus = !$item->iStatus;
        $item->save();
        return redirect()->back()->with('success', 'Status updated successfully.');
    }

}
