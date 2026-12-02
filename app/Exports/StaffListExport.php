<?php

namespace App\Exports;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class StaffListExport extends StringValueBinder implements FromQuery, WithHeadings, WithCustomValueBinder, ShouldAutoSize
{
    public function query(): Builder
    {
        return Staff::query()
            ->select('staff_id', 'full_name')
            ->orderBy('full_name')
            ->orderBy('staff_id');
    }

    public function headings(): array
    {
        return ['Staff ID', 'Staff Name'];
    }
}
