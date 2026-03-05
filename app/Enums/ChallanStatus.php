<?php

namespace App\Enums;

interface ChallanStatus
{
    // const ISSUED = 'Issued';
    // const GENERATED = 'Generated';
    // const ROLLBACK = 'RollBack';
    const NOT_ISSUED = 'Not Issued';
    const ISSUED = 'Issued';
    const HOLD = 'Hold';
    const CANCELED = 'Canceled';
}
