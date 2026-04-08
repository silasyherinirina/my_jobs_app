<?php

namespace App\Policies;

use App\Models\Employer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EmployerPolicy
{
   public function update(User $user, Employer $employer)
{
    return $user->id === $employer->user_id;
}

public function delete(User $user, Employer $employer)
{
    return $user->id === $employer->user_id;
}
}
