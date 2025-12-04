<!DOCTYPE html>
<!-->

<html direction="rtl" dir="rtl" style="direction: rtl" >
<!--begin::Head-->

@include("includes.header")
<link href="{{asset('board/assets/css/pages/wizard/wizard-4.css')}}" rel="stylesheet" type="text/css" />

<style>

    .dt-buttons{
        display:block;
      }


      .order_states_main_row .dataTables_wrapper .row:first-of-type{
        flex-direction : column-reverse;
      }
      
</style>



<!--end::Head-->
<!--begin::Body-->




<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    <!--begin::Main-->
    <!--begin::Header Mobile-->

    <div id="kt_header_mobile" class="header-mobile align-items-center header-mobile-fixed noprint">
        <!--begin::Logo-->
        <a href="">
            <img style="height: 50px"  alt="Logo" src="{{asset("board/assets/media/logos/logo-150.png")}}" />
        </a>
        <!--end::Logo-->
        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
            <!--begin::Aside Mobile Toggle-->
            <button class="btn p-0 burger-icon burger-icon-left" id="kt_aside_mobile_toggle">
                <span></span>
            </button>
            <!--end::Aside Mobile Toggle-->
            <!--begin::Header Menu Mobile Toggle-->
            <button class="btn p-0 burger-icon ml-4" id="kt_header_mobile_toggle">
                <span></span>
            </button>
            <!--end::Header Menu Mobile Toggle-->
            <!--begin::Topbar Mobile Toggle-->
            <button class="btn btn-hover-text-primary p-0 ml-2" id="kt_header_mobile_topbar_toggle">
                <span class="svg-icon svg-icon-xl">
                    <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                        height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <polygon points="0 0 24 0 24 24 0 24" />
                            <path
                                d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                fill="#000000" fill-rule="nonzero" opacity="0.3" />
                            <path
                                d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                fill="#000000" fill-rule="nonzero" />
                        </g>
                    </svg>
                    <!--end::Svg Icon-->
                </span>
            </button>
            <!--end::Topbar Mobile Toggle-->
        </div>
        <!--end::Toolbar-->
    </div>
    <!--end::Header Mobile-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Page-->
        <div class="d-flex flex-row flex-column-fluid page">
            <!--begin::Aside-->
            @include("includes.sidebar")
            <!--end::Aside-->
            <!--begin::Wrapper-->
            <div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">
                <!--begin::Header-->
                @include("includes.navbar")

                <!--end::Header-->
                <!--begin::Content-->
                {{$slot}}
                <!--end::Content-->
                <!--begin::Footer-->
                @include("includes.footer")
                <!--end::Footer-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>
    <!--end::Main-->
    <!-- begin::User Panel-->
     @include("includes.user_panel")
    <!-- end::User Panel-->
    <!--begin::Quick Panel-->
   
    <!--end::Quick Panel-->
    <!--begin::Chat Panel-->
    
    <!--end::Chat Panel-->
    <!--begin::Scrolltop-->
    
    <!--end::Scrolltop-->
    <!--begin::Page Scripts-->

    @include("includes.scripts")
<script src="{{asset('board/assets/js/pages/custom/user/add-user.js')}}"></script>
<script src="{{asset('board/assets/js/pages/crud/forms/widgets/select2.js')}}"></script>
<!--script src="{{asset('board/assets/js/pages/crud/ktdatatable/advanced/modal.js')}}"--><!--/script-->


