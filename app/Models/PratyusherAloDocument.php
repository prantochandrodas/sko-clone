<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PratyusherAloDocument extends Model
{
    protected $fillable = ['title', 'publish_date', 'file_path', 'file_size', 'is_active'];

    protected function casts(): array
    {
        return [
            'publish_date' => 'date',
            'file_size' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function displayTitle(): string
    {
        return $this->title ?: ui('প্রত্যুষের আলো');
    }

    public function sizeLabel(): string
    {
        return $this->file_size >= 1048576
            ? system_number($this->file_size / 1048576, 1).' MB'
            : system_number(max(1, (int) round($this->file_size / 1024))).' KB';
    }
}
