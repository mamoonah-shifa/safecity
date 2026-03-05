<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateCSOUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posting = DB::table('lookup_postings')
            ->inRandomOrder()
            ->first();

        $unit = DB::table('lookup_units')
            ->inRandomOrder()
            ->first();

        $shift = DB::table('lookup_shifts')
            ->inRandomOrder()
            ->first();

        if (!$posting || !$unit || !$shift) {
            $this->command->error('No data in any of the tables: lookup_postings, lookup_units, or lookup_shifts. Please seed these tables first.');
            return;
        }

        $updated = DB::table('users')
            ->where('username', 'cso-2/1@safecity.com')
            ->update([
                'shift_id'          => $shift->id,
                'posting_id'        => $posting->id,
                'posting_id_name'   => $posting->name,
                'unit_id'           => $unit->id,
                'unit_id_name'      => $unit->name,
                'shift_start_time'  => $shift->shift_start_time,
                'shift_end_time'    => $shift->shift_end_time,
                'updated_at'        => now(),
            ]);

        if ($updated) {
            $this->command->info("User 'cso-2/1@safecity.com' successfully updated!");
            $this->command->info("Assigned values:");
            $this->command->info("  Shift ID: {$shift->id}");
            $this->command->info("  Shift Start: {$shift->shift_start_time}");
            $this->command->info("  Shift End:   {$shift->shift_end_time}");
            $this->command->info("  Posting:     {$posting->name} (ID: {$posting->id})");
            $this->command->info("  Unit:        {$unit->name} (ID: {$unit->id})");
        } else {
            $this->command->error("User 'cso-2/1@safecity.com' no found.");
        }
    }
}
