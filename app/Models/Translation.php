<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['keyword', 'group', 'bn', 'en'])]
class Translation extends Model {}
