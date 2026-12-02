<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Account extends Model {
 protected $fillable=['code','name','type','normal_balance','description','business_name','is_active','user_id'];
 protected $casts=['is_active'=>'boolean'];
 public function lines(){return $this->hasMany(JournalLine::class);}
}
