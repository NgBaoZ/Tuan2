<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['title', 'content', 'ansa', 'ansb', 'ansc', 'ansd', 'ansright', /*...*/];

    public function getOptionsAttribute()
    {
        $options = [
            'A' => $this->ansa,
            'B' => $this->ansb,
            'C' => $this->ansc,
            
        ];
        if ($this->ansd) {
            $options['D'] = $this->ansd;
        }
        return array_filter($options);  // Bỏ option NULL
    }
}