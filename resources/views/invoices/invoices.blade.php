@extends('layouts.master')
@section('title')
قائمه الفواتير
@stop
@section('css')
<link href="{{URL::asset('assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <!--Internal   Notify -->
    <link href="{{ URL::asset('assets/plugins/notify/css/notifIt.css') }}" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">الفواتير</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ قائمه الفواتير</span>
						</div>
					</div>
					
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
  @if (session()->has('delete_invoice'))
        <script>
            window.onload = function() {
                notif({
                    msg: "تم حذف الفاتورة بنجاح",
                    type: "success"
                })
            }

        </script>
    @endif
  @if (session()->has('Status_Update'))
        <script>
            window.onload = function() {
                notif({
                    msg: "تم  تحديث حاله الفاتوره بنجاح",
                    type: "success"
                })
            }

        </script>
    @endif
  @if (session()->has('archive'))
        <script>
            window.onload = function() {
                notif({
                    msg: "تم   ارشفة الفاتوره بنجاح",
                    type: "warning"
                })
            }

        </script>
    @endif
  @if (session()->has('deletee'))
        <script>
            window.onload = function() {
                notif({
                    msg: "تم   حذف الفاتوره نهائيا",
                    type: "warning"
                })
            }

        </script>
    @endif
  @if (session()->has('back'))
        <script>
            window.onload = function() {
                notif({
                    msg: "تم   استعادة الفاتوره بنجاح",
                    type: "info"
                })
            }

        </script>
    @endif
				<!-- row -->
				<div class="row">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if (session()->has('Add'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>{{ session()->get('Add') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if (session()->has('update'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>{{ session()->get('update') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if (session()->has('delete'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>{{ session()->get('delete') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
@if (session()->has('errorrr'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>{{ session()->get('errorrr') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
						<div class="col-xl-12">
						<div class="card mg-b-20">
							<div class="card-header pb-0">
								
                <a href="{{route('invoices.create')}}" class="modal-effect btn  btn-primary" style="color:white ;"><i class="fa-solid fa-plus"></i>اضافه فاتوره</a>
	         							
                <a href="{{route('excel')}}" class="modal-effect btn  btn-primary" style="background-color: green; " style="color: white"  ><i class="fa-solid fa-file-excel"></i> تصدير اكسيل</a>

								
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table id="exampl" class="table key-buttons text-md-nowrap">
										<thead>
											<tr>
												<th class="border-bottom-0">#</th>
												<th class="border-bottom-0">رقم الفاتوره</th>
												<th class="border-bottom-0">تاريخ الفاتوره</th>
												<th class="border-bottom-0">تاريخ الاستحقاق</th>
												<th class="border-bottom-0"> المنتج</th>
												<th class="border-bottom-0"> القسم</th>
												<th class="border-bottom-0">الخصم</th>
												<th class="border-bottom-0">قيمه الضريبه</th>
												<th class="border-bottom-0">نسبه الضريبه</th>
												<th class="border-bottom-0">الاجمالي</th>
												<th class="border-bottom-0">الحاله</th>
												<th class="border-bottom-0">ملاحظات</th>
												<th class="border-bottom-0">العمليات</th>
											</tr>
										</thead>
										<tbody>
									@foreach ($invoices as $invoice)
										
											<tr>
												<td>{{$loop->iteration}}</td>
												
												<td>{{$invoice->invoice_number}}</td>
												<td>{{$invoice->invoice_Date}}</td>
												<td>{{$invoice->Due_date}}</td>
												<td>{{$invoice->product}}</td>
												<td>{{$invoice->sections->section_name}}</td>
												<td>{{$invoice->Discount}}</td>
												<td>{{$invoice->Value_VAT}}</td>
												<td>{{$invoice->Rate_VAT}}</td>
												<td>{{$invoice->Total}}</td>
												<td>
													@if ($invoice->Value_Status==1)
														<span class="text-success">{{$invoice->Status}}</span>
													@elseif ($invoice->Value_Status==2)
														<span class="text-danger">{{$invoice->Status}}</span>
														@else
														<span class="text-warning">{{$invoice->Status}}</span>
													@endif
												</td>
												<td>
													@if ($invoice->note==null)
														  <span> لا يوجد ملاحظات</span>
														  @else
															{{$invoice->Status}}
														  
													@endif
												</td>
												<td>
													<a  class="modal-effect btn btn-sm btn-info"
												 href="{{route('invoices.show',$invoice->id)}}"
                                                       title="eye"><i class="fa-solid fa-eye"></i>
													 </a>
													 <a  class="modal-effect btn btn-sm btn-info"
												 href="{{route('invoices.edit',$invoice->id)}}"
                                                       title="تعديل"><i class="las la-pen"></i>
													>

												</a>
													 <a  class="modal-effect btn btn-sm btn-success"
												 href="{{route('invoicesdetails.index',$invoice->id)}}"
                                                       title="تغير حاله الدفع"><i class="fa-brands fa-btc"></i>
													>

												</a>
													 <a  class="modal-effect btn btn-sm btn-info"
												 href="{{route('invoicesdetails.prints',$invoice->id)}}"
                                                       title="طباعه الفاتورة"><i class="fa-solid fa-print"></i>
													>

												</a>
											
										  <a class="modal-effect btn btn-sm btn-warning" data-effect="effect-scale"
                                                       data-toggle="modal"
                                                       href="#archive{{$invoice->id}}" title="ارشفه"><i class="fa-solid fa-box-archive"></i></a>

										  <a class="modal-effect btn btn-sm btn-danger" data-effect="effect-scale"
                                                       data-toggle="modal"
                                                       href="#delete{{$invoice->id}}" title="حذف"><i class="las la-trash"></i></a>
												</td>
												</td>
											<td></td>
											
											</tr>
								@endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				@foreach ($invoices as $invoice)
					
				    <div class="modal" id="delete{{$invoice->id}}">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content modal-content-demo">
                                <div class="modal-header">
                                    <h6 class="modal-title">حذف الفاتوره</h6><button aria-label="Close" class="close" data-dismiss="modal"
                                                                                   type="button"><span aria-hidden="true">&times;</span></button>
                                </div>
                                <form action="{{route('invoices.destroy', $invoice->id)}}" method="post">
                                    @csrf
                                    @method('delete')
                                    <div class="modal-body">
                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </div>
                            </div>
                            </form>
	
                        </div>
                    </div>
				    <div class="modal" id="archive{{$invoice->id}}">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content modal-content-demo">
                                <div class="modal-header">
                                    <h6 class="modal-title">ارشفة الفاتوره</h6><button aria-label="Close" class="close" data-dismiss="modal"
                                                                                   type="button"><span aria-hidden="true">&times;</span></button>
                                </div>
                                <form action="{{route('invoicesdetails.destroy', $invoice->id)}}" method="post">
                                    @csrf
                                    @method('delete')
                                    <div class="modal-body">
                                        <p>هل انت متاكد من ارشفه الفاتوره ؟</p><br>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                        <button type="submit" class="btn btn-warning">ارشفه</button>
                                    </div>
                            </div>
                            </form>
	
                        </div>
                    </div>
									@endforeach

				</div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
 <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/responsive.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/vfs_fonts.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js') }}"></script>
    <!--Internal  Datatable js -->
    <script src="{{ URL::asset('assets/js/table-data.js') }}"></script>
    <!--Internal  Notify js -->
    <script src="{{ URL::asset('assets/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/notify/js/notifit-custom.js') }}"></script>
<!--Internal  Notify js -->
<script src="{{URL::asset('assets/plugins/notify/js/notifIt.js')}}"></script>
<script src="{{URL::asset('assets/plugins/notify/js/notifit-custom.js')}}"></script>
@endsection