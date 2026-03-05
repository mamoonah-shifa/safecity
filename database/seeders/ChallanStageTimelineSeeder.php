<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChallanStageTimeline;

class ChallanStageTimelineSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'stage' => 'discounted fine',
                'timeline' => 'Within 14 days (on/before issue date +14 days)',
                'fine_amount' => 'Rs. 5000/-',
                'consequences' => '50% discount',
            ],
            [
                'stage' => 'normal fine',
                'timeline' => 'Issue date +14 days to issue date +21 days',
                'fine_amount' => 'Rs. 10000/-',
                'consequences' => '-',
            ],
            [
                'stage' => 'double fine',
                'timeline' => 'After issue date +21 days (beyond 21 days)',
                'fine_amount' => 'Rs. 20000/-',
                'consequences' => '-',
            ],
            [
                'stage' => 'after 3 month',
                'timeline' => 'From date of issuance',
                'fine_amount' => '-',
                'consequences' => 'Temporary suspension of driving license',
            ],
            [
                'stage' => 'after 6 month',
                'timeline' => 'From date of issuance',
                'fine_amount' => '-',
                'consequences' => 'CNIC digitally impounded (Sec. 116)',
            ],
        ];

        foreach ($data as $row) {
            ChallanStageTimeline::updateOrCreate(
                ['stage' => $row['stage']],
                $row
            );
        }
    }
}
