<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable {
 use HasFactory, Notifiable;
 protected $table='users';
 protected $fillable=['name','username','email','password','business_name','role','salary','phone'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['password'=>'hashed','salary'=>'integer']; }
 public function journalLines(){ return $this->hasMany(JournalLine::class); }
}
