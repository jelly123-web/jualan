<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TransactionsReportExport implements FromView
{
    public function __construct(
        protected array $report
    ) {
    }

    public function view(): View
    {
        return view('reports.excel', $this->report);
    }
}
