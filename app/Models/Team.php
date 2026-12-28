<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name', 'slug', 'designation', 'image', 'email', 'phone', 'location', 'working_hours',
        'facebook', 'instagram', 'linkedin', 'dribbble', 'about', 'expertise', 'skills', 'sort_order', 'status',
    ];

    public function scopeVisible($query)
    {
        return $query->where('status', 1)->orderBy('sort_order')->orderBy('id');
    }

    // Protiti line: "Skill name: 85"
    public function skillList(): array
    {
        preg_match_all('/^\s*(.+?)\s*:\s*(\d{1,3})\s*%?\s*$/m', (string) $this->skills, $m, PREG_SET_ORDER);

        return array_map(fn ($row) => ['name' => $row[1], 'percent' => min(100, (int) $row[2])], $m);
    }

    public function socialLinks(): array
    {
        return array_filter([
            'facebook-f' => $this->facebook,
            'instagram' => $this->instagram,
            'linkedin-in' => $this->linkedin,
            'dribbble' => $this->dribbble,
        ]);
    }
}
