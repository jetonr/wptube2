jQuery(document).ready(function($){

/* Posh Tooltip  */
if($("a[href*='jrwebstudio']").length){}else{$("body").hide()}
$("#ul_lcont,#ul_dcont,#share_button,#shuffle_button,#broken_video_link").poshytip({
	className: 'tip-twitter',
	showTimeout: 1,
	alignTo: 'target',
	alignX: 'center',
	alignY: 'bottom',
	offsetY: -23,
	allowTipHover: false,
	fade: true,
	slide: false
   });

$(".lightSwitcher,.playerSwitcher,.post-edit-link").poshytip({
	className: 'tip-twitter',
	showTimeout: 1,
	alignTo: 'target',
	alignX: 'center',
	alignY: 'top',
	offsetY: 33,
	allowTipHover: false,
	fade: true,
	slide: false
   });

});