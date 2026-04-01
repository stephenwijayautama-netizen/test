<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
   protected $fillable = [
    'customer_id',
    'Is_Available',
    'domain_name',
   ];
   public function customer()
   {
       return $this->belongsTo(Customer::class);
   }
}
