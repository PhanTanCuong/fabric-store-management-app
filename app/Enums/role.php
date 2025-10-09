<?php

namespace App\Enums;

enum Role: string
{
    // Khách hàng
    case Customer = 'customer';

    // Nhân viên bán hàng
    case SalesStaff = 'sales staff';

    // Nhân viên kho
    case WarehouseStaff = 'warehouse staff';

    // Quản trị viên
    case Admin = 'admin';
}