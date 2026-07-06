<?php

namespace App\Enums;

enum ContactStatus: string
{
    case Pending = 'pending';
    case Read = 'read';
    case Replied = 'replied';
    case Archived = 'archived';
}
