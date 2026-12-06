<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseSplit;
use App\Models\Group;
use App\Models\GroupMember;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SplitBillController extends Controller
{
    public function index()
    {
        $groups = Group::with(['members', 'expenses.splits.member', 'expenses.paidBy'])->latest()->get();
        return view('index', compact('groups'));
    }

    public function storeGroup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'event_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Group::create($request->only('name', 'event_date', 'notes'));
        return back()->with('success', 'Grup patungan berhasil dibuat.');
    }

    public function storeMember(Request $request, Group $group)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        GroupMember::create([
            'group_id' => $group->id,
            'name' => $request->name,
        ]);

        return back()->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function storeExpense(Request $request, Group $group)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:1',
            'extra_fee' => 'nullable|numeric|min:0',
            'paid_by_id' => 'required|exists:group_members,id',
            'member_ids' => 'required|array|min:1',
            'member_ids.*' => 'exists:group_members,id',
        ]);

        $extraFee = $request->extra_fee ?? 0;
        $total = $request->amount + $extraFee;
        $sharePerPerson = round($total / count($request->member_ids), 2);

        $expense = Expense::create([
            'group_id' => $group->id,
            'paid_by_id' => $request->paid_by_id,
            'title' => $request->title,
            'amount' => $request->amount,
            'extra_fee' => $extraFee,
        ]);

        foreach ($request->member_ids as $memberId) {
            ExpenseSplit::create([
                'expense_id' => $expense->id,
                'member_id' => $memberId,
                'share_amount' => $sharePerPerson,
                'is_paid' => $memberId == $request->paid_by_id ? true : false,
            ]);
        }

        return back()->with('success', 'Tagihan ditambahkan dan dibagi otomatis.');
    }

    public function togglePaid(ExpenseSplit $split)
    {
        $split->update(['is_paid' => !$split->is_paid]);
        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    public function downloadPdf(Group $group)
    {
        $group->load(['members', 'expenses.splits.member', 'expenses.paidBy']);

        $pdf = Pdf::loadView('pdf', compact('group'));
        return $pdf->download('rekap-split-bill-' . $group->id . '.pdf');
    }
}