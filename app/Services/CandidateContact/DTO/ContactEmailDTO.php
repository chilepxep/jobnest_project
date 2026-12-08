<?php

namespace App\Services\CandidateContact\DTO;

readonly class ContactEmailDTO
{
    /**
     * @param array<int, array{disk: string, path: string, name: string, mime: string}> $attachments
     */
    public function __construct(
        public string $templateKey,
        public string $subject,
        public string $bodyHtml,
        public string $candidateName,
        public string $candidateEmail,
        public string $jobTitle,
        public string $companyName,
        public string $replyToEmail,
        public string $replyToName,
        public ?string $targetStatus = null,
        public array $attachments = [],
    ) {}
}