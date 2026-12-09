<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fear extends Model
{
    protected $fillable = [
        'goal_id',
        'fear',
        'category',
        'priority'
    ];

    public function scopeDetails($query){
        return $query->select(['id', 'goal_id', 'fear', 'category', 'priority']);
    }

    public function goal()
    {
        return $this->belongsTo(Goals::class, 'goal_id');
    }

    public function store($data){
        return self::create($data);
    }

    public function getFears($goal_id){
        return $this->where('goal_id', $goal_id)->Details()->orderBy('id')->get();
    }

    public function removeDetail($id){
        return $this->whereHas('goal', fn($q) => $q->where('user_id', auth()->id()))->find($id)?->delete();
    }
}
