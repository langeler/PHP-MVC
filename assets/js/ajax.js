$(document).ready(function() {

	// ajax used to check username availability
	$(document).on('change', '#username', function(){

		var username = $(this).val();
		var dataString = 'username='+ username;

		$.ajax({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(responseText){

				if(responseText == 0){
					$(".username").removeClass('has-error'); // remove error
					$(".username").addClass("has-success"); // add success
				}
				else {
					$(".username").removeClass('has-success'); // remove success
					$(".username").addClass("has-error"); // add error
				}
			}
		});
	});

	// ajax used to check username availability
	$(document).on('change', '#email', function(){

		var email = $(this).val();
		var dataString = 'email='+ email;

		$.ajax({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(responseText){

				if(responseText == 0){
					$(".email").removeClass('has-error'); // remove error
					$(".email").addClass("has-success"); // add success
				}
				else {
					$(".email").removeClass('has-success'); // remove success
					$(".email").addClass("has-error"); // add error
				}
			}
		});
	});

	// ajax used to populate sub categories
	$(document).on('change', 'select[name=type]', function(){

		var type = $(this).val();
		var price = $(this).closest('#product_info').find('#product_price');
		var dataString = 'product_type='+ type;

		$.ajax ({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(html) {
				$(price).text(html);
			}
		});
	});

	// ajax used to populate sub categories
	$(document).on('change', '.cart_quantity', function(){

		var quantity = $(this).val();
		var type = $(this).attr('id');
		var price = '#cart_price_'+ type;
		var priceVal = $(price).text();
		var NewPrice = '#cart_subtotal_'+ type;
		var dataString = 'cart_quantity='+ quantity + '&cart_type='+ type + '&cart_price='+ priceVal;

		$.ajax ({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(html) {
				$(NewPrice).text(html);

				// var used for total price
				var total = 0;

				// loop through all items
				$(".CartSubTotal").each(function(){

					// calculate total price
					var item = $(this).text();

					// add up total price, from each item
					total += +(item);
    			});

    			// add decimals
    			total = parseFloat(total).toFixed(2);

    			// total price
				$(".CartTotal").text(total+' SEK');
			}
		});
	});

	// add to cart button listener
	$(document).on('click', 'button[name=empty_cart]', function(){

		var dataString = 'empty_cart';

		$.ajax ({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(html) {
				// do something after clear
			}
		});
	});

	// add to cart button listener
	$(document).on('click', 'button[name=purchase]', function(){

		// info is in the table / single product layout
		var product = $(this).closest('#product_info').find("input[name=product_id]").val();
		var quantity = $(this).closest('#product_info').find("input[name=quantity]").val();
		var type = $(this).closest('#product_info').find('select[name=type]').find(':selected').val();
		var dataString = 'product='+ product + '&type='+ type + '&quantity='+ quantity;

		// Make sure that no values are empty
		if (type.length > 0 && quantity.length > 0 && product.length > 0) {

			$.ajax ({
				type: "POST",
				url: "./app/ajax.php",
				data: dataString,
				cache: false,
				success: function(html) {
					$('body').append(html);

					// refresh the user cart
					refreshCart();
				}
			});
		}
		else {
			alert('Please select a product type.');
		}
	});

	function refreshCart() {

	}

	// ajax used to populate sub categories
	$(document).on('change', '.category_id', function(){

		var sub_category = $(this).val();
		var dataString = 'sub_category='+ sub_category;

		$(".sub_category_id").find('option').remove();

		$.ajax ({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(html) {
				$(".sub_category_id").html(html);
			}
		});
	});

	// ajax used to populate states
	$(document).on('change', '.country', function(){

		var state = $(this).val();
		var dataString = 'state='+ state;

		$(".state").find('option').remove();
		$(".city").find('option').remove();

		$.ajax ({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(html) {
				$(".state").html(html);
			}
		});
	});

	// ajax used to populate cities
	$(document).on('change', '.state', function(){

		var city = $(this).val();
		var dataString = 'city='+ city;

		$.ajax ({
			type: "POST",
			url: "./app/ajax.php",
			data: dataString,
			cache: false,
			success: function(html) {
				$(".city").html(html);
			}
		});
	});
});