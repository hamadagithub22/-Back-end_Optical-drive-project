<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use App\models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Drive extends Model
{
    use HasFactory;
    protected $table ="drives";
    protected $fillable = [
        'title',
        'description',
        'file_name',
        'file_type',
        'status',
        'user_id'
    ];
    public function user(){
        return $this->belongsTo(user::class);
    }

}
