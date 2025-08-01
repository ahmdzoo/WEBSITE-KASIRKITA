<?php

namespace App\Enums;

enum UserRoleEnum: string
{
    case Admin = 'admin';
    case Kasir = 'kasir';
    case Pelanggan = 'pelanggan';
    case Kurir = 'kurir';
    case Produksi = 'produksi';
    case Owner = 'owner';
}