<script>

    var last_updated_policy_id="";
    var global_changed_state_select_list="";
    var selected_export_attributes=[];

    
    
    function EmitOrderStateUpdate(the_list){

        
        var id=$(the_list).closest("tr").attr("data-policy_id");
        var state=$(the_list).find("option:selected").val();

        console.log($(the_list).find("span"));
        if(!$(the_list).find("span").hasClass("already_selected_state")){
            if(state=="partially_returned_order_client"){

                Livewire.emit("UpdatePartiallyReturnModalFlag",1,id);

            }
            else if(state=="cancel"){
                Livewire.emit("UpdateCancellationModalFlag",1,id);

            }
            else{
                Livewire.emit("UpdateOrderState",id,state);
            }
        }

    }
    var orders=null;
    var emit_order_details=null;
    function save_order_trigger(class_name){
       $(".emit").attr("disabled",true);
       emit_created_order_details(class_name)
       
    }

    function save_edited_order_trigger(class_name){
        $(".emit_edited_order").attr("disabled",true);
        emit_updated_order_details(class_name);
        
     }


    

    document.addEventListener('livewire:load', function () {
       this.orders=orders;

        $(document).ready(function(){
            $(document).find(".select2-selection").each(function(){
                if($(this).parent().parent().parent().find(".shipper_select_2").attr("data-confirmed")==1){
                    $(this).css("background-color","#a3ffa3");
                }
                else if($(this).parent().parent().parent().find(".shipper_select_2").attr("data-confirmed")==0){
                    $(this).css("background-color","#d98383");
                }
            });
        });

      
       


    $("#ExportToDriveModal").on("show.bs.modal",function(){
        if(! $(".select_all_orders_checkbox").is(":checked")){
            Livewire.emit("SelectOrderCheckBox",checkboxes_array);
        }
    });
        
        $(document).on("click",".delete_order_button",function(){

            $("#DeleteOrderModal").modal('show');
            $(".confirm_order_delete").attr("data-policy_id",$(this).closest("tr").attr("data-policy_id"));
            
         });
         
         $(document).on("click",".confirm_order_delete",function(){
            $("#DeleteOrderModal").modal('hide');

             Livewire.emit("DeleteOrder",$(this).attr("data-policy_id"));

         });

        
        $('.shipper_select_2').select2();

        Livewire.on("OrderItemHasUpdated",clicked_form_button_clicked=>{
                
            $("."+clicked_form_button_clicked).click();
           
        });


        
        Livewire.on("OrderHasCreated",arr=>{
                
            $(".emit").removeAttr("disabled");
            $(".emit_edited_order").removeAttr("disabled");
            $(".close").click();
            $(".added_row").remove();
            $(".modal-backdrop").remove();
            
            $(".order_details_row").find("input").val("");
           
        });

        Livewire.on("OrderItemsModal",arr=>{
            $('#OrderItemsModal').modal('show'); 
            AllOrdersDataTable.init();
            $('.shipper_select_2').select2();


           
        });
        
        	  $(document).on("hide.bs.modal","#EditOrderModal",function(){
                Livewire.emit("EditOrderModalHasClosed");
              })

             

              $(document).on("hide.bs.modal",".modal",function(){
                $(".error").addClass("d-none");
            });
    

        Livewire.on("ShowEditOrder",arr=>{
            $('#EditOrderModal').modal('show');  
            $(".selectpicker").selectpicker("refresh");

            AllOrdersDataTable.init_states_table();

          
        });

        
        Livewire.on("SelectShipperForBarcode",arr=>{

            alert("من فضلك اختر مندوب");
           
        });
        
        Livewire.on("SelectStateForBarcode",arr=>{

            alert("من فضلك اختر حالة الشحنات");
           
        });
         
        Livewire.on("SelectOrdersForBarcode",arr=>{

            alert("من فضلك ادخل ارقام الشحنات");
           
        });
        
        
        Livewire.on("OrderPartiallyRetrnValidationError",arr=>{
            $(".error").addClass("d-none");
            $.each( arr, function( key, value ) {
                $("."+key+"_error_message").removeClass("d-none");
                $("."+key+"_error_message").text(value);
            });


       });

       
       Livewire.on("CreateNewDeliveryList",arr=>{
            $(".error").addClass("d-none");
            $.each( arr, function( key, value ) {
                $("."+key+"_error_message").removeClass("d-none");
                $("."+key+"_error_message").text(value);
            });


       });

       
       Livewire.on("SaveEqualizeDeliveryListError",arr=>{
            $(".error").addClass("d-none");
            $.each( arr, function( key, value ) {
                $("."+key+"_error_message").removeClass("d-none");
                $("."+key+"_error_message").text(value);
            });


       });

       $(document).on("click",".delete_delivery_list",function(){

            $("#DeleteDeliveryListModal").modal('show');
            $(".confirm_delivery_list_delete").attr("data-delivery_list_id",$(this).attr("data-id"));

        });


        $(document).on("click",".confirm_delivery_list_delete",function(){
            $("#DeleteDeliveryListModal").modal('hide');

            Livewire.emit("DeleteDeliveryList",$(this).attr("data-delivery_list_id"));

        });


       
       
       



	  
        $(document).on("change",".state_select_list",function(){
          
            var current_index=$(this).find(".already_selected_state").index();
            var next_index=$(this).find("option:selected").index();

            if(next_index < current_index){
                     
                Livewire.emit("ShowPreviousConfirmationMessage",$(this).find("option:selected").val())
                global_changed_state_select_list=$(this);
                return ;
    
            }
            else{
                EmitOrderStateUpdate($(this));
            }
    
    
          });
  

      $(document).on("change",".order_shipper",function(){
        var id=$(this).closest("tr").attr("data-policy_id");
        var shipper_id=$(this).val();
        $(this).attr("data-confirmed",-1);

        Livewire.emit("UpdateOrderShipper",id,shipper_id);
        

      });
      
     


      Livewire.on("PleaseSelectShipperErrorMessage",function(){
        alert("من فضلك اختر مندوب قبل اختيار هذه الحالة");

    });


    
    
      //order_checkbox emits
      

   
      $(document).on("click",".export_button",function(){


        var arr=checkboxes_array;

        if($(this).hasClass("pdf")){
           Livewire.emit("ExportActionWithSelectedOrders",arr,$(this).attr("data-type"));

        }
        else{
            $(".count").text(arr.length);
            $(".selected").click();
        }

          
      });

      Livewire.on("ExportSelectedOrdersExcel",arr=>{
        $(".selectpicker").selectpicker("refresh");
        $('.shipper_select_2').select2();
          $(".fff").click();
        


      });
      
      Livewire.on("ExportSelectedOrdersExcelAllOrders",arr=>{
        /*$(".all_orders_kt_datatable").find("tbody tr").each(function(){
            if(arr.indexOf($(this).attr("data-policy_id").toString())==-1){
                $(this).addClass("unselected");

            }
        });



        
            AllOrdersDataTable.init();*/

      $(".selectpicker").selectpicker("refresh");
        $(".export_to_excel_trigger").click();
      


    });


      
    emit_created_order_details =function emit_created_order_details(class_name){
        var prices=[];
        var weights=[];
        var details=[];
        var quantities=[];

        var shipping_fees=$(".shipping_fees").val();
        var shipping_bounus=$(".shipping_bounus").val();

        
       // Livewire.emit("UpdateOrderState",id,state);
 
        $(document).find("#order_details").find(".price").each(function(){
              prices.push($(this).val());
        });

        $(document).find("#order_details").find(".quantity").each(function(){
            quantities.push($(this).val());
       });
      
        
 
        $(document).find("#order_details").find(".weight").each(function(){
            weights.push($(this).val());
      });
      
 
      $(document).find("#order_details").find(".details").each(function(){
        if($(this).is("select") || $(this).is("input")){
            details.push($(this).val());

          }
        
        });

         Livewire.emit("AddOrderItems",{"prices":prices,"weights":weights,"details":details, "quantities":quantities,"shipping_fees":shipping_fees,"shipping_bounus":shipping_bounus,"clicked_form_button_clicked":class_name});
  };


  $(document).on("keyup",".weight",function(){
        var arr=[];

        if($(this).parent().parent().parent().parent().attr("id")=="order_details"){

           $(document).find("#order_details").find(".weight").each(function(){
                   arr.push($(this).val());
           });

       }
       else{
           $(document).find("#edit_order_order_details").find(".weight").each(function(){
               arr.push($(this).val());
       });
           
       }
        Livewire.emit("UpdateExtraWeightFees",arr);

        $(".emit_triggers").prop("disabled",true);
        $(".emit").prop("disabled",true);


    });

            Livewire.on("extra_weight_fees_updated",val=>{
    
              $(".extra_weight_fees").val(val);
              $(".emit_triggers").prop("disabled",false);
              $(".emit").prop("disabled",false);

            });

    
  emit_updated_order_details =function emit_updated_order_details(class_name){
    var prices=[];
    var weights=[];
    var details=[];
    var quantities=[];


    var shipping_fees=$(".shipping_fees").val();
    var shipping_bounus=$(".shipping_bounus").val();

    
   // Livewire.emit("UpdateOrderState",id,state);

    $(document).find("#edit_order_order_details").find(".price").each(function(){
          prices.push($(this).val());
    });

    $(document).find("#edit_order_order_details").find(".quantity").each(function(){
        quantities.push($(this).val());
   });
  
    

    $(document).find("#edit_order_order_details").find(".weight").each(function(){
        weights.push($(this).val());
    });
  

  $(document).find("#edit_order_order_details").find(".details").each(function(){
    if($(this).is("select") || $(this).is("input")){
        details.push($(this).val());

      }  });

     Livewire.emit("AddOrderItems",{"prices":prices,"weights":weights,"details":details,"quantities":quantities,"shipping_fees":shipping_fees,"shipping_bounus":shipping_bounus,"clicked_form_button_clicked":class_name});
};
        Livewire.on("AddMerchantValidationEvent",arr=>{
            $(".error").addClass("d-none");
            $.each( arr, function( key, value ) {
                $("."+key+"_error_message").removeClass("d-none");
                $("."+key+"_error_message").text(value);
              });
              $("#prev-step").click();
        });
    

        

         Livewire.on("AddMerchantOrderValidationEvent",arr=>{
            $(".error").addClass("d-none");
            $.each( arr.errors, function( key, value ) {
              //  if($(".next").attr("data-current_nav")!=arr.nav_link){
                  $("."+arr.row).find("."+key+"_error_message").removeClass("d-none");
                  $("."+arr.row).find("."+key+"_error_message").text(value);
               // }
             });
             $("."+arr.nav_link).click();
             $(".emit").attr("disabled",false);
             $(".emit_triggers").prop("disabled",false);

            /* if( $(".next").attr("data-current_nav")!="finished"){
              $(".next").attr("data-current_nav",arr.nav_link);
              $(".next").text("التالي");
             }*/
              
        });
    
    });    


    $(document).on("click","#add_new_item_in_order_model",function(){
       var temp=$(".temp_form_row_in_add_order_model").clone();
       temp.addClass("added_row");
       temp.find(".error").each(function(){
           $(this).addClass($(this).attr("data-error_name").replace("&",$("#order_details").find(".order_details_row").length));
       });
       temp.removeClass("d-none");
       temp.removeClass("temp_form_row_in_add_order_model");
       temp.insertBefore("#last_row_in_add_item_in_order");

    });
    $(document).on("click",".removed_temp_form_row_in_add_order_model",function(){
        $(this).parent().parent().parent().remove();
    })

    
    $(document).on("change",".area_select_list",function(){
        var temp=$(this).val();
        $.get($("#get_area_shippers_link").val()+"/"+temp, function(data, status){
          
            var shipper_id=$(this).attr("data-shipper_list_id");
            $("#"+shipper_id).html("");
            if(data.shippers.length==0){
                $('#'+shipper_id).append(new Option("لا يوجد مندوب يعمل في هذه المنطقة", ""));
                $('#'+shipper_id).selectpicker('refresh');
            }
            else{
                $('#'+shipper_id).append(new Option("اختر المندوب", ""));
                $.each(data.shippers,function(index ,value){
                    $('#'+shipper_id).append(new Option(value.fname + " " + value.lname, value.id));
                });
            }
            $('#'+shipper_id).selectpicker('refresh');

            $(".shipping_bounus").val(data.shipping_bounus);

            $(".shipping_fees").val(data.shipping_fees);
        
        });
    });

    $(document).on("click",".next",function(){


        if($(this).attr("data-current_nav")=="customer_nav_link"){
            $(this).attr('data-current_nav',"shipping_details_nav_link");
            $(".shipping_details_nav_link").click();
            

        }
        else if($(this).attr("data-current_nav")=="shipping_details_nav_link"){
            $(this).attr('data-current_nav',"order_details_nav_link");
            $(".order_details_nav_link").click();
            $(this).addClass("d-none");
            $(".emit_triggers").removeClass("d-none");

        }
        

      /*  else if($(this).attr("data-current_nav")=="order_details_nav_link"){
            $(this).attr('data-current_nav',"finished");
            $(".order_details_nav_link").click();
            $("#current_nav_link").val("finished");

            emit();

            return;
        }
        
        $(".save_order").click();*/

     
    });

    
    $(document).on("click",".order_nav_link",function(){
        if($(this).attr("data-current_link_class")!="order_details_nav_link"){
            $(".next").attr('data-current_nav',$(this).attr("data-current_link_class"));
            $(".next").removeClass("d-none");
            $(".emit_triggers").addClass("d-none");
        }
        else{
            $(".next").attr('data-current_nav',$(this).attr("data-current_link_class"));
            $(".next").addClass("d-none");
            $(".emit_triggers").removeClass("d-none");

        }
        
    })
    $(document).on("click",".back",function(){
        $(".save_button").click();
    });

    $(document).on("click",".export_to_excel_trigger",function(){
        $(".all").click();
    });

