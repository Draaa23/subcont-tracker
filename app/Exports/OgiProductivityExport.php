<?php

namespace App\Exports;

use App\Exports\Sheets\OgiGeneralSheet;
use App\Exports\Sheets\OgiDailySheet;
use App\Exports\Sheets\OgiDetailSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class OgiProductivityExport implements WithMultipleSheets
{
    protected $data;
    protected $type;

    public function __construct($data, $type = 'all')
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function sheets(): array
    {
        $sheets = [];

        if ($this->type === 'all' || $this->type === 'general') {
            $sheets[] = new OgiGeneralSheet($this->data['general']);
        }

        if ($this->type === 'all' || $this->type === 'harian') {
            $sheets[] = new OgiDailySheet($this->data['harian']);
        }

        if ($this->type === 'all' || $this->type === 'detail') {
            $sheets[] = new OgiDetailSheet($this->data['realProductivity']);
        }

        return $sheets;
    }
}