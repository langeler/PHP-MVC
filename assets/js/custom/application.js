$('.dropdown-toggle').click(function(e) {
	e.preventDefault();

	setTimeout($.proxy(function() {

		if ('ontouchstart' in document.documentElement) {
			$(this).siblings('.dropdown-backdrop').off().remove();
		}
	}, this), 0);
});

  // Add slideDown animation to Bootstrap dropdown when expanding.
  $('.dropdown').on('show.bs.dropdown', function() {
    $(this).find('.dropdown-menu').first().stop(true, true).slideDown();
  });

  // Add slideUp animation to Bootstrap dropdown when collapsing.
  $('.dropdown').on('hide.bs.dropdown', function() {
    $(this).find('.dropdown-menu').first().stop(true, true).slideUp();
  });

(function ($) {
    "use strict";
    function centerModal() {
        $(this).css('display', 'block');
        var $dialog  = $(this).find(".modal-dialog"),
        offset       = ($(window).height() - $dialog.height()) / 2,
        bottomMargin = parseInt($dialog.css('marginBottom'), 10);

        // Make sure you don't hide the top part of the modal w/ a negative margin if it's longer than the screen height, and keep the margin equal to the bottom margin of the modal
        if(offset < bottomMargin) offset = bottomMargin;
        $dialog.css("margin-top", offset);
    }

    $(document).on('show.bs.modal', '.modal', centerModal);
    $(window).on("resize", function () {
        $('.modal:visible').each(centerModal);
    });
}(jQuery));

