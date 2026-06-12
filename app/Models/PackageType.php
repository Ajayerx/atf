<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageType extends Model
{
    use HasFactory;
   
   protected $fillable = [ 'id', 'title'];

   protected $table = 'package_types';

}
