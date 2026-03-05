<?php
namespace App\Enums;
interface ViolationType
{
    const CRO_ARMING = 1;
    const EXCISE = 2;
    const NUM_PLATE_MISMATCHED = 3;
    const STOLEN = 4;
    const VEHICLE_MANUFACTURE_MISMATCHED = 5;
    const COLOR_MISMATCHED = 6;
    const SEAT_BELT = 7;
    const MOBILE_USE = 8;
    const GOVERNMENT_ARMING = 9;
    const ANPR_VEHICLE_TYPE_MISMATCHED = 10;
    const VEHICLE_SNATCHED = 11;
    const VEHICLE_BURNED = 12;
    const VEHICLE_WANTED = 13;
    const VIOLATION_NOT_REGISTERED_AFR = 14;
    const VIOLATION_NOT_REGISTERED_APL = 15;
    const VIOLATION_UNKNOWN = 16;
    // const FR_ARMING = 17;
    const VEHICLE_CTD_WANTED = 17;
    const AVLC_RECOVERED = 31;
    const OTHER_PROVINCE_NUM_PLATE = 32;
    const OVER_SPEEDING = 33;
    const JUMPING_RED_LIGHT = 21;
    const JUMPING_STOP_LIGHT = 22;
    const LANE_LINE_USAGE = 23;
    const WITHOUT_HELMET = 24;
    const WRONG_DIRECTION = 25;
    const BUS_LANE_DRIVING = 26;
    const SUDDEN_LANE_CHANGE = 27;
    const ILLEGAL_PARKING = 28;
    const CAD_ARMING = 29;
    const ANPR_VEHICLE_MODEL_MISMATCHED = 30;
    const VEHICLE_CTD_REDBOOK = 18;
    const VEHICLE_CTD_BLACKBOOK = 19;
    const VEHICLE_CTD_GRAYBOOK = 20;
}
