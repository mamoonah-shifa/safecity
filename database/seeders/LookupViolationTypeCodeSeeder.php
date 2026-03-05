<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LookupViolationTypeCodeSeeder extends Seeder
{
    public function run(): void
    {
        $codes = [
            // AVLC
            'CRO Listing'                     => 'CRO_LISTING',
            'Stolen'                          => 'STOLEN',
            'Snatched'                        => 'SNATCHED',
            'Burnt'                           => 'BURNT',
            'Wanted'                          => 'WANTED',

            // Excise
            'Excise'                          => 'EXCISE',
            'Made Mismatched'                 => 'MADE_MISMATCHED',
            'Color Mismatched'                => 'COLOR_MISMATCHED',
            'Type Mismatched'                 => 'TYPE_MISMATCHED',

            // ANPR / Arming
            'Government Arming'               => 'GOVERNMENT_ARMING',
            'General Arming'                  => 'GENERAL_ARMING',

            // Unknown / Misc
            'Undetected/Mismatch Plate'       => 'NUM_PLATE_MISMATCHED',
            'Violation Not Registered AFR'    => 'NOT_REGISTERED_AFR',
            'Violation Not Registered APL'    => 'NOT_REGISTERED_APL',
            'Violation Unknown'               => 'VIOLATION_UNKNOWN',
            'AFR/APL'                         => 'AFR_APL',
            'Without Numplate'                => 'WITHOUT_NUMPLATE',
            'Not in DB (Provincial Mismatch)' => 'NOT_IN_DB_PROVINCIAL',

            // CTD
            'CTD Redbook'                     => 'CTD_REDBOOK',
            'CTD Blackbook'                   => 'CTD_BLACKBOOK',
            'CTD Graybook'                    => 'CTD_GRAYBOOK',

            // FR / Other Listings
            'Social Media'                    => 'SOCIAL_MEDIA',
            'Baclochistan CTD'                => 'BALOCHISTAN_CTD',
            'CRO 17-1-25'                     => 'CRO_17_1_25',
            'ACLC listing'                    => 'ACLC_LISTING',
        ];

        foreach ($codes as $name => $code) {
            DB::table('lookup_violation_types')
                ->where('name', $name)
                ->update(['code' => $code]);
        }
    }
}
