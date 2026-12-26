<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Faq extends Model
{
    protected $fillable = ['question', 'answer', 'show_on_home', 'is_active', 'sort'];

    protected function casts(): array
    {
        return ['show_on_home' => 'boolean', 'is_active' => 'boolean'];
    }

    public function answerHtml(): string
    {
        return Str::markdown($this->answer, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }
}
