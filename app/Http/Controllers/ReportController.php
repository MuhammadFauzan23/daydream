<?php
namespace App\Http\Controllers;
use App\Models\{Account,JournalLine};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ReportController extends Controller {
 private function base(Request $r){return JournalLine::with(['account','entry'])->whereHas('entry',fn($q)=>$q->where('business_name',auth()->user()->business_name)->whereBetween('transaction_date',[$r->input('from',now()->startOfMonth()->toDateString()),$r->input('to',now()->endOfMonth()->toDateString())]));}
 public function ledger(Request $r){$lines=$this->base($r)->when($r->account_id,fn($q)=>$q->where('account_id',$r->account_id))->orderBy('journal_entry_id')->get();$accounts=Account::where('business_name',auth()->user()->business_name)->orderBy('code')->get();return view('reports.ledger',compact('lines','accounts'));}
 public function trialBalance(Request $r){$lines=$this->base($r)->get()->groupBy('account_id');$accounts=Account::where('business_name',auth()->user()->business_name)->orderBy('code')->get();$rows=$accounts->map(function($a)use($lines){$items=$lines->get($a->id,collect());$d=$items->sum('debit');$c=$items->sum('credit');$net=$a->normal_balance==='Debit'?$d-$c:$c-$d;return (object)['account'=>$a,'debit'=>max($net,0),'credit'=>max(-$net,0)];})->filter(fn($x)=>$x->debit||$x->credit);return view('reports.trial-balance',compact('rows'));}
 public function incomeStatement(Request $r){$lines=$this->base($r)->get()->groupBy(fn($l)=>$l->account->type);$revenue=$lines->get('Revenue',collect())->sum(fn($l)=>$l->credit-$l->debit);$expense=$lines->get('Expense',collect())->sum(fn($l)=>$l->debit-$l->credit);return view('reports.income',compact('revenue','expense'));}
 public function export(Request $r){$lines=$this->base($r)->orderBy('journal_entry_id')->get();$filename='daydream-jurnal-'.now()->format('Ymd').'.csv';$callback=function()use($lines){$out=fopen('php://output','w');fputcsv($out,['Tanggal','No Jurnal','Keterangan','Kode Akun','Nama Akun','Debit','Kredit']);foreach($lines as $l)fputcsv($out,[$l->entry->transaction_date->format('Y-m-d'),$l->entry->entry_number,$l->entry->description,$l->account->code,$l->account->name,$l->debit,$l->credit]);fclose($out);};return response()->streamDownload($callback,$filename,['Content-Type'=>'text/csv']);}
}
