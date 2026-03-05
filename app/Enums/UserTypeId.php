<?php

namespace App\Enums;

interface UserTypeId
{
    const ADMIN = 1;
    const PATROLING_OFFICER = 2;
    const OPERATOR = 3;
    const ADMIN_VIEW_ONLY = 4;
    const SUPER_ADMIN = 5;
    const CITIZEN_PORTAL_APP_USER = 6;
    const CITIZEN_PORTAL_GUEST_USER = 7;
    const CITIZEN_PORTAL_SUPER_ADMIN = 8;
    const CITIZEN_PORTAL_ADMIN = 9;
    const CITIZEN_PORTAL_OPERATOR = 10;
    const CITIZEN_PORTAL_ADMIN_VIEW_ONLY = 11;
    const CAD_USER = 12;
}
