<?php

namespace App\Services\ApplicationExport\DTO;

use App\Models\Application;
use Illuminate\Http\Request;

readonly class ExportFilterDTO
{
    /**
     * @param int      $companyId
     * @param int[]    $jobIds
     * @param int[]    $applicationIds
     * @param string[] $statuses
     * @param string   $format
     */
    public function __construct(
        public int $companyId,
        public array $jobIds = [],
        public array $applicationIds = [],
        public array $statuses = [],
        public string $format = 'xlsx',
    ) {}

    public static function fromRequest(Request $request, int $companyId): self
    {
        $validStatuses = array_keys(Application::STATUSES);

        return new self(
            companyId: $companyId,
            jobIds: array_values(array_unique(array_map('intval', (array) $request->input('job_ids', [])))),
            applicationIds: array_values(array_unique(array_map('intval', (array) $request->input('application_ids', [])))),
            statuses: array_values(array_intersect((array) $request->input('statuses', []), $validStatuses)),
            format: (string) $request->input('format', 'xlsx'),
        );
    }

    public function isByApplications(): bool
    {
        return $this->applicationIds !== [];
    }
}