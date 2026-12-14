<?php

namespace App\Enums;

enum StatusVerifikasi: string
{
    case PENDING = 'PENDING';
    case DISETUJUI = 'DISETUJUI';
    case REVISI = 'REVISI';
}