<!--begin::Global Config(global config for global JS scripts)-->
<script>
  var KTAppSettings = {
    "breakpoints": {
      "sm": 576,
      "md": 768,
      "lg": 992,
      "xl": 1200,
      "xxl": 1400
    },
    "colors": {
      "theme": {
        "base": {
          "white": "#ffffff",
          "primary": "#3699FF",
          "secondary": "#E5EAEE",
          "success": "#1BC5BD",
          "info": "#8950FC",
          "warning": "#FFA800",
          "danger": "#F64E60",
          "light": "#E4E6EF",
          "dark": "#181C32"
        },
        "light": {
          "white": "#ffffff",
          "primary": "#E1F0FF",
          "secondary": "#EBEDF3",
          "success": "#C9F7F5",
          "info": "#EEE5FF",
          "warning": "#FFF4DE",
          "danger": "#FFE2E5",
          "light": "#F3F6F9",
          "dark": "#D6D6E0"
        },
        "inverse": {
          "white": "#ffffff",
          "primary": "#ffffff",
          "secondary": "#3F4254",
          "success": "#ffffff",
          "info": "#ffffff",
          "warning": "#ffffff",
          "danger": "#ffffff",
          "light": "#464E5F",
          "dark": "#ffffff"
        }
      },
      "gray": {
        "gray-100": "#F3F6F9",
        "gray-200": "#EBEDF3",
        "gray-300": "#E4E6EF",
        "gray-400": "#D1D3E0",
        "gray-500": "#B5B5C3",
        "gray-600": "#7E8299",
        "gray-700": "#5E6278",
        "gray-800": "#3F4254",
        "gray-900": "#181C32"
      }
    },
    "font-family": "Poppins"
  };
</script>
<!--end::Global Config-->
<!--begin::Global Theme Bundle(used by all pages)-->
<script src="{{asset('board/assets/plugins/global/plugins.bundle.js')}}"></script>
<script src="{{asset('board/assets/plugins/custom/prismjs/prismjs.bundle.js')}}"></script>
<script src="{{asset('board/assets/js/scripts.bundle.js')}}"></script>
<!--end::Global Theme Bundle-->
<!--begin::Page Vendors(used by this page)-->
<!--end::Page Vendors-->
<!--begin::Page Scripts(used by this page)-->
<!--begin::Page Scripts(used by this page)-->
<script src="{{asset('board/assets/plugins/custom/datatables/datatables.bundle.js')}}"></script>


<script src="{{asset('board/assets/js/pages/crud/forms/widgets/select2.js')}}"></script>

<script src="{{asset('board/assets/plugins/custom/ckeditor/ckeditor-classic.bundle.js')}}"></script>



<!--end::Page Scripts-->


@livewireScripts

