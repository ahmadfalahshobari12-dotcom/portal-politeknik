<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAccess;

class HeroSlidePolicy
{
    use AdminOnlyAccess;
}
