<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Blog extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'description', 'image', 'created_by', 'user_id'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if (!$model->slug) {
                $model->slug = Str::slug($model->titre);
            }
        });
    }
}
