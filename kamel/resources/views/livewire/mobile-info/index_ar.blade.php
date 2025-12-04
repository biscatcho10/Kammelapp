<div>

    <div wire:loading>
        <div class="modal-backdrop fade show">
            <div class="my_loader"></div>
        </div>
    </div>

    @if($modal_backdrop==1)
    <div class="modal-backdrop fade show"></div>
    @endif
    <input class="search_input d-none" value="{{$search}}">


    <style>
        .dropdown-item span {
            padding-right: 10px;
        }

        .advanced_search_button_span {
            margin-right: 10px;
        }

        .tab-pane {
            padding-top: 25px;
        }

        .dataTables_paginate {
            display: none;

        }

        .dt-buttons {
            display: none;
        }
    </style>












<div class="content d-flex flex-column flex-column-fluid" id="kt_content">


    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-1">
                <!--begin::Page Heading-->
                <div class="d-flex align-items-baseline flex-wrap mr-5">
                    <!--begin::Page Title-->
                    <h5 class="text-dark font-weight-bold my-1 mr-5"> اعدادات</h5>
                    <!--end::Page Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                        <li class="breadcrumb-item text-muted">
                            <a href="" class="text-muted"> تطبيق الموبايل</a>
                        </li>

                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page Heading-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                
                <div class="card-body">
                    
                <form>

                <h3 class="card-title p-3 mt-2" style="background-color: #f3f3f3;">
                    <i class="icon-xl far fa-user"></i> <span class="ml-2">Contact Us</span>
                </h3>


                
                <div class="form-row customer_row">

                
    
                <div class="col-md-6 mb-3 trigger_file_upload" data-id="img_div">
                    <label></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">صورة تواصل معنا 
                            <span class="astric">*</span>
                            </span>
                        </div>
                        <input type="text" class="form-control" readonly placeholder="اضغط لرفع صورة">

                    </div>



                    @if($old_contact_us_photo!=null)
                    <a target="_blank" onclick="event.stopPropagation();" href="{{$old_contact_us_photo}}"> اضغط هنا لتحميل الصورة</a>

                    @endif
                    @error('photo') <span class="error">{{ $message }}</span> @enderror

                    </div>
                    <input type="file" class="form-control d-none" id="img_div" wire:model.defer="contact_us_photo">






                    <div class="col-md-12 mb-3">
                        <label for="validationDefaultUsername"></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">تواصل معنا En
                                    <span class="astric">*</span>

                                </span>
                            </div>
                            <textarea id="kt-ckeditor-1" rows="10" class="form-control" placeholder="ادخل نص تواصل معنا" value="{{$contact_us_details_en}}" > {{$contact_us_details_en}}</textarea>

                        </div>
                        @error('contact_us_details_en') <span class="error">{{ $message }}</span> @enderror


                    </div>


                    <div class="col-md-12 mb-3">
                        <label for="validationDefaultUsername"></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">تواصل معنا Ar
                                    <span class="astric">*</span>

                                </span>
                            </div>
                            <textarea id="kt-ckeditor-2" style="direction: rtl;" rows="10" class="form-control" placeholder="ادخل نص تواصل معنا" value="{{$contact_us_details_ar}}">{{$contact_us_details_ar}}</textarea>

                        </div>
                        @error('contact_us_details_ar') <span class="error">{{ $message }}</span> @enderror


                    </div>



                    <h3 class="card-title p-3 mt-8 mb-8 col-12" style="background-color: #f3f3f3;">
                        <i class="icon-xl far fa-user"></i> <span class="ml-2">عنا</span>
                    </h3>

                    <div class="col-md-12 mb-3">
                        <label for="validationDefaultUsername"></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">عنا En
                                    <span class="astric">*</span>

                                </span>
                            </div>
                            <textarea id="kt-ckeditor-3" rows="10" class="form-control" placeholder="ادخل نص عنا" value="{{$about_us_details_en}}">{{$about_us_details_en}}</textarea>

                        </div>
                        @error('about_us_details_en') <span class="error">{{ $message }}</span> @enderror


                    </div>


                    <div class="col-md-12 mb-3">
                        <label for="validationDefaultUsername"></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">عنا Ar
                                    <span class="astric">*</span>

                                </span>
                            </div>
                            <textarea id="kt-ckeditor-4"  style="direction: rtl;" rows="10" class="form-control" placeholder="ادخل نص عنا" value="{{$about_us_details_ar}}">{{$about_us_details_ar}}</textarea>

                        </div>
                        @error('about_us_details_ar') <span class="error">{{ $message }}</span> @enderror


                    </div>



                    

                <h3 class="card-title p-3 mt-8 mb-8 col-12" style="background-color: #f3f3f3;">
                    <i class="icon-xl far fa-user"></i> <span class="ml-2">عدد اللاعبين والنقاط</span>
                </h3>


                                        
                <div class="col-md-6 mb-3">
                    <label></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">عدد لاعبين قائمة افضل اللاعبين 
                            <span class="astric">*</span>
                            </span>
                        </div>
                        <input type="text" class="form-control" wire:model.defer="max_no_of_best_players" placeholder="ادخل عدد القائمة">

                    </div>

                </div>

                                                        
                <div class="col-md-6 mb-3">
                    <label></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">عدد النقاط المستبدلة بالكوبون 
                            <span class="astric">*</span>
                            </span>
                        </div>
                        <input type="text" class="form-control" wire:model.defer="points_to_redeem" placeholder="ادخل عدد النقاط">

                    </div>

                </div>




                <h3 class="card-title p-3 mt-8 mb-8 col-12" style="background-color: #f3f3f3;">
                    <i class="icon-xl far fa-user"></i> <span class="ml-2">مواضيع تواصل معنا</span>
                </h3>




                @for($i=0;$i<sizeof($contact_us_topics);$i++)
                
                <div class="col-md-5 mb-3">
                        <label for="validationDefaultUsername"></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">موضوع En {{$i+1}}
                            <span class="astric">*</span>

                                </span>
                            </div>
                            <textarea  style="direction: rtl;" rows="3" class="form-control" placeholder="ادخل موضوع" wire:model.defer="contact_us_topics.{{$i}}.title_en">{{$contact_us_topics[$i]['title_en']}}</textarea>

                        </div>

                </div>

                                
                
                <div class="col-md-5 mb-3">
                        <label for="validationDefaultUsername"></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">موضوع Ar {{$i+1}}
                                    <span class="astric">*</span>

                                </span>
                            </div>
                            <textarea  style="direction: rtl;" rows="3" class="form-control" placeholder="ادخل موضوع" wire:model.defer="contact_us_topics.{{$i}}.title_ar">{{$contact_us_topics[$i]['title_ar']}}</textarea>

                        </div>
                        @error('contact_us_topic') <span class="error">{{ $message }}</span> @enderror


                </div>

                
                @if($i==sizeof($contact_us_topics)-1)
                <div class="col-md-2 mb-3" style="display: flex; max-height: 37px; margin-top: 55px;">

                     <button type="button" class="btn btn-primary ml-3" wire:click="IncreaseNoOfTopics">
                            <i style="padding-left: 0;" class="icon-xl fas fa-plus"></i>
                     </button>

                </div>
                @else

                <div class="col-md-2 mb-3" style="display: flex; max-height: 37px; margin-top: 55px;">

                    <button type="button" class="btn btn-danger ml-3" wire:click="DeleteTopic({{$i}})">
                        <i style="padding-left: 0;" class="icon-xl fas fa-minus"></i>
                    </button>

                </div>

                @endif

                @endfor



                                    <div class="col-md-12 mt-5" style="display: flex; justify-content: end;">


                                     <button type="button" class="btn btn-primary ml-3 save" >
                                            حفظ
                                        </button>

                                    </div>



                    </form>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>

    <script>


