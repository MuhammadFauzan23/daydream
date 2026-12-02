<?php
namespace App\Http\Controllers;
use App\Models\{Account,JournalEntry,JournalLine,User};
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller {
 public function index(){
  $uid=auth()->id(); $business=auth()->user()->business_name; $entries=JournalEntry::where('business_name',$business);
  $month=JournalLine::whereHas('entry',fn($q)=>$q->where('business_name',$business)->whereMonth('transaction_date',now()->month)->whereYear('transaction_date',now()->year));
  $income=(clone $month)->whereHas('account',fn($q)=>$q->where('type','Revenue'))->sum('credit')-(clone $month)->whereHas('account',fn($q)=>$q->where('type','Revenue'))->sum('debit');
  $expense=(clone $month)->whereHas('account',fn($q)=>$q->where('type','Expense'))->sum('debit')-(clone $month)->whereHas('account',fn($q)=>$q->where('type','Expense'))->sum('credit');
  $recent=$entries->with('lines.account')->latest('transaction_date')->take(7)->get();
  $chart=JournalLine::selectRaw('MONTH(journal_entries.transaction_date) as month, SUM(journal_lines.debit) as debit, SUM(journal_lines.credit) as credit')->join('journal_entries','journal_entries.id','=','journal_lines.journal_entry_id')->where('journal_entries.business_name',$business)->whereYear('journal_entries.transaction_date',now()->year)->groupByRaw('MONTH(journal_entries.transaction_date)')->orderBy('month')->get();
  return view('dashboard',compact('recent','income','expense','chart'));
 }
}
