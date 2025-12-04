
<nav class="navbar navbar-expand-md navbar-dark  mb-4" style="background-color: black; justify-content: normal;">
      
      <a class="navbar-brand" href="#"><img style="width: 100px;" src="{{asset('shared_assets/image/Untitled-4.png')}}"></a>
      <a class="navbar-toggler collapsed" style="color: #fef899; cursor: pointer; margin-left: auto; margin-right:15px; border:none;" type="button" data-toggle="collapse" data-target="#searchCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation" >
        <i class="fas fa-search" style="color: #f3c142;"></i>
      </a>
      <a class="" data-toggle="modal" data-target="#log-in" style="margin-right:22px"><i class="fa-solid fa-user fa-xl" style="color: #f3c142;"></i>    </a>
      
      
      <button class="navbar-toggler collapsed" style="border-color: #f3c142;" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation" >
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="navbar-collapse collapse" id="navbarCollapse" style="">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a class="nav-link" href="{{route('customer.home')}}" style="color:#fef899">Home</a>
          </li>
          <li class="nav-item">
          <a class="nav-link" @if(Route::currentRouteName()=="customer.home") href="#services" @else href="{{route('customer.home')}}#services" @endif style="color:#fef899">Services</a>
          </li>
          
          <li class="nav-item">
           <a class="nav-link" href="{{route('customer.categories')}}" style="color:#fef899">Categories</a>
          </li>

          <li class="nav-item">
          <a class="nav-link" href="{{route('customer.products')}}" style="color:#fef899">Products <span class="sr-only"></a>
          </li>
        </ul>
      
      </div>
      <div class="navbar-collapse collapse" id="searchCollapse">
        <form class="form-inline mt-2 mt-md-0" action="{{route('customer.products')}}">
          <input class="form-control mr-sm-2" name="product_name" type="text" placeholder="Enter Product Name" aria-label="Search" style="border: 1px solid #f3c142;background: none; color:#f3c142;">
          <button type="submit" class="btn btn-outline-success my-2 my-sm-0" style="color: #f3c142; border-color: #f3c142;" >Search</button>
        </form>
      </div>

</nav>
<div class="container-fluid pb-3 fixed-top " style="background-color: black">
    <div class="container">
        <div class="row align-items-center" style="height: 50px; width: 100%;">

            <nav class="navbar navbar-expand-lg navbar-light justify-content-between p-1" style="width: 100%;">
                <div style="width: 25%;">
                    <a class="navbar-brand logo" href="{{route('customer.home')}}"><img src="{{asset('shared_assets/image/Untitled-4.png')}}" style="height: 50px; width: auto;" > </a>
                </div>
                
                <div>
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item">
                            <a class="nav-link nav-hov" href="{{route('customer.home')}}">Home <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-hov" @if(Route::currentRouteName()=="customer.home") href="#services" @else href="{{route('customer.home')}}#services" @endif>Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-hov" href="{{route('customer.categories')}}">Categories</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-hov" href="{{route('customer.products')}}">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-hov" href="{{route('customer.orders')}}">Orders</a>
                        </li>
                    </ul>
                </div>

                <div class="justify-content-end" >

                    <ul class="navbar-nav">
                    <li class="nav-item" style="position: relative;">
                        <a class="nav-link" href="#"><i class="fa-solid fa-heart fa-xl" style="color: #ff3e5b; "></i></a>
                        <div class="circle">
                            <p class="center" style=" font-size: 10px; color: #fff;" id="wishlist_count">{{sizeof(App\Models\Wishlist::GetWishlistsProductIds())}}</p>
                        </div> 

                    </li>

                    <li class="nav-item" style="position: relative;">
                        <a class="nav-link"  data-toggle="modal" data-target="#main-cart"><i class="fa-solid fa-cart-plus fa-xl" style="color: #f3c142;"></i></a>
                        <div class="circle">
                            <p class="center" style=" font-size: 10px; color: #fff;" id="cart_count"> {{sizeof(App\Models\Cart::GetUserCartProducts($x)['items'])}}</p>
                        </div> 
                    </li>

                    @if(!Auth::user())

                    
                    <li class="nav-item">
                       

                        <a class="nav-link mr-0" data-toggle="modal" data-target="#log-in" style="color: #fef899; cursor: pointer;"><i class="fa-solid fa-user fa-xl" style="color: #f3c142;"></i>    </a>

                    </li>
                    @else
                    <li class="nav-item dropdown">
                    <a class="nav-link mr-0 dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #fef899; cursor: pointer;"><i class="fa-solid fa-user fa-xl" style="color: #f3c142;"></i>  {{Auth::user()->name}}  </a>
                        <div class="dropdown-menu" style="background: black;" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" style="color: #fef899;" href="{{route('customer.my_profile')}}">Profile</a>
                            <a class="dropdown-item" style="color: #fef899;" href="{{route('customer.orders')}}">My Orders</a>
                            <a class="dropdown-item" style="color: #fef899;" href="{{route('logout')}}">Logout</a>
                        </div>
                    </li>

                     @endif

                    </ul>
                    
                </div>
            </nav>

            <div>
                <a href="{{route('customer.home')}}?lang=ar" style="position: absolute; top: 22px; right: 24px; color: #fff;">ع</a>              
            </div>

            @if($currency == "EGP")
            <div id="egypt">
                <div class="d-flex flex-column align-items-center">
                    <img  class="currency_change" data-currency="egp" src="{{asset('shared_assets/image/egy.jpg')}}" style="width: 35px; margin-bottom: 5px; cursor:pointer">
                    <img  class="currency_change" data-currency="sar" src="{{asset('shared_assets/image/flag-400.png')}}" style="width: 25px; cursor:pointer">
                </div>
            </div>
            @else
            <div id="soudia">
                <div class="d-flex flex-column align-items-center">
                    <img  class="currency_change" data-currency="sar" src="{{asset('shared_assets/image/flag-400.png')}}" style="width: 35px; margin-bottom: 5px; cursor:pointer">
                    <img  class="currency_change" data-currency="egp" src="{{asset('shared_assets/image/egy.jpg')}}" style="width: 25px; cursor:pointer">
                </div>
            </div>
            @endif
           
            
        </div>
    </div>
 </div>