<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class InvoiceBarChart extends Chart
{
    public function __construct($nspainvoices1, $nspainvoices2, $nspainvoices3)
    {
        parent::__construct();

        $this->labels(['الفواتير الغير المدفوعة', 'الفواتير المدفوعة', 'الفواتير المدفوعة جزئيا']);

        $this->dataset('الفواتير الغير المدفوعة','bar', [$nspainvoices2])
             ->backgroundColor(['#ec5858']);

        $this->dataset('الفواتير المدفوعة','bar', [$nspainvoices1])
             ->backgroundColor(['#81b214']);

        $this->dataset('الفواتير المدفوعة جزئيا','bar', [$nspainvoices3])
             ->backgroundColor(['#ff9642']);
    }
}