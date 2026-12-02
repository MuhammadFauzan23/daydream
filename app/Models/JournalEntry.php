<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JournalEntry extends Model {
 protected $fillable=['entry_number','transaction_date','description','user_id','business_name','status'];
 protected $casts=['transaction_date'=>'date'];
 public function lines(){return $this->hasMany(JournalLine::class);}
 public function user(){return $this->belongsTo(User::class);}
}
