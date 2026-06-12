<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerChangeRequest;
use App\Models\QuotationEditRequest;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        $customerReqs = CustomerChangeRequest::with(['customer','requester'])
            ->where('status', 'pending')->latest()->get();
        $quotationReqs = QuotationEditRequest::with(['quotation.customer','requester'])
            ->where('status', 'pending')->latest()->get();

        $historyC = CustomerChangeRequest::with(['customer','requester','reviewer'])
            ->whereIn('status', ['approved','rejected'])->latest('reviewed_at')->take(15)->get();
        $historyQ = QuotationEditRequest::with(['quotation','requester'])
            ->whereIn('status', ['approved','rejected'])->latest('reviewed_at')->take(15)->get();

        return view('admin.approvals.index', compact('customerReqs','quotationReqs','historyC','historyQ'));
    }

    public function decideCustomer(Request $request, CustomerChangeRequest $req)
    {
        $request->validate(['decision' => 'required|in:approve,reject', 'admin_note' => 'nullable|string']);

        if ($req->status !== 'pending') {
            return back()->with('error', 'Already processed.');
        }

        if ($request->input('decision') === 'approve') {
            if ($req->action === 'update' && $req->payload) {
                $req->customer->update($req->payload);
            } elseif ($req->action === 'delete') {
                if ($req->customer->quotations()->exists()) {
                    return back()->with('error', 'Cannot delete customer: has quotations.');
                }
                $req->customer->delete();
            }
            $req->status = 'approved';
        } else {
            $req->status = 'rejected';
        }
        $req->reviewed_by = $request->user()->id;
        $req->reviewed_at = now();
        $req->admin_note = $request->input('admin_note');
        $req->save();

        return back()->with('success', 'Request processed.');
    }

    public function decideQuotation(Request $request, QuotationEditRequest $req)
    {
        $request->validate(['decision' => 'required|in:approve,reject']);

        if ($req->status !== 'pending') {
            return back()->with('error', 'Already processed.');
        }

        if ($request->input('decision') === 'approve') {
            $req->quotation->update(['is_locked' => false]);
            $req->status = 'approved';
        } else {
            $req->status = 'rejected';
        }
        $req->reviewed_by = $request->user()->id;
        $req->reviewed_at = now();
        $req->save();

        return back()->with('success', 'Request processed.');
    }
}
