<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbAds extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

     

    public function fbmessages(){
        return $this->hasMany(FbMessage::class,'fbads_id');
    }
}
