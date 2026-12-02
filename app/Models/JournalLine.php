<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JournalLine extends Model {
 protected $fillable=['journal_entry_id','account_id','debit','credit','user_id'];
 protected $casts=['debit'=>'integer','credit'=>'integer'];
 public function account(){return $this->belongsTo(Account::class);}
 public function entry(){return $this->belongsTo(JournalEntry::class,'journal_entry_id');}
}
