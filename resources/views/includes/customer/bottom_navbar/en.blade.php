<div class="container-fluid fixed-bottom">
    <div class="row w-100">
        <div class="col-12">
            <ul class="nav d-flex" >
                <li class="nav-item d-flex justify-content-center @if(Route::currentRouteName()=="customer.home") active_bottom @endif" style="position: relative; flex:1">
                  <a class="nav-link mb-0 nav-bottom"  href="{{route('customer.home')}}" style="color:#fef899">Home</a> 
                </li>
                <li class="nav-item d-flex justify-content-center @if(Route::currentRouteName()=="customer.products") active_bottom @endif"  style="position: relative; border-left: 1px solid #f3c142; flex:1">
                    <a class="nav-link mb-0 nav-bottom"  href="{{route('customer.products')}}" style="color:#fef899">Products</a>
                  </li>
                <li class="nav-item d-flex justify-content-center @if(Route::currentRouteName()=="customer.orders") active_bottom @endif"  style="position: relative; border-left: 1px solid #f3c142; flex:1">
                  <a class="nav-link mb-0 nav-bottom" href="{{route('customer.orders')}}" style="color:#fef899">Orders</a>
                </li>
                <li class="nav-item d-flex justify-content-center @if(Route::currentRouteName()=="customer.checkout") active_bottom @endif"  style="position: relative; border-left: 1px solid #f3c142; flex:1">
                  <a class="nav-link mb-0 nav-bottom" style="color:#fef899"  href="{{route('customer.checkout')}}">Cart</a>
                </li>     
                <li class="nav-item d-flex justify-content-center" style="position: absolute; right:-36px; top:-72px;">
                @if($currency == "EGP")
                <div id="egypt">
                    <div class="d-flex flex-column align-items-center">
                        <img class="currency_change" data-currency="egp" src="{{asset('shared_assets/image/egy.jpg')}}" style="width: 35px; margin-bottom: 5px;">
                        <img class="currency_change" data-currency="sar" src="{{asset('shared_assets/image/flag-400.png')}}" style="width: 25px;">
                    </div>
                </div>
                @else
                <div id="soudia">
                    <div class="d-flex flex-column align-items-center">
                        <img  class="currency_change" data-currency="sar" src="{{asset('shared_assets/image/flag-400.png')}}" style="width: 35px; margin-bottom: 5px;">
                        <img  class="currency_change" data-currency="egp" src="{{asset('shared_assets/image/egy.jpg')}}" style="width: 25px;">
                    </div>
                </div>
            @endif
                </li>    
              </ul>
        </div>
    </div>
  </div>