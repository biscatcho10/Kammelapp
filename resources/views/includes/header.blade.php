<head><base href="">
	<meta charset="utf-8" />
	<title>Kamel</title>
	<meta name="description" content="Dalelak Dashboard" />
	<meta name="asset" content="{{asset('')}}" />

	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<link rel="canonical" href="" />
	<!--begin::Fonts-->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
	<!--end::Fonts-->
	
	@if(Config("lang")=="ar")
	
		<!--begin::Page Vendors Styles(used by this page)-->
	<link href="{{asset('board/assets/plugins/custom/datatables/datatables.bundle.rtl.css')}}" rel="stylesheet" type="text/css" />

	<!--end::Page Vendors Styles-->
	<!--begin::Global Theme Styles(used by all pages)-->
	<link href="{{asset('board/assets/plugins/global/plugins.bundle.rtl.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/plugins/custom/prismjs/prismjs.bundle.rtl.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/style.bundle.rtl.css')}}?{{\Storage::disk('public')->lastModified('board/assets/css/style.bundle.rtl.css')}}" rel="stylesheet" type="text/css" />
	<!--end::Global Theme Styles-->
	<!--begin::Layout Themes(used by all pages)-->
	<link href="{{asset('board/assets/css/themes/layout/header/base/light.rtl.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/themes/layout/header/menu/light.rtl.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/themes/layout/brand/dark.rtl.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/themes/layout/aside/dark.rtl.css')}}" rel="stylesheet" type="text/css" />

	
	
	@else
	
	
		<!--begin::Page Vendors Styles(used by this page)-->
	<link href="{{asset('board/assets/plugins/custom/datatables/datatables.bundle.css')}}" rel="stylesheet" type="text/css" />

	<!--end::Page Vendors Styles-->
	<!--begin::Global Theme Styles(used by all pages)-->
	<link href="{{asset('board/assets/plugins/global/plugins.bundle.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/plugins/custom/prismjs/prismjs.bundle.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/style.bundle.css')}}?{{\Storage::disk('public')->lastModified('board/assets/css/style.bundle.css')}}" rel="stylesheet" type="text/css" />
	<!--end::Global Theme Styles-->
	<!--begin::Layout Themes(used by all pages)-->
	<link href="{{asset('board/assets/css/themes/layout/header/base/light.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/themes/layout/header/menu/light.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/themes/layout/brand/dark.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('board/assets/css/themes/layout/aside/dark.css')}}" rel="stylesheet" type="text/css" />

	
	
	@endif

	<!--end::Layout Themes-->
	<link rel="shortcut icon" href="{{asset('board/assets/media/logos/favicon-16.png')}}" />
	<style>


.menu-text{

	font-size: 1.5rem !important;
}
.brand{
	background-color: white;
	border : 1px solid #b5b5c3;
}

#DataTables_Table_0_wrapper .row:first-child > div:first-child{

display: none;
}
@if(Config('lang')=='en')
div.dataTables_wrapper div.dataTables_filter{
	text-align: left;
}
@endif
		.stats_row{
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		.store_products_index_datatable{
		}
/*		@media (max-width: 480px) {

			.datatable-table .datatable-table{
				max-width:165px !important;
			}

		 }

		 @media (max-width: 480px) {

			.datatable-table .datatable-table{
				max-width:165px !important;
			}
 
		}

		@media (min-width: 481px) and (max-width: 767px) {
			.datatable-table .datatable-table{
				max-width:260px !important;
			}
		}
		  
		@media (min-width: 768px) and (max-width: 1024px){
			.datatable-table .datatable-table{
				max-width:420px !important;
			}
		}
		  
		@media (min-width: 1025px) and (max-width: 1280px){
			.datatable-table .datatable-table{
				max-width:710px !important;
			}
		}
		 */
		.astric{
			color: red; font-size: 1.45rem; padding-right:2px; line-height:0.5rem;
		}
		.error{
			color:red;
		}
		@media print {
			.noprint {
			   display: none !important;
			}
			.aside-fixed .wrapper{

				padding: 0px !important;
			}
			.container{
				max-width: unset !important;
			}
		 }
		 
		 .invoice_card{
			/*max-height:750.5px;
			
			min-height:750.5px;	*/
			
		  }
	 .my_loader {
		  border: 16px solid #f3f3f3; /* Light grey */
		  border-top: 16px solid #3498db; /* Blue */
		  border-radius: 50%;
		  width: 120px;
		  height: 120px;
		  position:relative;
		  animation: spin 2s linear infinite;
		  margin:0 auto;
		  top:50%;
		}
		.loading_backdrop{
			z-index: 100000000;

		}
		
		@keyframes spin {
		  0% { transform: rotate(0deg); }
		  100% { transform: rotate(360deg); }
		}

		.dataTable tr td{
			font-weight: 600 !important 
		  }
		  .dataTable tr td select{
			font-weight: 600 !important 
		  }
		
		  .select2-dropdown{
			/*width: fit-content !important;*/
		  }
		  
		  .export_excel_ordered_list li .dropdown {

			display: inline-block;
			width: 80% !important;
		  }

		  .order_details_row .bootstrap-select .dropdown-menu{

			max-width:fit-content !important;
		  }
		  .toast.toast-success{

			text-align: left;
		  }

		  .active_border{
			border : 1px solid blue !important;
		  }
	</style>


	@livewireStyles

	<meta name="url" content="{{url()->current()}}">

	<meta name="csrf-token" content="{{ csrf_token() }}">

</head>
