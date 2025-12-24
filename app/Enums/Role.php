<?php

namespace App\Enums;

enum Role: string
{
  case OWNER = 'Owner';
  case ADMIN = 'Admin';
  case MEMBER = 'Member';
}
