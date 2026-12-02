<?php

namespace App\Services\ApplicationExport;

use App\Services\ApplicationExport\Contracts\ApplicationExporterInterface;
use App\Services\ApplicationExport\Exporters\ExcelApplicationExporter;
use InvalidArgumentException;

class ApplicationExportManager
{
    /** @var array<string, class-string<ApplicationExporterInterface>> */
    private array $drivers = [
        'xlsx' => ExcelApplicationExporter::class,
        // Sau này chỉ cần đăng ký thêm 1 dòng tại đây:
        // 'pdf'  => PdfApplicationExporter::class,
        // 'docx' => DocxApplicationExporter::class,
    ];

    public function driver(string $format): ApplicationExporterInterface
    {
        $class = $this->drivers[strtolower($format)] ?? null;

        if (!$class) {
            throw new InvalidArgumentException("Định dạng xuất [{$format}] chưa được hỗ trợ.");
        }

        return app($class);
    }

    /** @return string[] */
    public function supportedFormats(): array
    {
        return array_keys($this->drivers);
    }
}