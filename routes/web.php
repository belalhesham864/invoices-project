<?php

use App\Exports\invoicesExport;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoicesAttachmentsController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\InvoicesDetailsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Report_usersController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SectionsController;
use App\Http\Controllers\UserController;
use App\Models\invoices;
use App\Models\invoices_details;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});
Route::get('/home', function () {
    return view('home'); 
})->name('home');


Route::get('/home',[HomeController::class,'index'])->name('index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::resource('invoices',InvoicesController::class);
Route::get(
    '/invoicesdetails/{file_name}/{invoice_number}',
    [InvoicesDetailsController::class, 'show']
)->name('invoicesdetails.show');
Route::get(
    '/invoicesdetailss/{file_name}/{invoice_number}',
    [InvoicesDetailsController::class, 'upload']
)->name('invoicesdetails.upload');
Route::resource('invoicesaatachment',InvoicesAttachmentsController::class);
Route::resource('sections',SectionsController::class);
Route::get('/invoicessdetailss/{id}',[InvoicesDetailsController::class,'index'])->name('invoicesdetails.index');
Route::put('/invoiccesdetailss/{id}',[InvoicesDetailsController::class,'update'])->name('invoicesdetails.update');
Route::get('/invoiccesdetailss',[InvoicesDetailsController::class,'paid'])->name('invoicesdetails.paid');
Route::get('/invoiccesdetails',[InvoicesDetailsController::class,'unpaid'])->name('invoicesdetails.unpaid');
Route::get('/invoiccesdetailsprints/{id}',[InvoicesDetailsController::class,'prints'])->name('invoicesdetails.prints');
Route::get('/invoicesdetailss',[InvoicesDetailsController::class,'partial'])->name('invoicesdetails.partial');
Route::delete('/archive/{id}',[InvoicesDetailsController::class,'destroy'])->name('invoicesdetails.destroy');
Route::delete('/deletee/{id}',[InvoicesDetailsController::class,'deletee'])->name('invoicesdetails.deletee');
Route::get('/archive',[InvoicesDetailsController::class,'archive'])->name('invoicesdetails.archive');
Route::post('/back/{id}',[InvoicesDetailsController::class,'back'])->name('invoicesdetails.back');
Route::resource('products',ProductsController::class);
Route::get('section/{id}',[InvoicesController::class,'getproducts']);
Route::get('/invoice', function() {
    return view('invoice');
});

Route::get('users/export/', [invoicesExport::class, 'export'])->name('excel');
Route::get('Reports', [ReportController::class, 'index'])->name('Reports.index');
Route::get('Reports_user', [Report_usersController::class, 'index'])->name('Reports_user.index');
Route::post('Reports_user', [Report_usersController::class, 'search'])->name('Reports_user.search');
Route::post('Reports', [ReportController::class, 'search'])->name('Reports.search');
Route::get('MarkAsReadAll',[InvoicesController::class,'MarkAsReadAll'])->name('MarkAsReadAll');
Route::group(['middleware'=>['auth']],function(){
    
Route::resource('roles',RoleController::class);
Route::resource('users',UserController::class);
    });
require __DIR__.'/auth.php';
