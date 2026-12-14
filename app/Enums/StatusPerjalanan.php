<?php

namespace App\Enums;

enum StatusPerjalanan: string
{
    case DRAFT = 'DRAFT';
    case BERJALAN = 'BERJALAN';
    case SELESAI = 'SELESAI';
}