<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonVi extends Model
{
    protected $table = 'donvi';

    protected $fillable = [
        'ten_don_vi',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(DonVi::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(DonVi::class, 'parent_id');
    }

    public function giangViens()
    {
        return $this->hasMany(GiangVien::class, 'donvi_id');
    }

    public function tenDayDu(): string
    {
        if ($this->parent) {
            return $this->parent->ten_don_vi . ' - ' . $this->ten_don_vi;
        }

        return $this->ten_don_vi;
    }
}
