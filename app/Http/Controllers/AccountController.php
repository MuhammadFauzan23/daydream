<?php
namespace App\Http\Controllers;
use App\Models\Account;
use Illuminate\Http\Request;
class AccountController extends Controller {
 public function index(){ $accounts=Account::where('business_name',auth()->user()->business_name)->orderBy('code')->paginate(15); return view('accounts.index',compact('accounts')); }
 public function create(){return view('accounts.form',['account'=>new Account]);}
 public function store(Request $r){$d=$this->validateData($r);$d['user_id']=auth()->id();$d['business_name']=auth()->user()->business_name;Account::create($d);return redirect()->route('accounts.index')->with('success','Akun berhasil ditambahkan.');}
 public function edit(Account $account){$this->authorizeAccount($account);return view('accounts.form',compact('account'));}
 public function update(Request $r,Account $account){$this->authorizeAccount($account);$d=$this->validateData($r,$account->id);$account->update($d);return redirect()->route('accounts.index')->with('success','Akun diperbarui.');}
 public function destroy(Account $account){$this->authorizeAccount($account);if($account->lines()->exists())return back()->with('error','Akun sudah digunakan dalam jurnal dan tidak dapat dihapus.');$account->delete();return back()->with('success','Akun dihapus.');}
 private function authorizeAccount($a){abort_unless($a->business_name===auth()->user()->business_name && $a->user_id===auth()->id(),403);}
 private function validateData($r,$id=null){return $r->validate(['code'=>'required|string|max:20|unique:accounts,code,'.$id,'name'=>'required|string|max:120','type'=>'required|in:Asset,Liability,Equity,Revenue,Expense','normal_balance'=>'required|in:Debit,Credit','description'=>'nullable|string|max:255']);}
}
