<?php

namespace App\Services\ApplicationExport\Contracts;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

interface ApplicationExporterInterface
{
    public function format(): string;

    /**
     * @param Collection<int, array{job: \App\Models\Job, can_view_full: bool, rows: Collection}> $groups
     */
    public function download(Collection $groups, string $baseFilename): Response;
}