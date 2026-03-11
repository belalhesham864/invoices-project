<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\invoices;
use App\Charts\InvoiceBarChart;
use App\Charts\InvoicePieChart;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

  $count_all = invoices::count();
    $count_invoices1 = invoices::where('Value_Status', 1)->count();
    $count_invoices2 = invoices::where('Value_Status', 2)->count();
    $count_invoices3 = invoices::where('Value_Status', 3)->count();

    $nspainvoices2 = $count_all ? $count_invoices2 / $count_all * 100 : 0;
    $nspainvoices1 = $count_all ? $count_invoices1 / $count_all * 100 : 0;
    $nspainvoices3 = $count_all ? $count_invoices3 / $count_all * 100 : 0;

    $chartjs = new InvoiceBarChart($nspainvoices1, $nspainvoices2, $nspainvoices3);
    $chartjs_2 = new InvoicePieChart($nspainvoices1, $nspainvoices2, $nspainvoices3);

    return view('home', compact('chartjs','chartjs_2'));



    }}