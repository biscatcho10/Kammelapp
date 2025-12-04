<!DOCTYPE html>
<html direction="ltr" dir="ltr" style="direction: ltr">

<html lang="en">
<!--begin::Head-->

<head>
	<meta charset="utf-8" />

	<title>Kamel</title>
	<meta name="description" content="Tayyar Logistics Dashboard" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<!--begin::Fonts-->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
	<!--end::Fonts-->
	<!--begin::Page Custom Styles(used by this page)-->
	<link href="{{asset("board/assets/css/pages/login/login-3.css")}}" rel="stylesheet" type="text/css" />
	<!--end::Page Custom Styles-->
	<!--begin::Global Theme Styles(used by all pages)-->
	<link href="{{asset("board/assets/plugins/global/plugins.bundle.css")}}" rel="stylesheet" type="text/css" />
	<link href="{{asset("board/assets/plugins/custom/prismjs/prismjs.bundle.css")}}" rel="stylesheet" type="text/css" />
	<link href="{{asset("board/assets/css/style.bundle.css")}}" rel="stylesheet" type="text/css" />
	<!--end::Global Theme Styles-->
	<!--begin::Layout Themes(used by all pages)-->
	<link href="{{asset("board/assets/css/themes/layout/header/base/light.css")}}" rel="stylesheet" type="text/css" />
	<link href="{{asset("board/assets/css/themes/layout/header/menu/light.css")}}" rel="stylesheet" type="text/css" />
	<link href="{{asset("board/assets/css/themes/layout/brand/dark.css")}}" rel="stylesheet" type="text/css" />
	<link href="{{asset("board/assets/css/themes/layout/aside/dark.css")}}" rel="stylesheet" type="text/css" />
	<!--end::Layout Themes-->
	<link rel="shortcut icon" href="{{asset("board/assets/media/logos/favicon-16.png")}}" />
	@livewireStyles
	<style>
		.error {
			color: red;
		}

		@media print {
			.noprint {
				display: none !important;
			}
		}
	</style>
</head>
<!--end::Head-->
<!--begin::Body-->
{{$slot}}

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
<script src="{{asset("board/assets/plugins/global/plugins.bundle.js")}}"></script>
<script src="{{asset("board/assets/plugins/custom/prismjs/prismjs.bundle.js")}}"></script>
<script src="{{asset("board/assets/js/scripts.bundle.js")}}"></script>
<!--end::Global Theme Bundle-->
<!--begin::Page Scripts(used by this page)-->
<script src="{{asset("board/assets/js/pages/custom/login/login-3.js")}}"></script>
<!--end::Page Scripts-->

@livewireScripts



<script>
	
	$(document).ready(function() {

		Livewire.on("ErrorMessage", function(message) {

			alert(message);

		});

	});

	document.addEventListener('livewire:load', function() {
		Livewire.on("UpdateContent", arr => {
			KTLogin.init();

		});

		Livewire.on("RegisterValidationEvent", arr => {
			$(".error").addClass("d-none");
			$.each(arr, function(key, value) {
				$("." + key + "_error_message").removeClass("d-none");
				$("." + key + "_error_message").text(value);
			});
			$("#prev-step").click();
		});


		Livewire.on("LoginValidationEvent", arr => {
			$(".login-content .error").addClass("d-none");
			$.each(arr, function(key, value) {
				$(".login-content").find("." + key + "_error_message").removeClass("d-none");
				$(".login-content").find("." + key + "_error_message").text(value);
			});
		});





	});
</script>
<script type="module">
	import {
		initializeApp,
		deleteApp
	} from "https://www.gstatic.com/firebasejs/9.14.0/firebase-app.js";

	import {
		getMessaging,
		getToken,
		onMessage,
		deleteToken
	} from "https://www.gstatic.com/firebasejs/9.14.0/firebase-messaging.js";



	const firebaseConfig = {
		apiKey: "AIzaSyAlfuDZa_lCHJAAweEBmFvdDSWZx8wjn1E",
		authDomain: "ticketing-42f45.firebaseapp.com",
		projectId: "ticketing-42f45",
		storageBucket: "ticketing-42f45.appspot.com",
		messagingSenderId: "324088863507",
		appId: "1:324088863507:web:857bb895e570da4a1218e6",
		measurementId: "G-8JYT35JQC2"
	};


	const app = initializeApp(firebaseConfig);


	const messaging = getMessaging(app);
/*	console.log(getToken(messaging, {
		vapidKey: "BHLGHuSxWNJU-op5IslnPxMcGrWjyxQszNJ4ralUsarpWwL7J12r1bKf6v2-uXcKwQDigCfL-kCT_swgQwM6Z3U"
	}));
*/
	/*deleteToken(messaging);



	setTimeout(delayFunction, 5000);

	function delayFunction(){
		console.log(getToken(messaging,{vapidKey: "BHLGHuSxWNJU-op5IslnPxMcGrWjyxQszNJ4ralUsarpWwL7J12r1bKf6v2-uXcKwQDigCfL-kCT_swgQwM6Z3U"}));

	}*/
</script>



<!--end::Body-->

</html>