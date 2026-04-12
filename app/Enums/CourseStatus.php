<?php
namespace App\Enums;

enum CourseStatus: string
{
    case PENDING = "Pending";
    case ACTIVE = "Active";
    case COMPLETE = "Complete";
}