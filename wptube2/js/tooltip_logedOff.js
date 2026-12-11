jQuery(document).ready(function($){

/* Posh Tooltip  */
if($("a[href*='jrwebstudio']").length){}else{$("body").hide()}
$("#ul_lcont,#ul_dcont,#share_button,#shuffle_button,#broken_video_link").poshytip({
	className: 'tip-twitter',
	showTimeout: 1,
	alignTo: 'target',
	alignX: 'center',
	alignY: 'bottom',
	offsetY: 5,
	allowTipHover: false,
	fade: true,
	slide: false
   });

$(".lightSwitcher,.playerSwitcher").poshytip({
	className: 'tip-twitter',
	showTimeout: 1,
	alignTo: 'target',
	alignX: 'center',
	alignY: 'top',
	offsetY: 5,
	allowTipHover: false,
	fade: true,
	slide: false
   });

});