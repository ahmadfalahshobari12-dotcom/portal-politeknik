<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAccess;

class PagePolicy
{
    use AdminOnlyAccess;
}
