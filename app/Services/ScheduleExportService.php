<?php

namespace App\Services;

use App\Exports\ScheduleExport;
use App\Models\Schedule;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScheduleExportService
{
    /**
     * Download schedule as Excel (.xlsx) file
     */
    public function exportExcel(Schedule $schedule): BinaryFileResponse
    {
        $filename = 'workflow_schedule_' . $schedule->start_date->format('Y_m_d') . '.xlsx';
        return Excel::download(new ScheduleExport($schedule), $filename, \Maatwebsite\Excel\Excel::XLSX);
    }

    /**
     * Download schedule as CSV (.csv) file
     */
    public function exportCsv(Schedule $schedule): StreamedResponse|BinaryFileResponse
    {
        $filename = 'workflow_schedule_' . $schedule->start_date->format('Y_m_d') . '.csv';
        return Excel::download(new ScheduleExport($schedule), $filename, \Maatwebsite\Excel\Excel::CSV);
    }
}
