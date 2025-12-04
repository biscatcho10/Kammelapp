<!DOCTYPE html>
@if(session("lang")=="ar")
<html lang="ar" dir="rtl">
@else
<html lang="ar" dir="ltr">
@endif
@include('includes.customer.header')
<body>
 <!--tob navbar-->
 @if(session("lang")!="ar")
 @include('includes.customer.navbar.en')
 @else
 @include('includes.customer.navbar.ar')
 @endif
 <!--end tob navbar-->

 <!--bottom navbar-->
 @if(session("lang")!="ar")
 @include('includes.customer.bottom_navbar.en')
 @else
 @include('includes.customer.bottom_navbar.ar')
 @endif
 <!--end bottom navbar-->

  
 <!--Modal-->
 <livewire:customer.login>
 <!--end Modal -->


{{$slot}}

 <!-- cart badge -->
 <livewire:customer.cart>
 <!--end cart badge-->
 <!-- Footer -->
 @include("includes.customer.footer.".session("lang","en"))
 @include("includes.customer.continue_modal.".session("lang","en"))

 <!-- Footer -->

  
  <script src="{{asset(session()->get('lang','en').'_assets'.'/js/jquery-3.6.4.min.js')}}"></script>
  <script src="{{asset(session()->get('lang','en').'_assets'.'/js/popper.min.js')}}"></script>
  <script src="{{asset(session()->get('lang','en').'_assets'.'/js/bootstrap.js')}}"></script>
  <script src="{{asset(session()->get('lang','en').'_assets'.'/js/powerful-calendar/calendar.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
  <script src="{{asset(session()->get('lang','en').'_assets'.'/js/script.js')}}?{{\Storage::disk('public')->lastModified(session()->get('lang','en').'_assets'.'/js/script.js')}}"></script>
  <script src="{{asset(session()->get('lang','en').'_assets'.'/js/bootstrap-select.js')}}"></script>

  @livewireScripts

  <script>

       
  $(document).ready(function(){

    $(".selectpicker").selectpicker();

  /*  setTimeout(function(){
        $("#www").selectpicker("destroy");
      }, 8000);

      setTimeout(function(){
        $("#www").selectpicker();
      }, 10000);
*/
      
    Livewire.on("SelectPickerReFresh", function(message) {

      $(".selectpicker").selectpicker();


    });

    Livewire.on("updated_cart",function($x){

      $("#cart_count").text($x);

      $('#continueModal').modal("show");

    });
    
    Livewire.on("updated_wishlist",function($x){

      $("#wishlist_count").text($x);

    });

  });

  
  $('#open-card').on('show.bs.modal', function(e) {

    var id =  $(e.relatedTarget).data('id');

    var img = $(e.relatedTarget).data('img');

    var title = $(e.relatedTarget).data('title');

    var price_before_discount = $(e.relatedTarget).data('price_before_discount');

    var price_after_discount = $(e.relatedTarget).data('price_after_discount');

    var description = $(e.relatedTarget).data('description');

    var discount = $(e.relatedTarget).data('discount');

    //populate the textbox
    $(e.currentTarget).find('#img').attr("src",img);
    $(e.currentTarget).find('#title').text(title);
    $(e.currentTarget).find('#price_before_discount').text(price_before_discount);
    $(e.currentTarget).find('#price_after_discount').text(price_after_discount);
    $(e.currentTarget).find('#description').text(description);
    $(e.currentTarget).find('#discount').text(discount);
    $(e.currentTarget).find('#add_to_cart_button').attr("data-id",id);
    $(e.currentTarget).find('#remove_from_cart_button').attr("data-id",id);

    if($(e.relatedTarget).find(".remove_cart").length !=0){
      
      $(e.currentTarget).find('#remove_from_cart_button').removeClass("d-none");
      $(e.currentTarget).find('#add_to_cart_button').addClass("d-none");
    }
    else{

      $(e.currentTarget).find('#remove_from_cart_button').addClass("d-none");
      $(e.currentTarget).find('#add_to_cart_button').removeClass("d-none");
      
    }
    


  });


  $('#log-in').on('show.bs.modal', function(e) {
    Livewire.emit("ToggleLoginModal",1);
  });

  
  $(document).on('click','.book-now',function() {

    Livewire.emit("BookService",$(this).attr("data-id"));
  
  });
  
  $('#main-cart').on('show.bs.modal', function(e) {
    Livewire.emit("ToggleCartModal",1);
  });
  
  $('#main-cart').on('hide.bs.modal', function(e) {
    Livewire.emit("ToggleCartModal",0);
  });
  
  $(document).on('click','.add_cart', function(event) {

    event.stopPropagation();

    $(this).find(".true-cart").toggleClass("d-block");

    Livewire.emit("AddProductToCart", $(this).attr('data-id'));

    $(this).toggleClass("remove_cart");

    $(this).toggleClass("add_cart");

    return event.stopPropagation();

    
  });

  
  $(document).on('click','#add_to_cart_button', function(event) {

    console.log(event);

    var cart_element = $("i[data-id="+id+"]").find(".true-cart");

    var id = $(this).attr('data-id');
    $('#open-card').modal("hide");

    cart_element = $("i[data-id="+id+"]").click();

  });
  
  $(document).on('click','#remove_from_cart_button', function(event) {

    var cart_element = $("i[data-id="+id+"]").find(".true-cart");

    var id = $(this).attr('data-id');

    $('#open-card').modal("hide");

    cart_element = $("i[data-id="+id+"]").click();


    
  });

  
  $(document).on('click','.remove_cart', function(event) {

    console.log(event);

    $(this).find(".true-cart").toggleClass("d-block");

    Livewire.emit("RemoveProductFromCart", $(this).attr('data-id'));

    $(this).toggleClass("remove_cart");

    $(this).toggleClass("add_cart");

    return event.stopPropagation();

    

  });
  

  

  $(".heart-card").click(function(event){
        event.stopPropagation();
        $(this).toggleClass("fa-regular");
        Livewire.emit("AddOrRemoveToWishlist", $(this).attr('data-id'));

  });

  

  Livewire.on("AlertError",function(message){
    alert(message.message);
    if(message.hasOwnProperty("route")){

      location.href = message.route;

    }

    $("#booking").modal("hide");
  });


  $("#booking").on("hide.bs.modal",function(){
    Livewire.emit("ToggleBookModal",0);

  })

  /*Livewire.hook("message.processed", (message, component) => {
  
     var errors = component.serverMemo.errors;

     if(errors.length!=0){
  
          $(".error").text("");

          $.each(errors,function(index, value){
            
                  $("."+index+"_error").text(value[0]);

          });

      }
   });*/


   $(".currency_change").on("click",function(){

       location.href = $("meta[name=home_route]").attr("content")+"?currency="+$(this).attr("data-currency");

   });

  
   $(document).on("click",".card",function(event){

    console.log(event);
      if((!$(event.target).hasClass("remove_cart") && !$(event.target).hasClass("add_cart") ) && $(this).attr("data-href")){
        location.href = $(this).attr("data-href");
      }
      

   });

  </script>

</body>
</html>