<?php

namespace App\Enums;

enum UserRoleEnum: string
{
    case ADMIN = 'admin';
    case PRESTATOR = 'prestator';
    case SIMPLE_USER = 'simple_user';
}