</script>


<script src="{{asset("js/JsBarcode.all.min.js")}}" defer> </script>

    <script>

        


        var checkboxes_array=[];
        
        document.addEventListener('livewire:load', function () {

            JsBarcode(".barcode").init();


            $(document).on("click","#barcode_syncronization",function(){

                
            function b(){
                //Livewire.emit("UpdateBarcodeScanner");
                $.get($("#get_barcode_orders_link").val(),function(data, status){
                    data.forEach(function(a,b){
                        console.log(a["order_id"]);
                        $(".policy_id").val(a["order_id"]);
                        Livewire.emit('UpdateBarcodeScanner',a["order_id"]);


                    });

                });
            }
              var x = setInterval(b, 1000);


    
            });
            $(document).ready(function(){
                var params = new window.URLSearchParams(window.location.search);
                var error=params.get('error');
                if(error!=null){
                    var arr = error.split("-");
                    
                    
                    if(arr[0]=="name"){
                        alert(   " يرجي مراجعة الاسم في الصف رقم  " + arr[1]);
                    }
                    
                    if(arr[0]=="price"){
                        alert(  " يرجي مراجعة السعر في الصف رقم  " +  arr[1]);
                    }
        
                    if(arr[0]=="quantity"){
                        alert(   " يرجي مراجعة الكمية في الصف رقم  "  + arr[1]);
                    }
                    
                    
                    if(arr[0]=="weight"){
                        alert(  " يرجي مراجعة الوزن في الصف رقم  "  + arr[1]);
                    }
                    
                    if(arr[0]=="customer_name"){
                        alert(  " يرجي مراجعة اسم العميل في الصف رقم  " + arr[1] );
                    }
                    
                    if(arr[0]=="customer_phone_one"){
                        alert(  " يرجي مراجعة رقم العميل الاول في الصف رقم  "  + arr[1] );
                    }
                    
                    if(arr[0]=="customer_phone_two"){
                        alert( " يرجي مراجعة رقم العميل الثاني في الصف رقم  " + arr[1]  );
                    }
                    
                    if(arr[0]=="city"){
                        alert(  " يرجي مراجعة رقم العميل الثاني في الصف رقم  " + arr[1]  );
                    }
                    
                    if(arr[0]=="district"){
                        alert( " يرجي مراجعة منطقة العميل في الصف رقم  " + arr[1] );
                    }
                    
                    
                    if(arr[0]=="street"){
                        alert(  " يرجي مراجعة شارع العميل  في الصف رقم   "  + arr[1] );
                    }
        
                    
        
                    if(arr[0]=="building_type"){
                        alert(  " يرجي مراجعة نوع مبني العميل في الصف رقم  " + arr[1] );
                    }
                    
                    
                    if(arr[0]=="building_number"){
                        alert(   " يرجي مراجعة رقم مبني العميل في الصف رقم  " + arr[1]);
                    }
                    
                    
                    
                    if(arr[0]=="floor"){
                        alert(  " يرجي مراجعة  دور العميل في الصف رقم  "  + arr[1]);
                    }
                    
                    if(arr[0]=="floor"){
                        alert(   " يرجي مراجعة  رقم شقة العميل الصف رقم  " + arr[1] );
                    }
                    
                    if(arr[0]=="area_id"){
                        alert(  " يرجي مراجعة منطقة الشحن في الصف رقم  " + arr[1]  );
                    }
                    
                    if(arr[0]=="merchant_code"){
                        alert(  " يرجي مراجعة  كود التاجر في الصف رقم  "  + arr[1] );
                    }
                
            }
                Livewire.on("CreateQrCode",arr=>{

                    JsBarcode(".barcode").init();

                  /*  $(document).find(".order_qr_code").each(function(){
                        var QR_CODE = new QRCode($(this).attr("id"), {
                            text:$(this).attr("data-policy_id"),
                            width: 50,
                            height: 50,
                            colorDark: "#000000",
                            colorLight: "#ffffff",
                            correctLevel: QRCode.CorrectLevel.H,
                          });
        
                    });*/
        
        
                });
                
               
            });


            Livewire.on("WrongOrderPolicyId",arr=>{
                alert("عفوا هذه الشحنة غير موجودة" + "  " + arr);
            });

            
      // select all edit
       
      $(document).on("click",".edit_selected_orders",function(){


        

        
          
      });

      Livewire.on("SelectOrderCheckBoxUpdated",arr=>{

        Livewire.emit("UpdateSelectedOrdersModal");
      });

    
    });
            


    //new script 


    function get_order_items(id){

        Livewire.emit("GetOrderItems",id);
    }

    function edit_order(id){


        if(checkboxes_array.length!=0){
            Livewire.emit("EditOrder",checkboxes_array);

        }
        else{
            Livewire.emit("EditOrder",id);

        }

    }
        
    
    function confirm_previous_state(){
        EmitOrderStateUpdate(global_changed_state_select_list);
    }
          


      //start import & export to excel

      $(document).on("click",".confirm_excel_export",function(){
       
       if($("select.excel_attributes_select_list").val().length==0){
           alert("من فضلك اختر الخصائص الطلوبة");
           return ;
       }
       var type=$(this).attr("data-export_type");
       Livewire.emit("ExportOrders",checkboxes_array,type,selected_export_attributes);
      
   });

   $('.excel_attributes_select_list').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
       

       
       if(clickedIndex!==null){
          

           var selected_val=$("select.excel_attributes_select_list option").eq(clickedIndex).attr("value");

           
            
           if(selected_val=="all"){
               selected_export_attributes=[];
               $("select.excel_attributes_select_list option").each(function(){
                  
                   if($(this).attr("value")!="all"){
                       selected_val=$(this).attr("value");
                       selected_export_attributes=add_value_to_array_or_delete_if_exist(selected_export_attributes,selected_val);

                   }

               });
               $(".excel_attributes_select_list").selectpicker("val",selected_export_attributes);


           }
           else{
               selected_export_attributes=add_value_to_array_or_delete_if_exist(selected_export_attributes,selected_val);
           }
       
           if(selected_export_attributes.length!=0){
               $(".exported_excel_attributes").removeClass("d-none");
               $(".no_of_exported_excel_attributes").text(selected_export_attributes.length);
           }
           else{
               $(".exported_excel_attributes").addClass("d-none");
           }

     }
   });


   function EditSelectedExportExcelAttributes(){

       edited_attributes=1;
       var all_attributes=$("select.excel_attributes_select_list option");


       var list= $('<ol></ol>').addClass('export_excel_ordered_list');

       for( var i = 0; i < selected_export_attributes.length; i++){ 
                          
           var select_list=$('<select  data-live-search="true" data-size="5" data-dropup-auto="false"></select>').addClass("form-control selectpicker");

           select_list.attr("data-index",i);
           select_list.addClass("edit_attr_select_list");
           
           

           all_attributes.each(function(){
               
               var val=$(this).attr("value");

               var text=$(this).text();
               if(val==selected_export_attributes[i]){
                   select_list.prepend($('<option>',{"value":val,"text":text}).prop("selected",true));
               }
               if(selected_export_attributes.indexOf(val)==-1 ){

                   select_list.append($('<option>',{"value":val,"text":text}));

               }

           });
           



           var li=$('<li></li>').html(select_list);

           li.append('<i class="fas fa-trash-alt delete_export_attribute pl-2"> </i>');

           list.append(li);

           



       }        

       $(".orderd_list_exported_excel_attributes").html(list);
       $(".selectpicker").selectpicker("refresh");
       

   }
     
   $(document).on("click",".delete_export_attribute",function(){

       var selected_val=$(this).parent().find("select").val();

       selected_export_attributes=add_value_to_array_or_delete_if_exist(selected_export_attributes,selected_val);

       $(".excel_attributes_select_list").selectpicker("val",selected_export_attributes);


       EditSelectedExportExcelAttributes();



   });



  
  $(document).on("change","select.edit_attr_select_list",function(){
           selected_export_attributes[$(this).attr("data-index")]=$(this).find("option:selected").val();
           $(".excel_attributes_select_list").selectpicker("val",selected_export_attributes);

   });
 
 
   
   
  //end import & export to excel




      //start import & export to drive

      

   $('.export_drive_attributes_select_list').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
       

       
       if(clickedIndex!==null){
          

           var selected_val=$("select.export_drive_attributes_select_list option").eq(clickedIndex).attr("value");

           
            
           if(selected_val=="all"){
               selected_export_attributes=[];
               $("select.export_drive_attributes_select_list option").each(function(){
                  
                   if($(this).attr("value")!="all"){
                       selected_val=$(this).attr("value");
                       selected_export_attributes=add_value_to_array_or_delete_if_exist(selected_export_attributes,selected_val);

                   }

               });
               $(".export_drive_attributes_select_list").selectpicker("val",selected_export_attributes);


           }
           else{
               selected_export_attributes=add_value_to_array_or_delete_if_exist(selected_export_attributes,selected_val);
           }
       
           if(selected_export_attributes.length!=0){
               $(".exported_drive_attributes").removeClass("d-none");
               $(".no_of_exported_drive_attributes").text(selected_export_attributes.length);
           }
           else{
               $(".exported_drive_attributes").addClass("d-none");
           }

     }
   });


   function EditSelectedExportDriveAttributes(){

       edited_attributes=1;
       var all_attributes=$("select.export_drive_attributes_select_list option");


       var list= $('<ol></ol>').addClass('export_drive_ordered_list');

       for( var i = 0; i < selected_export_attributes.length; i++){ 
                          
           var select_list=$('<select  data-live-search="true" data-size="5" data-dropup-auto="false"></select>').addClass("form-control selectpicker");

           select_list.attr("data-index",i);
           select_list.addClass("edit_export_drive_attr_select_list");
           
           

           all_attributes.each(function(){
               
               var val=$(this).attr("value");

               if(val!="all"){

                     var text=$(this).text();
                    if(val==selected_export_attributes[i]){
                        select_list.prepend($('<option>',{"value":val,"text":text}).prop("selected",true));
                    }
                    if(selected_export_attributes.indexOf(val)==-1 ){

                        select_list.append($('<option>',{"value":val,"text":text}));

                    }
               }
               

           });
           



           var li=$('<li></li>').html(select_list);

           li.append('<i class="fas fa-trash-alt delete_export_drive_attribute pl-2"> </i>');

           list.append(li);

           



       }        

       $(".orderd_list_exported_drive_attributes").html(list);
       $(".selectpicker").selectpicker("refresh");
       

   }
     
   $(document).on("click",".delete_export_drive_attribute",function(){

       var selected_val=$(this).parent().find("select").val();

       selected_export_attributes=add_value_to_array_or_delete_if_exist(selected_export_attributes,selected_val);

       $(".export_drive_attributes_select_list").selectpicker("val",selected_export_attributes);


       EditSelectedExportDriveAttributes();



   });


   $(document).on("click",".confirm_drive_export",function(){
      
       
      if($("select.export_drive_attributes_select_list").val().length==0){
          alert("من فضلك اختر الخصائص الطلوبة");
          return ;
      }
    
      Livewire.emit("ExportToDrive",checkboxes_array,selected_export_attributes);
     
  });

  $(document).on("click",".export_action",function(){
      
     var type=$(this).attr("data-export_type")
       
    Livewire.emit("ExportActionWithSelectedOrders",checkboxes_array,type);
     
  });

  
  $(document).on("change","select.edit_export_drive_attr_select_list",function(){
           selected_export_attributes[$(this).attr("data-index")]=$(this).find("option:selected").val();
           $(".export_drive_attributes_select_list").selectpicker("val",selected_export_attributes);

   });
 
 
   
   
  //end import & export to drive


 Livewire.on("ImportOrdersFromDriveErrors",arr=>{
   $(".import_errors_list").html("");

   for(var i=0 ; i< arr.length ;i++){
       $error=$("<li>");
       $error.addClass("error");
       $error.text(arr[i]);
       $(".import_errors_list").append($error);
   }

 });

 
 
 Livewire.on("ImportedOrdersFromDrive",arr=>{
   
    $(".import_errors_list").html("");

   var no_of_updated=arr["no_of_updated"];
   
   var no_of_created=arr["no_of_created"];
   
   alert(" لقد تم تحديث "  + no_of_updated + " شحنة " +  " وتم اضافة "  + no_of_created + " شحنة " );
   
   $(".close").click();
   
 });

 
 
 $(document).on("hide.bs.modal","#ImportOrdersFromDriveModal",function(){
    
    AllOrdersDataTable.init();
    $('.shipper_select_2').select2();

 });

 $(document).on("show.bs.modal","#ExportOptionsModal , #ExportToDriveModal",function(){
    
    selected_export_attributes=[];

    $(".no_of_exported_drive_attributes").text("");
    $(".no_of_exported_excel_attributes").text("");
    $(".exported_excel_attributes").addClass("d-none");
    $(".exported_drive_attributes").addClass("d-none");

    $(".excel_attributes_select_list").selectpicker("deselectAll");
    
    $(".export_drive_attributes_select_list").selectpicker("deselectAll");
     
 });

 Livewire.on("ExportedOrdersToDrive",arr=>{

   alert(arr[0]);

   
 });
 

 $(document).on("click",".export_barcode_button",function(){

   var arr=checkboxes_array;

   Livewire.emit("ExportOrders",arr,$(this).attr("data-type"));

 });


 
    </script>
    <!--end::Page Scripts-->

    
</body>
<!--end::Body-->

</html>