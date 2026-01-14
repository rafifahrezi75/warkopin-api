<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Cart extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'iduser',
        'idmenu',
        'jumlah',
        'cartharga',
        'hargajual'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'idmenu');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser');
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