$(function() {

	var nav_left = $('.navbar-left');
	var nav_right = $('.navbar-right');

	// toggle and close the left navigation
	$('[data-toggle=navbar-left]').click(function () {
		$(nav_left).toggleClass('active')
    });

	// toggle and close the left navigation
	$('[data-toggle=navbar-right]').click(function () {
		$(nav_right).toggleClass('active')
    });

	$(document).on("touchstart",function(event) {

		// If the page is being swiped
		$(document).swipe({
			swipeStatus: function(
				event,
				phase,
				direction,
				distance,
				duration,
				fingers) {

				// If left navbar isn't open, swipe left to open
				if (!$(nav_right).hasClass("active") && distance > 200) {
					if (phase=="move" && direction =="right") {
						$(nav_left).addClass("active");
					}
				}

				// If left navbar is open, swipe right to close
				if ($(nav_left).hasClass("active")) {
					if ($(document).keyup(function(e) {
						if (e.keyCode == 27) { // escape key maps to keycode `27`
							$(nav_left).removeClass("active");
						}
					}));
					if (phase=="move" && direction =="left") {
						$(nav_left).removeClass("active");
					}
				}

				// If right navbar isn't open, swipe right to open
				if (!$(nav_left).hasClass("active") && distance > 200) {
					if (phase=="move" && direction =="left") {
						$(nav_right).addClass("active");
					}
				}

				// If right navbar is open, swipe left to close
				if ($(nav_right).hasClass("active")) {
					if ($(document).keyup(function(e) {
						if (e.keyCode == 27) { // escape key maps to keycode `27`
							$(nav_right).removeClass("active");
						}
					}));
					if (phase=="move" && direction =="right") {
						$(nav_right).removeClass("active");
					}
				}
			}
		});
	});
});

	// navbar scroll function
	$(document).scroll(function() {

		if ($(this).scrollTop() > 100) {
			$('#top-navbar').show("slow", function() {
				$('#top-navbar').removeClass('app-navbar');
				$('#top-navbar').addClass('navbar-shadow');
			});
		}
		else {
			$('#top-navbar').show("slow", function() {
				$('#top-navbar').addClass('app-navbar');
				$('#top-navbar').removeClass('navbar-shadow');
			});
		}
	});

	// Scrolls to the selected menu item on the page
    $(function() {
        $('a[href*=#]:not([href=#],[data-toggle],[data-target],[data-slide])').click(function() {
            if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') || location.hostname == this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                if (target.length) {
                    $('html,body').animate({
                        scrollTop: target.offset().top
                    }, 1000);
                    return false;
                }
            }
        });
    });

	//#to-top button appears after scrolling
	$(document).scroll(function() {

		if ($(this).scrollTop() > 250) {

			$('#to-top').show("slow", function() {
				$('#to-top').css({
					display: 'block'
				});
			});
		}
		else {

			$('#to-top').hide("slow", function() {
				$('#to-top').css({
					display: 'none'
				});
			});
		}
	});

	// When the window has finished loading create our google map below
	google.maps.event.addDomListener(window, 'load', initMap);

	function initMap() {

		// Basic options for a simple Google Map
		// For more options see: https://developers.google.com/maps/documentation/javascript/reference#MapOptions
		var mapOptions = {

			zoom: 15, // map zoomed in level
			scrollwheel: false, // scrolling over the map
			scaleControl: false, // Scale with + & - buttons
			center: new google.maps.LatLng(59.3853010, 17.9433510), // Address cordinates
			styles: [{
				"featureType":"all",
				"elementType":"labels.text.fill",
				"stylers":[{
					"color":"#ffffff"
				}]
			},
			{
				"featureType":"all",
				"elementType":"labels.text.stroke",
				"stylers":[{
					"color":"#000000"
				},
				{
					"lightness":13
				}]
			},
			{
				"featureType":"administrative",
				"elementType":"geometry.fill",
				"stylers":[{
					"color":"#000000"
				}]
			},
			{
				"featureType":"administrative",
				"elementType":"geometry.stroke",
				"stylers":[{
					"color":"#144b53"
				},
				{
					"lightness":14
				},
				{
					"weight":1.4
				}]
			},
			{
				"featureType":"landscape",
				"elementType":"all",
				"stylers":[{
					"color":"#685d9f"
				}]
			},
			{
				"featureType":"poi",
				"elementType":"geometry",
				"stylers":[{
					"color":"#0c4152"
				},
				{
					"lightness":5
				}]
			},
			{
				"featureType":"road.highway",
				"elementType":"geometry.fill",
				"stylers":[{
					"color":"#000000"
				}]
			},
			{
				"featureType":"road.highway",
				"elementType":"geometry.stroke",
				"stylers":[{
					"color":"#0b434f"
				},
				{
					"lightness":25
				}]
			},
			{
				"featureType":"road.arterial",
				"elementType":"geometry.fill",
				"stylers":[{
					"color":"#000000"
				}]
			},
			{
				"featureType":"road.arterial",
				"elementType":"geometry.stroke",
				"stylers":[{
					"color":"#0b3d51"
				},
				{
					"lightness":16
				}]
			},
			{
				"featureType":"road.local",
				"elementType":"geometry",
				"stylers":[{
					"color":"#000000"
				}]
			},
			{
				"featureType":"transit",
				"elementType":"all",
				"stylers":[{
					"color":"#146474"
				}]
			},
			{
				"featureType":"water",
				"elementType":"all",
				"stylers":[{
					"color":"#021019"
				}]
			}]
		};

		// Get the HTML DOM element that will contain the map
		var mapElement = document.getElementById('map');

		// Create the Google Map using our element and options defined above
		var map = new google.maps.Map(mapElement, mapOptions);

		// Let's also add a marker while we're at it
		var marker = new google.maps.Marker({

			position: new google.maps.LatLng(59.3853010, 17.9433510),
			map: map,
			title: 'Joakim Langeler'
		});
	}

   $('.btn-number').click(function(e){
        e.preventDefault();

        var fieldName = $(this).attr('data-field');
        var type      = $(this).attr('data-type');
        var input = $("input[id='"+fieldName+"']");
        var currentVal = parseInt(input.val());
        if (!isNaN(currentVal)) {
            if(type == 'minus') {
                var minValue = parseInt(input.attr('min'));
                if(!minValue) minValue = 1;
                if(currentVal > minValue) {
                    input.val(currentVal - 1).change();
                }
                if(parseInt(input.val()) == minValue) {
                    $(this).attr('disabled', true);
                }

            } else if(type == 'plus') {
                var maxValue = parseInt(input.attr('max'));
                if(!maxValue) maxValue = 9999999999999;
                if(currentVal < maxValue) {
                    input.val(currentVal + 1).change();
                }
                if(parseInt(input.val()) == maxValue) {
                    $(this).attr('disabled', true);
                }

            }
        } else {
            input.val(0);
        }
    });
    $('.input-number').focusin(function(){
       $(this).data('oldValue', $(this).val());
    });
    $('.input-number').change(function() {

        var minValue =  parseInt($(this).attr('min'));
        var maxValue =  parseInt($(this).attr('max'));
        if(!minValue) minValue = 1;
        if(!maxValue) maxValue = 9999999999999;
        var valueCurrent = parseInt($(this).val());

        var name = $(this).attr('id');
        if(valueCurrent >= minValue) {
            $(".btn-number[data-type='minus'][data-field='"+name+"']").removeAttr('disabled')
        } else {
            alert('Sorry, the minimum value was reached');
            $(this).val($(this).data('oldValue'));
        }
        if(valueCurrent <= maxValue) {
            $(".btn-number[data-type='plus'][data-field='"+name+"']").removeAttr('disabled')
        } else {
            alert('Sorry, the maximum value was reached');
            $(this).val($(this).data('oldValue'));
        }


    });
    $(".input-number").keydown(function (e) {
            // Allow: backspace, delete, tab, escape, enter and .
            if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
                 // Allow: Ctrl+A
                (e.keyCode == 65 && e.ctrlKey === true) ||
                 // Allow: home, end, left, right
                (e.keyCode >= 35 && e.keyCode <= 39)) {
                     // let it happen, don't do anything
                     return;
            }
            // Ensure that it is a number and stop the keypress
            if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                e.preventDefault();
            }
    });

