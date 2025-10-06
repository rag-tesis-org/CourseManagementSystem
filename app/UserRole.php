<?php

namespace App;

enum UserRole:string
{
    case Admin = 'admin';
    case Teacher = 'teacher';
    case Student = 'student';
}
