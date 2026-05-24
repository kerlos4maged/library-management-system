<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class Book extends Model
{
    //
    protected $fillable = ['title','author'];

    public function users()
    {
        return $this->belongsToMany(User::class,'users_books');
    }

    #[Override]
    protected function casts()
    {
        return [
            'is_returned' => 'boolean',
        ];
    }
}