var contact_us_details_en,contact_us_details_ar,about_us_details_en,about_us_details_ar,max_no_of_best_players;
var KTCkeditor = function () {    
    // Private functions



    var demos = function () {
        ClassicEditor
			.create( document.querySelector( '#kt-ckeditor-1' ) )
			.then(editor => {
                editor.model.document.on('change:data', () => {
                    contact_us_details_en = editor.getData();
                })
            })
			.catch( error => {
				console.error( error );
			} );

		ClassicEditor
			.create( document.querySelector( '#kt-ckeditor-2' ) )
			.then(editor => {
                editor.model.document.on('change:data', () => {
                    contact_us_details_ar = editor.getData();
                })
            })
			.catch( error => {
				console.error( error );
			} );

		ClassicEditor
			.create( document.querySelector( '#kt-ckeditor-3' ) )
			.then(editor => {
                editor.model.document.on('change:data', () => {
                    about_us_details_en = editor.getData();

                })
            })
			.catch( error => {
				console.error( error );
			} );

		ClassicEditor
			.create( document.querySelector( '#kt-ckeditor-4' ) )
			.then(editor => {
                editor.model.document.on('change:data', () => {
                    about_us_details_ar = editor.getData();

                })
            })
			.catch( error => {
				console.error( error );
			} );


  
  
        }

    return {
        // public functions
        init: function() {
            demos(); 
        }
    };
}();

// Initialization
document.addEventListener('livewire:load', function() {

   
    KTCkeditor.init();


    contact_us_details_en = @this.contact_us_details_en;
    contact_us_details_ar = @this.contact_us_details_ar;
    about_us_details_en = @this.about_us_details_en;
    about_us_details_ar = @this.about_us_details_ar;
    max_no_of_best_players = @this.max_no_of_best_players;


      
    $(document).on("click",".save",function(){

        var obj = {};

        obj["contact_us_details_en"] = contact_us_details_en; 
        obj["contact_us_details_ar"] = contact_us_details_ar; 
        obj["about_us_details_en"] = about_us_details_en; 
        obj["about_us_details_ar"] = about_us_details_ar; 
        obj["max_no_of_best_players"] = max_no_of_best_players; 


        Livewire.emit("SaveEditedInfo",obj);


    });
   
    Livewire.on("TableUpdated",function(){

        KTCkeditor.init();

    });
});


    </script>
</div>