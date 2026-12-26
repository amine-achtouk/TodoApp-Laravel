<?php

namespace App\Models;

use App\Enums\TodoPriority;
use App\Enums\TodoStatus;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'status', 'priority', 'due_date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected function casts(): array
    {
        return [
            'status'   => TodoStatus::class,
            'priority' => TodoPriority::class,
            'due_date' => 'date',
        ];
    }
}
