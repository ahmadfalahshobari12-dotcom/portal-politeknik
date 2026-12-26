<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAccess;

class StudyProgramPolicy
{
    use AdminOnlyAccess;
}
