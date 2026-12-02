<?php

namespace App\Services\ApplicationExport\Exporters;

use App\Services\ApplicationExport\Contracts\ApplicationExporterInterface;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelApplicationExporter implements ApplicationExporterInterface
{
    private const HEADERS = [
        'Ảnh đại diện',
        'Họ và tên',
        'Trạng thái',
        'Quyền xem',
        'Email',
        'Số điện thoại',
        'Địa chỉ',
        'Giới tính',
        'Ngày sinh',
        'Số năm KN',
        'Học vấn',
        'Lương mong muốn',
        'Kỹ năng',
        'Chi tiết kinh nghiệm',
        'Chi tiết học vấn',
        'Thư giới thiệu',
        'Ghi chú nội bộ',
        'Ngày ứng tuyển',
    ];

    public function format(): string
    {
        return 'xlsx';
    }

    public function download(Collection $groups, string $baseFilename): Response
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0); // Xóa sheet trắng mặc định

        $usedSheetNames = [];

        foreach ($groups as $index => $group) {
            $job         = $group['job'];
            $canViewFull = $group['can_view_full'];
            $rows        = $group['rows'];

            $sheet = $spreadsheet->createSheet($index);
            $sheet->setTitle($this->makeSafeSheetTitle($job->tieu_de, $job->id, $usedSheetNames));

            $this->renderSheet($sheet, $job->tieu_de, $canViewFull, $rows);
        }

        if ($spreadsheet->getSheetCount() === 0) {
            $sheet = $spreadsheet->createSheet(0);
            $sheet->setTitle('Danh sach ung vien');
            $sheet->setCellValue('A1', 'Không có dữ liệu ứng viên phù hợp.');
        }

        $spreadsheet->setActiveSheetIndex(0);
        $filename = $baseFilename . '.xlsx';

        return new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    private function renderSheet(Worksheet $sheet, string $jobTitle, bool $canViewFull, Collection $rows): void
    {
        $lastCol = Coordinate::stringFromColumnIndex(count(self::HEADERS));

        // Dòng 1: Tiêu đề tin tuyển dụng
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->setCellValue('A1', 'TIN TUYỂN DỤNG: ' . $jobTitle);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('1E3A5F');
        $sheet->getRowDimension(1)->setRowHeight(26);

        // Dòng 2: Thông báo rõ trạng thái khóa/mở thông tin của sheet này
        $sheet->mergeCells("A2:{$lastCol}2");
        $notice = $canViewFull
            ? 'Trạng thái gói: ĐƯỢC XEM ĐẦY ĐỦ thông tin liên hệ ứng viên.'
            : 'Trạng thái gói: ĐÃ KHÓA LIÊN HỆ — Email, SĐT, địa chỉ chi tiết và thư giới thiệu đã được ẩn bằng dấu *.';
        $sheet->setCellValue('A2', $notice);
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'bold' => true, 'color' => ['rgb' => $canViewFull ? '1B5E20' : 'B71C1C']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $canViewFull ? 'E8F5E9' : 'FFEBEE']],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(22);

        // Dòng 4: Header bảng
        $headerRow = 4;
        foreach (self::HEADERS as $colIdx => $label) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $label);
        }

        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '3F51B5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(26);

        // Dòng 5 trở đi: Dữ liệu từng ứng viên
        $currentRow = 5;
        foreach ($rows as $row) {
            $sheet->getRowDimension($currentRow)->setRowHeight(52); // Đủ cao để chứa ảnh 44x44px

            // Cột A: Nhúng ảnh đại diện (hoặc ảnh mặc định)
            if (is_file($row['avatar_path'])) {
                $drawing = new Drawing();
                $drawing->setName($row['ho_ten']);
                $drawing->setPath($row['avatar_path']);
                $drawing->setHeight(44);
                $drawing->setWidth(44);
                $drawing->setCoordinates("A{$currentRow}");
                $drawing->setOffsetX(14);
                $drawing->setOffsetY(4);
                $drawing->setWorksheet($sheet);
            }

            $values = [
                $row['ho_ten'],
                $row['trang_thai'],
                $row['quyen_xem'],
                $row['email'],
                $row['phone'],
                $row['dia_chi'],
                $row['gioi_tinh'],
                $row['ngay_sinh'],
                $row['kinh_nghiem'],
                $row['hoc_van'],
                $row['luong_mong_muon'],
                $row['ky_nang'],
                $row['kinh_nghiem_ct'],
                $row['hoc_van_ct'],
                $row['thu_gioi_thieu'],
                $row['ghi_chu_noi_bo'],
                $row['ngay_ung_tuyen'],
            ];

            foreach ($values as $offset => $val) {
                $colLetter = Coordinate::stringFromColumnIndex($offset + 2);
                $sheet->setCellValue("{$colLetter}{$currentRow}", $val);
            }

            $currentRow++;
        }

        // Định dạng wrap text, viền và độ rộng cột
        $endRow = max($headerRow, $currentRow - 1);
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$endRow}")->applyFromArray([
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9DCE3']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $widths = [
            'A' => 12, 'B' => 24, 'C' => 16, 'D' => 18, 'E' => 26, 'F' => 16,
            'G' => 28, 'H' => 11, 'I' => 13, 'J' => 12, 'K' => 15, 'L' => 18,
            'M' => 26, 'N' => 36, 'O' => 32, 'P' => 34, 'Q' => 26, 'R' => 18,
        ];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $sheet->freezePane('C5'); // Cố định header và cột ảnh + tên khi cuộn
    }

    /** Tên sheet Excel tối đa 31 ký tự, cấm \ / ? * [ ] : và không được trùng nhau. */
    private function makeSafeSheetTitle(string $title, int $jobId, array &$usedNames): string
    {
        $clean = preg_replace('/[\\\\\/\?\*\[\]\:]/', '', $title) ?: "Tin {$jobId}";
        $base  = mb_substr(trim($clean), 0, 25);
        $name  = $base;
        $i     = 2;

        while (in_array(mb_strtolower($name), $usedNames, true)) {
            $suffix = " ({$i})";
            $name   = mb_substr($base, 0, 31 - mb_strlen($suffix)) . $suffix;
            $i++;
        }

        $usedNames[] = mb_strtolower($name);

        return $name;
    }
}