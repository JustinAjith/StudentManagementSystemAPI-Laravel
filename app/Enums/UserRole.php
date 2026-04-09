<?php
namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'Admin';
    case CLARK = 'Clark';
    case TEACHER = 'Teacher';
    case STUDENT = 'Student';
}
