/*-----------------------------------------------------------------------------------*/
/* Global JS - Fire up Jquery JS
/*-----------------------------------------------------------------------------------*/
jQuery(document).ready(function ($) {

    /* Disable Select for Buttons */
    if ($.browser.msie) {
        $('.unselectable').find('*').attr('unselectable', 'on');
    }
    /* Ajaxified Comments */
    var commentform = $('#commentform'); // find the comment form
    commentform.prepend('<div id="comment-status" ></div>'); // add info panel before the form to provide feedback or errors
    var statusdiv = $('#comment-status'); // define the infopanel

    commentform.submit(function () {
        //serialize and store form data in a variable
        var formdata = commentform.serialize();
        //Add a status message
        statusdiv.html('<p>Processing...</p>');
        //Extract action URL from commentform
        var formurl = commentform.attr('action');
        //Post Form with data
        $.ajax({
            type: 'post',
            url: formurl,
            data: formdata,
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                statusdiv.html('<p class="wdpajax-error" >You might have left one of the fields blank, or be posting too quickly</p>');
            },
            success: function (data, textStatus) {
                if (data == "success") statusdiv.html('<p class="ajax-success" >Thanks for your comment. We appreciate your response.</p>');
                else statusdiv.html('<p class="ajax-error" >Please wait a while before posting your next comment</p>');
                commentform.find('textarea[name=comment]').val('');
            }
        });
        return false;

    });

    /* Superfish Menu  */
    if ($().superfish) {
        $('#header-nav div > ul').superfish({
            delay: 600,
            animation: {
                opacity: 'show',
                height: 'show'
            },
            speed: 'fast',
            autoArrows: true,
            dropShadows: false
        });
    }

    /* Related Posts Carousel */
    $(".relcarousel").jCarouselLite({
        btnNext: ".next",
        btnPrev: ".prev",
        visible: 3,
        rows: 2,
        scroll: 2,
        speed: 250,
        circular: false
    });

    /* Related Posts Hover Title Overlay */
    $(".relcarousel img").removeAttr("alt");
    $(".relcarousel img").removeAttr("title");
    $(".relcarousel a").removeAttr("title");
    $(".relcarousel li").hover(function () {
        $(".srcaption", this).stop().animate({
            bottom: '6px'
        }, {
            queue: false,
            duration: 250
        });
    }, function () {
        $(".srcaption", this).stop().animate({
            bottom: '-100px'
        }, {
            queue: false,
            duration: 450
        });
    });

    /* Change Post View */
    $("a.switch_thumb").toggle(function () {
        $(this).addClass("swap");
        $("ul.display").fadeOut("fast", function () {
            $(this).fadeIn("fast").removeClass("thumb_view");
        });
    }, function () {
        $(this).removeClass("swap");
        $("ul.display").fadeOut("fast", function () {
            $(this).fadeIn("fast").addClass("thumb_view");
        });

    });
	$('.playerSwitcher').toggle(function () {
		if ($('#vidbox > iframe').length){
		$('#vidbox > iframe')[0].setAttribute("width", "908");
		$('#vidbox > iframe')[0].setAttribute("height", "540");
		}
		if ($('#vidbox > object').length){
		$('#vidbox > object')[0].setAttribute("width", "908");
		$('#vidbox > object')[0].setAttribute("height", "540");
		} 
		}, function () {
		if ($('#vidbox > iframe').length){
		$('#vidbox > iframe')[0].setAttribute("width", "545");
		$('#vidbox > iframe')[0].setAttribute("height", "400");
		}
		if ($('#vidbox > object').length){
		$('#vidbox > object')[0].setAttribute("width", "545");
		$('#vidbox > object')[0].setAttribute("height", "400");
		}
    });    

    /* Modified for WPTUBE2 Lights on Lights off - Cinema Mode */
    $('.lightSwitcher').toggle(function () {
        $(this).addClass("turnedOff");
        $('#shadow').fadeIn("slow");
        $("#vidbox").addClass("zindex");
        $(".vvqbox").addClass("zindex");
        $("#postheader").addClass("zindex");
        $("#header-nav").removeClass("zindex");
    }, function () {
        $(this).removeClass("turnedOff");
        $('#shadow').fadeOut("slow");
        $("#vidbox").removeClass("zindex");
        $(".vvqbox").removeClass("zindex");
        $("#postheader").removeClass("zindex");
        $("#header-nav").addClass("zindex");
    });

    /* Fade in Text for Slider */
    $(".panel img").removeAttr("alt");
    $(".window img").removeAttr("alt");
    $(".window a").removeAttr("title");
    $(".videopart img").removeAttr("alt");
    $(".videopart a").removeAttr("title");
    $(".panel a").removeAttr("title");
    $(".panel span").fadeTo("fast", 0);
    $(".panel span").hover(function () {
        $(this).fadeTo("normal", 0.7);
    }, function () {
        $(this).fadeTo("normal", 0);
    });

    /* Tabs with jQuery */
    //Default Action
    $(".tab_wrapper img").removeAttr("alt");
    $(".tab_content").hide(); //Hide all content
    $("ul.tabs li:first").addClass("active").show(); //Activate first tab
    $(".tab_content:first").show(); //Show first tab content

    //On Click Event
    $("ul.tabs li").click(function () {
        $("ul.tabs li").removeClass("active"); //Remove any "active" class
        $(this).addClass("active"); //Add "active" class to selected tab
        $(".tab_content").hide(); //Hide all tab content
        var activeTab = $(this).find("a").attr("href"); //Find the rel attribute value to identify the active tab + content
        $(activeTab).show(); //Show the active content
        return false;
    });

    /* Under Post Share Links Widget */
    $(".share_links").hide();
    //toggle the componenet with class msg_body
    $("#share_button").click(function () {
        $('#share_content').find(".share_links").slideToggle(200);
    });


    /*-----------------------------------------------------------------------------------*/
    /* End Custom jQuery
/*-----------------------------------------------------------------------------------*/
});

/* Sort by Dropdown Script */
function showlayer(layer) {
    var myLayer = document.getElementById(layer);
    if (myLayer.style.display == "none" || myLayer.style.display == "") {
        myLayer.style.display = "block";
    } else {
        myLayer.style.display = "none";
    }
}