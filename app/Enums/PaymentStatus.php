<?php

namespace App\Enums;

interface PaymentStatus
{
    const PAID = 'Paid';
    const UNPAID = 'Unpaid';
    const PARTIALLY_PAID = 'Partially Paid';
}
