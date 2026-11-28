<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    protected $fillable = [
        'name', 'nim', 'position', 'study_program', 'class_name',
        'description', 'about', 'tasks', 'hobby', 'motto', 'fun_fact', 'photo',
    ];

    /** URL foto: foto upload kalau ada, kalau tidak pakai placeholder lucu (SVG). */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return Storage::url($this->photo);
        }

        $colors = ['#fde2e8', '#e3effd', '#e5f5e9', '#fff1dc', '#ece5fa', '#e0f4f4'];
        $emojis = ['🐱', '🐰', '🐻', '🦊', '🐼', '🐣'];
        $i = max(0, (($this->id ?? 1) - 1)) % 6;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400">'
            . '<rect width="400" height="400" fill="' . $colors[$i] . '"/>'
            . '<text x="200" y="240" font-size="160" text-anchor="middle">' . $emojis[$i] . '</text></svg>';

        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
    }

    /** Tugas (satu baris = satu tugas) menjadi array. */
    public function getTaskListAttribute(): array
    {
        return preg_split('/\r\n|\r|\n/', (string) $this->tasks, -1, PREG_SPLIT_NO_EMPTY);
    }
}
