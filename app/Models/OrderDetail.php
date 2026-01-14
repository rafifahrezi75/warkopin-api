<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class OrderDetail extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'idorder',
        'idmenu',
        'jumlah',
        'hargapenjualan'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'idmenu');
    }

    /**
     * image
     *
     * @return Attribute
     */
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($image) => asset('/storage/fotos/' . $image),
        );
    }
}
