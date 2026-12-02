<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller {
 public function index(){ $users=User::where('business_name',auth()->user()->business_name)->where('id','!=',auth()->id())->orderBy('name')->paginate(15);return view('users.index',compact('users')); }
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:100','username'=>'required|string|max:50|unique:users','password'=>'required|string|min:8','role'=>'required|in:Pemilik,Karyawan,Developer','salary'=>'nullable|integer|min:0']);$d['password']=Hash::make($d['password']);$d['business_name']=auth()->user()->business_name;User::create($d);return back()->with('success','Pengguna berhasil ditambahkan.');}
 public function updateProfile(Request $r){$d=$r->validate(['name'=>'required|string|max:100','username'=>'required|string|max:50|unique:users,username,'.auth()->id(),'email'=>'nullable|email|unique:users,email,'.auth()->id(),'business_name'=>'nullable|string|max:150','phone'=>'nullable|string|max:30','password'=>'nullable|string|min:8|confirmed']);if(empty($d['password']))unset($d['password']);auth()->user()->update($d);return back()->with('success','Profil berhasil diperbarui.');}
 public function destroy(User $user){abort_unless(auth()->user()->role==='Developer'||auth()->user()->role==='Pemilik',403);abort_if($user->id===auth()->id(),422);$user->delete();return back()->with('success','Pengguna dihapus.');}
}
