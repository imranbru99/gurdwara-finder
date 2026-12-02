<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GurdwaraCard extends Model
{
    protected $table = 'gurdwara_cards';

    protected $fillable = ['gurdwara_name', 'city_name', 'diwan_time', 'langar_daily', 'checked_on', 'visited', 'note'];

    protected $casts = ['langar_daily' => 'boolean', 'checked_on' => 'date', 'visited' => 'boolean'];
}
