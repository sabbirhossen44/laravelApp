<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\Fluent\Concerns\Has;
use League\CommonMark\Extension\CommonMark\Node\Inline\Strong;

class Media extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function srcUrl(){
        $image = asset('assets/default.jpg');

        if(Storage::exists($this->src)){
            $image = Storage::url($this->src);
        }

        return Attribute::make(
            get: fn() => $image,
        );
    }

}