// password strength
$('#password, #confirm_password').on('keyup', function(e) {

	if($('#password').val() == '' && $('#confirmPasswordInput').val() == ''){
		$('#passwordStrength').removeClass().html('');
		return false;
	}

	if($('#password').val() != ''
		&& $('#confirm_password').val() != ''
		&& $('#password').val() != $('#confirm_password').val()
	){
		$('#passwordStrength').removeClass().addClass('alert alert-danger').html('Passwords do not match!');
		return false;
	}

	// Must have capital letter, numbers and lowercase letters
	var strongRegex = new RegExp("^(?=.{8,})(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*\\W).*$", "g");

	// Must have either capitals and lowercase letters or lowercase and numbers
	var mediumRegex = new RegExp("^(?=.{7,})(((?=.*[A-Z])(?=.*[a-z]))|((?=.*[A-Z])(?=.*[0-9]))|((?=.*[a-z])(?=.*[0-9]))).*$", "g");

	// Must be at least 6 characters long
	var okRegex = new RegExp("(?=.{6,}).*", "g");

	if (okRegex.test($(this).val()) === false) {
		// If ok regex doesn't match the password
		$('#passwordStrength').removeClass().addClass('alert alert-danger').html('Password must be 6 characters long.');
	}

	else if (strongRegex.test($(this).val())) {
		// If reg ex matches strong password
		$('#passwordStrength').removeClass().addClass('alert alert-success').html('Good Password!');
	}

	else if (mediumRegex.test($(this).val())) {
		// If medium password matches the reg ex
		$('#passwordStrength').removeClass()
			.addClass('alert alert-info')
			.html('Make your password stronger with more capital letters, more numbers and special characters!');
	}

	else {
		// If password is ok
		$('#passwordStrength').removeClass().addClass('alert alert-warning').html('Weak Password, try using numbers and capital letters.');
	}

	return true;
});

	// add multiple select / deselect functionality
	$("#selectall").click(function () {
		  $('.checkbox_select').prop('checked', this.checked);
	});

	// if all checkbox are selected, check the selectall checkbox
	// and viceversa
	$(".checkbox_select").click(function(){
		if($(".checkbox_select").length == $(".checkbox_select:checked").length) {
			$("#selectall").prop("checked", true);
		} else {
			$("#selectall").prop("checked", false);
		}
	});

var $input = $('<div class="modal-body"><input type="text" class="form-control" placeholder="Message"></div>')

$(document).on('click', '.js-msgGroup', function () {
  $('.js-msgGroup, .js-newMsg').addClass('hide')
  $('.js-conversation').removeClass('hide')
  $('.modal-title').html('<a href="#" class="js-gotoMsgs">Back</a>')
  $input.insertBefore('.js-modalBody')
})

$(document).on('click', '.js-gotoMsgs', function () {
  $input.remove()
  $('.js-conversation').addClass('hide')
  $('.js-msgGroup, .js-newMsg').removeClass('hide')
  $('.modal-title').html('Messages')
})

$(document).on('focus', '[data-action="grow"]', function () {
  if ($(window).width() > 1000) {
    $(this).animate({
      width: 300
    })
  }
})

$(document).on('blur', '[data-action="grow"]', function () {
  if ($(window).width() > 1000) {
    var $this = $(this).animate({
      width: 180
    })
  }
})