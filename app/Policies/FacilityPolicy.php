<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAccess;

class FacilityPolicy
{
    use AdminOnlyAccess;
}
