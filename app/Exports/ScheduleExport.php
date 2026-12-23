<?php

namespace App\Exports;

use App\Models\Schedule;
use App\Models\ScheduleDay;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected Schedule $schedule;

    public function __construct(Schedule $schedule)
    {
        $this->schedule = $schedule;
    }

    public function collection()
    {
        return $this->schedule->days()->with('shift')->orderBy('work_date', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'Date',
            'Day',
            'Shift',
            'Status',
            'Time In',
            'Time Out',
            'Break (Minutes)',
            'Net Working Hours',
            'Notes',
        ];
    }

    /**
     * @param ScheduleDay $day
     */
    public function map($day): array
    {
        $hours = round($day->working_minutes / 60, 2);

        return [
            $day->work_date->format('Y-m-d'),
            $day->day_name,
            $day->shift ? $day->shift->shift_name : ($day->isOff() ? '—' : 'Custom Shift'),
            $day->status,
            $day->time_in ? substr($day->time_in, 0, 5) : '—',
            $day->time_out ? substr($day->time_out, 0, 5) : '—',
            $day->break_minutes . ' min',
            $day->isOff() ? '0.00 hrs' : "{$hours} hrs ({$day->formatted_working_hours})",
            $day->notes ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF0B1120'],
                ],
            ],
        ];
    }
}
