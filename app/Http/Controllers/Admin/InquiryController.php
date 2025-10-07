<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inquiry;

class InquiryController extends Controller
{
    // LISTING
    public function index()
    {
        $inquiries = Inquiry::orderBy('id', 'desc')->paginate(10);
        return view('admin.inquiry.index', compact('inquiries'));
    }

    // VIEW DETAILS
    public function view($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        return response()->json($inquiry);
    }

    // SINGLE DELETE
    public function destroy($id, Request $request)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Inquiry deleted successfully.']);
        }

        return redirect()->route('inquiry.index')->with('success', 'Inquiry deleted successfully.');
    }

    // BULK DELETE
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        if ($ids) {
            Inquiry::whereIn('id', $ids)->delete();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Selected inquiries deleted successfully.']);
            }

            return redirect()->route('inquiry.index')->with('success', 'Selected inquiries deleted successfully.');
        }

        return response()->json(['success' => false, 'message' => 'No inquiries selected.']);
    }
}
