<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class InvoicePieChart extends Chart
{
    public function __construct($nspainvoices1, $nspainvoices2, $nspainvoices3)
    {
        parent::__construct();

        $this->labels(['الفواتير الغير المدفوعة', 'الفواتير المدفوعة','الفواتير المدفوعة جزئيا']);

        $this->dataset('الفواتير','pie', [$nspainvoices2, $nspainvoices1, $nspainvoices3])
             ->backgroundColor(['#ec5858', '#81b214','#ff9642']);
    }
}