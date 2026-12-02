<?php
namespace App\Http\Controllers;
use App\Models\{Account,JournalEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class JournalController extends Controller {
 public function index(Request $r){$q=JournalEntry::with('lines.account')->where('business_name',auth()->user()->business_name)->when($r->from,fn($q)=>$q->whereDate('transaction_date','>=',$r->from))->when($r->to,fn($q)=>$q->whereDate('transaction_date','<=',$r->to))->when($r->search,fn($q)=>$q->where('description','like','%'.$r->search.'%'))->latest('transaction_date');$entries=$q->paginate(15)->withQueryString();return view('journals.index',compact('entries'));}
 public function create(){ $accounts=Account::where('business_name',auth()->user()->business_name)->where('is_active',true)->orderBy('code')->get();return view('journals.create',compact('accounts')); }
 public function store(Request $r){
  $d=$r->validate(['transaction_date'=>'required|date','description'=>'required|string|max:255','lines'=>'required|array|min:2','lines.*.account_id'=>['required','exists:accounts,id',function($attribute,$value,$fail){if(!\App\Models\Account::where('id',$value)->where('business_name',auth()->user()->business_name)->exists())$fail('Akun tidak ditemukan pada bisnis ini.');}],'lines.*.debit'=>'nullable|integer|min:0','lines.*.credit'=>'nullable|integer|min:0']);
  $lines=collect($d['lines'])->filter(fn($l)=>(int)($l['debit']??0)>0||(int)($l['credit']??0)>0);
  if($lines->count()<2)throw ValidationException::withMessages(['lines'=>'Minimal dua baris transaksi harus diisi.']);
  foreach($lines as $l){if(((int)($l['debit']??0)>0)===((int)($l['credit']??0)>0))throw ValidationException::withMessages(['lines'=>'Setiap baris hanya boleh memiliki debit atau kredit.']);}
  $debit=$lines->sum(fn($l)=>(int)($l['debit']??0));$credit=$lines->sum(fn($l)=>(int)($l['credit']??0));
  if($debit<=0||$debit!==$credit)throw ValidationException::withMessages(['lines'=>'Jurnal tidak seimbang. Total debit dan kredit harus sama dan lebih dari nol.']);
  DB::transaction(function()use($d,$lines){$entry=JournalEntry::create(['entry_number'=>'JR-'.now()->format('YmdHis').'-'.random_int(100,999),'transaction_date'=>$d['transaction_date'],'description'=>$d['description'],'user_id'=>auth()->id(),'business_name'=>auth()->user()->business_name]);foreach($lines as $l){$entry->lines()->create(['account_id'=>$l['account_id'],'debit'=>(int)($l['debit']??0),'credit'=>(int)($l['credit']??0),'user_id'=>auth()->id()]);}});
  return redirect()->route('journals.index')->with('success','Jurnal berhasil disimpan dan seimbang.');
 }
 public function destroy(JournalEntry $journal){abort_unless($journal->user_id===auth()->id(),403);$journal->delete();return back()->with('success','Jurnal berhasil dihapus.');}
}
