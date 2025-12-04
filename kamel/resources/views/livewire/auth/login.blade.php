
<div style="height: 100%;">
    <div wire:loading>
        <div class="modal-backdrop fade show">
            <div class="my_loader"></div>
        </div>
    </div>

    @if($type=="Login")
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root" style="height: 100%">
			<!--begin::Login-->
			<div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid">
				<!--begin::Aside-->
				<div class="login-aside d-flex flex-column flex-row-auto">
					<!--begin::Aside Top-->
					<div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
						<!--begin::Aside header-->
						<a href="#" class="login-logo text-center  pb-10">
							<img src="{{asset("board/assets/media/logos/logo-400.png")}}" class="max-h-200px" alt="" />
						</a>
						<!--end::Aside header-->
					</div>
					<!--end::Aside Top-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="login-content flex-row-fluid d-flex flex-column p-10">
					
					<!--begin::Wrapper-->
					<div class="d-flex flex-row-fluid flex-center">
						<!--begin::Signin-->
						<div class="login-form">
							<!--begin::Form-->
							<form class="form" id="kt_login_singin_form" action="">
								<!--begin::Title-->
								<div class="pb-5 pb-lg-15">
									<h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg">Login</h3>
									<div class="text-muted font-weight-bold font-size-h4">
								</div>
								<!--begin::Title-->
								<!--begin::Form group-->
								<div class="form-group">
                                    <label class="font-size-h6 font-weight-bolder text-dark">Email</label>
									<input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="text" wire:model.defer="login_email" autocomplete="off" dir="ltr" />
                                    @error('login_email') <span class="error">{{ $message }}</span> @enderror

								</div>
								<!--end::Form group-->
								<!--begin::Form group-->
								<div class="form-group">
									<div class="d-flex justify-content-between mt-n5">
										<label class="font-size-h6 font-weight-bolder text-dark pt-5">Password</label>
										<a wire:click="$set('type','ForgetPassword')" class="text-primary font-size-h6 font-weight-bolder text-hover-primary pt-5">Forget Password ?</a>

									</div>
									<input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="password" wire:model.defer="login_password" autocomplete="off"  dir="ltr" />
                                    @error('login_password') <span class="error">{{ $message }}</span> @enderror

								</div>
								<!--end::Form group-->
								<!--begin::Action-->

								<div class="form-group mb-3">
									<input type="checkbox" name="remember" wire:model.defer="remember_me" >
									<label for="remember">Remember Me</label>
								</div>
									
								<div class="pb-lg-0 pb-5">
									<button type="button" wire:click="Login()" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3">Login</button>
								</div>
								<!--end::Action-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Signin-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
		<!--end::Main-->
	</body>
	@elseif($type=="EmailSent")
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root" style="height: 100%">
			<!--begin::Login-->
			<div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid" id="email_sent" wire:ignore>
				<!--begin::Aside-->
				<div class="login-aside d-flex flex-column flex-row-auto">
					<!--begin::Aside Top-->
					<div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
						<!--begin::Aside header-->
						<a href="#" class="login-logo text-center  pb-10">
							<img src="{{asset("board/assets/media/logos/logo-400.png")}}" class="max-h-300px" alt="" />
						</a>
						<!--end::Aside header-->
					</div>
					<!--end::Aside Top-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="login-content flex-row-fluid d-flex flex-column p-10">
					
					<!--begin::Wrapper-->
					<div class="d-flex flex-row-fluid flex-center">
						<!--begin::Signin-->
						<div class="login-form">
							<!--begin::Form-->
							<form class="form" id="kt_login_singin_form" action="">
								<!--begin::Title-->
								
								<!--begin::Title-->
								<!--begin::Form group-->
								<div class="form-group">

								</div>
								<!--end::Form group-->
								<!--begin::Form group-->
								<div class="form-group">

									<div class="pb-5 pb-lg-15">
										<h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg">لقد تم ارسال تعليمات اعادة تعيين كلمة المرور الي السحاب التالي</h3>
										<div class="text-muted font-weight-bold font-size-h4">{{$this->email}}
									</div>
								</div>
								<!--end::Form group-->
								<!--begin::Action-->
								<div class="pb-lg-0 pb-5">
									<button type="button" wire:click="LoginView()" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3">تسجيل دخول</button>
								
								</div>
								<!--end::Action-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Signin-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
		<!--end::Main-->
	</body>
	@elseif($type=="ForgetPassword")
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root" style="height: 100%">
			<!--begin::Login-->
			<div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid" id="forget_password" wire:ignore>
				<!--begin::Aside-->
				<div class="login-aside d-flex flex-column flex-row-auto">
					<!--begin::Aside Top-->
					<div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
						<!--begin::Aside header-->
						<a href="#" class="login-logo text-center  pb-10">
							<img src="{{asset("board/assets/media/logos/logo-400.png")}}" class="max-h-300px" alt="" />
						</a>
						<!--end::Aside header-->
					</div>
					<!--end::Aside Top-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="login-content flex-row-fluid d-flex flex-column p-10">
					
					<!--begin::Wrapper-->
					<div class="d-flex flex-row-fluid flex-center">
						<!--begin::Signin-->
						<div class="login-form">
							<!--begin::Form-->
							<form class="form" id="kt_login_singin_form" action="">
								<!--begin::Title-->
								<div class="pb-5 pb-lg-15">
									<h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg"> طلب اعادة تعيين كلمة السر </h3>
								</div>
								<!--begin::Title-->
								<!--begin::Form group-->
								<div class="form-group">
									<label class="font-size-h6 font-weight-bolder text-dark">البريد الاليكتروني</label>
									<input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="text" wire:model.defer="email" autocomplete="off" />
									<span class="email_error_message error d-none"></span>
									<span class="invalid_message error d-none"></span>

								</div>
								<!--end::Form group-->
						
						
								<!--begin::Action-->
								<div class="pb-lg-0 pb-5">
									<button type="button" wire:click="ResetPassword()" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3"> اعادة تعيين</button>
									<button type="button" class="btn btn-light-primary font-weight-bolder px-8 py-4 my-3 font-size-lg" wire:click="LoginView()">
							            الغاء
									</button>
								</div>
								<!--end::Action-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Signin-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
		<!--end::Main-->
	</body>
	@elseif($type=="ChangePassword")
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root" style="height: 100%">
			<!--begin::Login-->
			<div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid" id="reset_password" wire:ignore>
				<!--begin::Aside-->
				<div class="login-aside d-flex flex-column flex-row-auto">
					<!--begin::Aside Top-->
					<div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
						<!--begin::Aside header-->
						<a href="#" class="login-logo text-center  pb-10">
							<img src="{{asset("board/assets/media/logos/logo-400.png")}}" class="max-h-300px" alt="" />
						</a>
						<!--end::Aside header-->
					</div>
					<!--end::Aside Top-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="login-content flex-row-fluid d-flex flex-column p-10">
					
					<!--begin::Wrapper-->
					<div class="d-flex flex-row-fluid flex-center">
						<!--begin::Signin-->
						<div class="login-form">
							<!--begin::Form-->
							<form class="form" id="kt_login_singin_form" action="">
								<!--begin::Title-->
								<div class="pb-5 pb-lg-15">
									<h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg"> طلب اعادة تعيين كلمة السر </h3>
								</div>
								<!--begin::Title-->
								<!--begin::Form group-->
								<div class="form-group">
									<label class="font-size-h6 font-weight-bolder text-dark">البريد الاليكتروني</label>
									<input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="text" wire:model.defer="email" autocomplete="off" />
									<span class="email_error_message error d-none"></span>
									<span class="invalid_message error d-none"></span>
								</div>
								<!--end::Form group-->

								<!--begin::Form group-->
								<div class="form-group">
									<label class="font-size-h6 font-weight-bolder text-dark"> كلمة السر</label>
									<input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="text" wire:model.defer="password" autocomplete="off" />
									<span class="password_error_message error d-none"></span>
								</div>
								<!--end::Form group-->


								
								<!--begin::Form group-->
								<div class="form-group">
									<label class="font-size-h6 font-weight-bolder text-dark"> تأكيد كلمة السر</label>
									<input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="text" wire:model.defer="password_confirmation" autocomplete="off" />
									<span class="password_confirmation_error_message error d-none"></span>
								</div>
								<!--end::Form group-->
								

								
						
								<!--begin::Action-->
								<div class="pb-lg-0 pb-5">
									<button type="button" wire:click="ChangePassword()" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3"> اعادة تعيين</button>
								</div>
								<!--end::Action-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Signin-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
		<!--end::Main-->
	</body>
    @else
    <body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root" style="height: 100%;">
			<!--begin::Login-->
			<div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid wizard" id="kt_login" wire:ignore>
				<!--begin::Aside-->
				<div class="login-aside d-flex flex-column flex-row-auto">
					<!--begin::Aside Top-->
					<div class="d-flex flex-column-auto flex-column pt-15 px-30">
						<!--begin::Aside header-->
						<a href="#" class="login-logo py-6">
							<img src="assets/media/logos/logo-1.png" class="max-h-70px" alt="" />
						</a>
						<!--end::Aside header-->
						<!--begin: Wizard Nav-->
						<div class="wizard-nav pt-5 pt-lg-30">
							<!--begin::Wizard Steps-->
							<div class="wizard-steps">
								<!--begin::Wizard Step 1 Nav-->
								<div class="wizard-step" data-wizard-type="step" data-wizard-state="current">
									<div class="wizard-wrapper">
										<div class="wizard-icon">
											<i class="wizard-check ki ki-check"></i>
											<span class="wizard-number">1</span>
										</div>
										<div class="wizard-label">
											<h3 class="wizard-title">تفاصيل الحساب</h3>
											<div class="wizard-desc">ادخل بيانات المستخدم</div>
										</div>
									</div>
								</div>
								<!--end::Wizard Step 1 Nav-->
								<!--begin::Wizard Step 2 Nav-->
								<div class="wizard-step" data-wizard-type="step">
									<div class="wizard-wrapper">
										<div class="wizard-icon">
											<i class="wizard-check ki ki-check"></i>
											<span class="wizard-number">2</span>
										</div>
										<div class="wizard-label">
											<h3 class="wizard-title">تفاصيل الشركة</h3>
											<div class="wizard-desc">ادخل بيانات الشركة</div>
										</div>
									</div>
								</div>
								<!--end::Wizard Step 2 Nav-->
							
								<!--end::Wizard Step 4 Nav-->
							</div>
							<!--end::Wizard Steps-->
						</div>
						<!--end: Wizard Nav-->
					</div>
					<!--end::Aside Top-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="login-content flex-column-fluid d-flex flex-column p-10">
					<!--begin::Wrapper-->
					<div class="d-flex flex-row-fluid flex-center">
						<!--begin::Signin-->
						<div class="login-form login-form-signup">
							<!--begin::Form-->
							<form class="form" novalidate="novalidate" id="kt_login_signup_form">
								<!--begin: Wizard Step 1-->
								<div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
									<!--begin::Title-->
									<div class="pb-10 pb-lg-15">
										<h3 class="font-weight-bolder text-dark display5">انشاء حساب جديد</h3>
										<div class="text-muted font-weight-bold font-size-h4"> لديك حساب بالفعل
										<a wire:click="LoginView()" class="text-primary font-weight-bolder">تسجيل دخول</a></div>
									</div>
									<!--begin::Title-->
									
									<!--begin::Row-->
									<div class="row">
										
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">الاسم الاول</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" wire:model.defer="fname" placeholder="الاسم الاول" />
												<span class="fname_error_message error d-none"></span>

											</div>
											<!--end::Input-->
										</div>
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">الاسم الاخير</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6"wire:model.defer="lname" placeholder="الاسم الاخير"  />
												<span class="lname_error_message error d-none"></span>

											</div>
											<!--end::Input-->
										</div>
									</div>
									<!--end::Row-->
									
									<!--begin::Row-->
									<div class="row">
										
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">رقم الهاتف</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" wire:model.defer="phone1" placeholder="رقم الهاتف" />
												<span class="phone1_error_message error d-none"></span>

											</div>
											<!--end::Input-->
										</div>
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">البريد الاليكتروني</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" placeholder="البريد الاليكتروني" wire:model.defer="email" />
												<span class="email_error_message error d-none"></span>

											</div>
											<!--end::Input-->
										</div>
									</div>
									<!--end::Row-->


								</div>
								<!--end: Wizard Step 1-->
								<!--begin: Wizard Step 2-->
								<div class="pb-5" data-wizard-type="step-content">
									<!--begin::Title-->
									<div class="pt-lg-0 pt-5 pb-15">
										<h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg">تفاصيل الشركة</h3>
									</div>
									<!--begin::Title-->
									<!--begin::Row-->
									<div class="row">
										
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">اسم الشركة</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" placeholder="اسم الشركة" wire:model.defer="commercial_name" />
												<span class="commercial_name_error_message error d-none"></span>

											</div>
											<!--end::Input-->
										</div>
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">العنوان</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" placeholder="عنوان الشركة" wire:model.defer="headquarter_adress" />
												<span class="headquarter_adress_error_message error d-none"></span>

											</div>
											<!--end::Input-->
										</div>
									</div>
									<!--end::Row-->

									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-12">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">لوجو الشركة</label>

												<input type="file" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" accept=".png, .jpg, .jpeg" wire:model.defer="logo" placeholder="لوجو الشركة" />
											</div>
											<!--end::Input-->
										</div>
									</div>
									<!--end::Row-->


									
									<!--begin::Row-->
									<div class="row">
										
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">كلمة السر</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" placeholder="كلمة السر" wire:model.defer="password" />
												<span class="password_error_message error d-none"></span>

											</div>
											<!--end::Input-->
										</div>
										<div class="col-xl-6">
											<!--begin::Input-->
											<div class="form-group">
												<label class="font-size-h6 font-weight-bolder text-dark">تأكيد كلمة السر</label>
												<input type="text" class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" placeholder="تأكيد كلمة السر" wire:model.defer="password_confirmation" />
											</div>
											<!--end::Input-->
										</div>
									</div>
									<!--end::Row-->
				
								</div>
								<!--end: Wizard Step 2-->
							
								<!--begin: Wizard Actions-->
								<div class="d-flex justify-content-between pt-3">
									<div class="mr-2">
										<button type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pl-6 pr-8 py-4 my-3 mr-3" data-wizard-type="action-prev" id="prev-step">
										<span class="svg-icon svg-icon-md mr-1">
											
											<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24" />
													<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
													<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span>السابق</button>
									</div>
									<div>
										<button class="btn btn-primary font-weight-bolder font-size-h6 pl-5 pr-8 py-4 my-3" data-wizard-type="action-submit" wire:click="Register()">تسجيل
										<span class="svg-icon svg-icon-md ml-2">
											
								
											<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Left-2.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24" />
													<rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000)" x="14" y="7" width="2" height="10" rx="1" />
													<path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997)" />
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span></button>
										<button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-next">التالي
										<span class="svg-icon svg-icon-md ml-1">

											<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Left-2.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24" />
													<rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000)" x="14" y="7" width="2" height="10" rx="1" />
													<path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997)" />
												</g>
											</svg>
											<!--end::Svg Icon-->
										</span></button>
									</div>
								</div>
								<!--end: Wizard Actions-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Signin-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
		<!--end::Main-->
	</body>
    @endif



</div>
    