<script>
  var selected_all_lists = [];
  var last_updated_policy_id = "";

  var auth_user_type = "";





  //alert("gg");

  var permissions = [];


  $(document).ready(function() {

    $.ajax({ 
      async:false,
      type: "GET",
url:$("#get_user_permissions").val(), 
success :function(data){
      
      permissions = data;

      console.log(permissions);
    }});

    toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-top-left",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }



    Livewire.on('SuccessToast',text=>{
        toastr.success(text);
    });

    Livewire.on('FailedToast',text=>{
        toastr.error(text);
    });


    Livewire.on("ErrorMessage", function(message) {

      alert(message);

    });


    Livewire.on("CloseModal",function(){

      $(".modal").modal('hide');

    });


    Livewire.on("SelectPickerReFresh", function(message) {

      $(document).find(".selectpicker").selectpicker();

    });


    $(document).on('changed.bs.select', ".selectpicker", function(e, clickedIndex, isSelected, previousValue) {

      var new_value = $(this).selectpicker('val');

      if (clickedIndex!=null && previousValue[0] == "all" && new_value[0] != "all") {

        $(this).selectpicker('val', []);

        return;
      }

      if (clickedIndex !== null) {
        var value = $(e.target).find("option").eq(clickedIndex).attr("value");
        if (value == "all") {


          if (isSelected == true) {



            $(this).selectpicker('selectAll');

          }
        }
      }




    });

  });



  function Edit(id,event_name){

    Livewire.emit(event_name,id);


  }

  

  function Delete(id,modal_class){

    $("."+modal_class).modal('show');
    $("."+modal_class).find('.confirm_delete').attr('data-id',id);
    
  }


  function ConfirmDelete(e){

    var event_name = $(e.target).attr("data-livewire-event-name");
    var id = $(e.target).attr("data-id");
    Livewire.emit(event_name,id);

  }   

  function GetQueryParameters() {

    var a = window.location.search.substr(1).split('&');
    if (a == "") return {};
    var b = {};
    for (var i = 0; i < a.length; ++i) {
      var p = a[i].split('=');
      if (p.length != 2) continue;
      b[p[0]] = decodeURIComponent(p[1].replace(/\+/g, " "));
    }
    return b;
  }

  function add_value_to_array_or_delete_if_exist(arr, value) {
    if (arr.indexOf(value) == -1) {
      arr.push(value);
    } else {
      for (var i = 0; i < arr.length; i++) {

        if (arr[i] == value) {
          arr.splice(i, 1);
          break;
        }
      }
    }
    return arr;
  }








  function copy_to_clipboard(id) {
    // Get the text field
    var copyText = document.getElementById(id);


    // Copy the text inside the text field
    navigator.clipboard.writeText(copyText.innerText);

  }

  
  $(document).on("click", ".trigger_file_upload", function() {

    $("#" + $(this).attr('data-id')).click();

  });

  
  $(document).on("click", ".export_to_drive", function() {

    var event_name = $(this).attr('data-event_name'); 
  
    Livewire.emit(event_name,checkboxes_ids);

  });

  var sidebar_link = $("meta[name=url]").attr("content");

  $(".menu-item").each(function(){

    if($(this).hasClass("menu-item-submenu")){


      $(this).find(".menu-submenu").each(function(){

        $(this).find(".menu-item").each(function(){

        
          if($(this).find("a").attr("href") == sidebar_link){

            $(this).addClass("menu-item-open");
            $(this).parent().parent().attr("style","");
            $(this).parent().parent().parent().addClass("menu-item-open");
         
          }

        });


      });
    }
    else{

      
      if($(this).find("a").attr("href") == sidebar_link){
        $(this).addClass("menu-item-open");
      }

    }

  });

  
  
</script>



<script type="module">
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.0.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/10.0.0/firebase-analytics.js";
  import {getMessaging, getToken , onMessage } from "https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging.js"

  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional

  
  
function SetDeviceToken(token){
    $.ajax({
        type: 'POST',
        url: $(".set_device_token_url").val(),
        data: {
            _token:$("meta[name=csrf-token]").attr("content"),
            device_token:token
        },
        dataType: 'json',
        success: function(data) {      
          
          console.log("Token Set");
        },
        error: function(data) {}
    });
  }
  const firebaseConfig = {
    apiKey: "AIzaSyAXrnxyTpwPNRUgL84Pz07q4ioaKzuJuhQ",
    authDomain: "orderatak2023.firebaseapp.com",
    projectId: "orderatak2023",
    storageBucket: "orderatak2023.appspot.com",
    messagingSenderId: "21661379160",
    appId: "1:21661379160:web:f41bef4b4eb6ff87d7f82d",
    measurementId: "G-MJDLR8S3NQ"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);


  
const messaging = getMessaging(app);
// Add the public key generated from the console here.


getToken(messaging, { vapidKey: 'BNf8-1q94nzIXP3GMaGl41Xy1Udbj-545CJxvzkeyitnv1QeehnR6SMiDRvyrDV_DcHlV5MdVSUoKVy6K2Qy97g' }).then((currentToken) => {
    if (currentToken) {

      var sidebar_link = $("meta[name=url]").attr("content");

      if(sidebar_link.indexOf("home")!=-1){


        SetDeviceToken(currentToken);

      }
    } else {
      // Show permission request UI
      console.log('No registration token available. Request permission to generate one.');
      // ...
    }
  }).catch((err) => {
    console.log('An error occurred while retrieving token. ', err);
    // ...
  });


//

onMessage(messaging,(payload) => {
  alert('Message received. ', payload);
  // ...
});

</script>
@stack('datatable_scripts')

