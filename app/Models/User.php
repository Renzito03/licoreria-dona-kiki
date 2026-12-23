<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Base;
class User extends Base { protected $guarded=[]; protected $hidden=['password','remember_token']; protected function casts(): array { return ['password'=>'hashed']; } }
