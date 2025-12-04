<div>
    <!--modal open when click on a product-->
 <div class="modal fade" id="open-card" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding: 0;">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="row">
                 <div class="col-lg-6" style="background-color:antiquewhite; border-radius: 15px 0 0 15px;">
                     <img id="img" src="{{asset('shared_assets/image/cleanser.png')}}" style="height: auto; width: 100%;">
                 </div>
                 <div class="col-lg-6 bg-light pt-3 pb-3" style="border-radius: 0 15px 15px 0;">

                     <button type="button" class="close m-2" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true" style="float: right;">&times;</span>
                     </button>

                     <span class="badge badge-pill badge-success" style="position: absolute; left: 10px; top: 30px; font-size: 15px; font-weight: 400;"> <span id="discount">{{$product['discount']}}</span> % off</span>

                     <div class="d-flex justify-content-between align-items-center" style="margin-top: 4rem;">

                         <p style="font-size: 24px; margin-bottom: 0; text-decoration: underline;" id="title">Bobai Shower Gel</p>

                     </div>



                     <div class="d-none">
                         <ul class="d-flex mb-2">
                             <li><i class="fa-solid fa-star fa-sm"></i> </li>
                             <li><i class="fa-solid fa-star fa-sm"></i> </li>
                             <li><i class="fa-solid fa-star fa-sm"></i> </li>
                             <li><i class="fa-solid fa-star fa-sm"></i> </li>
                             <li><i class="fa-solid fa-star fa-sm"></i> </li>
                         </ul>
                     </div>

                     <div class="d-flex mt-5">
                         <button class="btn btn-secondary" style="font-size: 20px;"> <span id="price_after_discount"> 500 </span> <span>{{session()->get("currency","EGP")}}</span></button>
                         <p style="color:red; font-size: 20px; font-style: italic; display: flex; margin-left:12px; align-items: center; text-decoration: line-through; margin-bottom: 0;"><span id="price_before_discount"> 500 </span> <span>{{session()->get("currency","EGP")}}</span></p>
                     </div>

                     <div>
                         <br>
                         <h5>Description:</h5>
                         <p id="description">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Iste ut, natus corporis at eveniet exercitationem?</p>
                         <p class="d-none"><b>Delivered through 7 day</b></p>
                     </div>


                     <div class="d-flex justify-content-end mt-5">
                         <button type="button" class="btn btn-outline-primary m-1 d-none" style="border-radius: 25px;" data-dismiss="modal">Add To Cart</button>
                         <button type="button" class="btn btn-primary pl-4 pr-4 m-1" style="border-radius: 25px;" id="add_to_cart_button" >Add To Cart</button>
                         <button type="button" class="btn btn-danger pl-4 pr-4 m-1" style="border-radius: 25px;" id="remove_from_cart_button" >Remove From Cart</button>

                     </div>

                 </div>
             </div>
         </div>
     </div>
 </div>
 <!--end modal open when click on a product-->
</div>
