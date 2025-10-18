<?php

namespace App\Exports;

use App\Models\Todo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class TodosExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $filters;
    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Todo::query();

        if (!empty($this->filters['title'])) $query->where('title', 'like', '%' . $this->filters['title'] . '%');
        if (!empty($this->filters['assignee'])) $query->whereIn('assignee', explode(',', $this->filters['assignee']));
        if (!empty($this->filters['status'])) $query->whereIn('status', explode(',', $this->filters['status']));
        if (!empty($this->filters['priority'])) $query->whereIn('priority', explode(',', $this->filters['priority']));
        if (!empty($this->filters['due_date_start'])) $query->where('due_date', '>=', $this->filters['due_date_start']);
        if (!empty($this->filters['due_date_end'])) $query->where('due_date', '<=', $this->filters['due_date_end']);
        if (isset($this->filters['time_tracked_min'])) $query->where('time_tracked', '>=', $this->filters['time_tracked_min']);
        if (isset($this->filters['time_tracked_max'])) $query->where('time_tracked', '<=', $this->filters['time_tracked_max']);

        return $query->get();
    }

    public function headings(): array
    {
        return ['Title', 'Assignee', 'Due Date', 'Time Tracked', 'Status', 'Priority'];
    }

    public function map($todo): array
    {
        return [
            $todo->title,
            $todo->assignee,
            $todo->due_date->format('Y-m-d'),
            $todo->time_tracked,
            $todo->status,
            $todo->priority
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rowCount = $sheet->getHighestRow() + 1;
                $sheet->setCellValue("A$rowCount", "Total Todos");
                $sheet->setCellValue("D$rowCount", "=COUNT(D2:D" . ($rowCount - 1) . ")");
            }
        ];
    }
}
