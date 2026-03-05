<?php

namespace App\Services;

use App\Models\LookupViolationType;
use Illuminate\Support\Facades\Log;

class ViolationResolver
{
    protected array $cache = [];

    public function resolve(string $code): ?int
    {
        if (!isset($this->cache[$code])) {

            Log::info('[ViolationResolver] Cache miss, resolving code', [
                'code' => $code
            ]);

            $id = LookupViolationType::where('code', $code)->value('id');
            Log::info('[ViolationResolver] Resolved code to ID', [
                'code' => $code,
                'id' => $id
            ]);
            if (!$id) {
                Log::warning('[ViolationResolver] Violation code not found in DB', [
                    'code' => $code
                ]);
            }

            $this->cache[$code] = $id;
        }

        return $this->cache[$code];
    }

    public function resolveMany(array $codes): array
    {
        $codes = array_values(array_unique($codes));

        $missingCodes = array_diff($codes, array_keys($this->cache));

        if (!empty($missingCodes)) {

            Log::info('[ViolationResolver] Bulk resolving violation codes', [
                'codes' => array_values($missingCodes),
                'count' => count($missingCodes)
            ]);

            $rows = LookupViolationType::whereIn('code', $missingCodes)
                ->get(['code', 'id']);

            foreach ($rows as $row) {
                $this->cache[$row->code] = $row->id;
            }

            // detect unknown codes
            $resolvedCodes = $rows->pluck('code')->toArray();
            $notFound = array_diff($missingCodes, $resolvedCodes);

            if (!empty($notFound)) {
                Log::warning('[ViolationResolver] Some violation codes not found in DB', [
                    'codes' => array_values($notFound)
                ]);

                // cache them as null to avoid repeated DB hits
                foreach ($notFound as $code) {
                    $this->cache[$code] = null;
                }
            }
        }

        return array_values(
            array_filter(
                array_map(fn($code) => $this->cache[$code] ?? null, $codes)
            )
        );
    }
}
