<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Journal;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GeneralLedgerController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'journal');
        $accounts = Account::orderBy('code')->get();
        $journals = Journal::with('entries.account')->latest('date')->latest('id')->get();
        
        // Data for Ledger tab
        $accountId = $request->account_id;
        $ledgerEntries = [];
        $selectedAccount = null;
        $initialBalance = 0;
        if ($accountId) {
            $selectedAccount = Account::findOrFail($accountId);
            $initialBalance = $selectedAccount->initial_balance;
            $ledgerEntries = JournalEntry::where('account_id', $accountId)
                ->with('journal')
                ->join('journals', 'journal_entries.journal_id', '=', 'journals.id')
                ->orderBy('journals.date')
                ->orderBy('journals.id')
                ->select('journal_entries.*')
                ->get();
        }

        // Data for Trial Balance tab
        $trialBalanceData = Account::with('entries')->orderBy('code')->get()->map(function ($account) {
            $debitSum = $account->entries->sum('debit');
            $creditSum = $account->entries->sum('credit');
            $balance = in_array($account->category, ['Asset', 'Expense']) 
                ? $account->initial_balance + $debitSum - $creditSum 
                : $account->initial_balance + $creditSum - $debitSum;

            return [
                'code' => $account->code,
                'name' => $account->name,
                'category' => $account->category,
                'debit' => in_array($account->category, ['Asset', 'Expense']) ? ($balance > 0 ? $balance : 0) : ($balance < 0 ? abs($balance) : 0),
                'credit' => !in_array($account->category, ['Asset', 'Expense']) ? ($balance > 0 ? $balance : 0) : ($balance < 0 ? abs($balance) : 0),
            ];
        });

        return view('finance.ledger.main', compact(
            'tab', 'accounts', 'journals', 'ledgerEntries', 
            'selectedAccount', 'initialBalance', 'trialBalanceData'
        ));
    }

    public function storeJournal(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string',
            'entries' => 'required|array|min:2',
            'entries.*.account_id' => 'required|exists:accounts,id',
            'entries.*.debit' => 'required|numeric|min:0',
            'entries.*.credit' => 'required|numeric|min:0',
        ]);

        $totalDebit = collect($request->entries)->sum('debit');
        $totalCredit = collect($request->entries)->sum('credit');

        if (round($totalDebit, 2) != round($totalCredit, 2)) {
            return back()->with('error', 'Total Debit dan Credit harus seimbang (Balance).');
        }

        DB::transaction(function () use ($request) {
            $journal = Journal::create([
                'date' => $request->date,
                'description' => $request->description,
                'reference' => $request->reference,
            ]);

            foreach ($request->entries as $entry) {
                if ($entry['debit'] > 0 || $entry['credit'] > 0) {
                    JournalEntry::create([
                        'journal_id' => $journal->id,
                        'account_id' => $entry['account_id'],
                        'debit' => $entry['debit'],
                        'credit' => $entry['credit'],
                    ]);
                }
            }
        });

        return redirect()->route('ledger.index', ['tab' => 'journal'])->with('success', 'Jurnal berhasil disimpan.');
    }
}
