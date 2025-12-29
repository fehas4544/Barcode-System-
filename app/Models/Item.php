<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $guarded = [];

    public function variants()
    {
        return $this->hasMany(ItemVariant::class);
    }

    public function customFields()
    {
        return $this->hasMany(ItemCustomField::class);
    }
}
