<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAccess;

class SiteLinkPolicy
{
    use AdminOnlyAccess;
}
