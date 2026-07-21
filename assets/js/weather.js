/**
 * Ensure the application object is defined.
 *
 * @since 1.0.0
 *
 * @type {Object}
 */
window.weather = window.weather || {};

( function( window, $, obj ) {
	'use strict';

	/**
	 * Selectors used by the application.
	 *
	 * @since 1.0.0
	 *
	 * @type {Object}
	 */
	obj.selectors = {
		submissionForm: '.weather-form',
		list: '.weather-list',
		listTable: '.weather-table tbody',
		message: '.weather-form__message',
		messageList: '.weather-list__message',
		refresh: '.weather-list__refresh',
		next: '.weather-list__next',
		prev: '.weather-list__prev',
	};

	/**
	 * Submit the form via Ajax.
	 *
	 * @since 1.0.0
	 *
	 * @param e
	 */
	obj.submitForm = function( e ) {
		e.preventDefault();

		let $form = $( this );

		// Validate if any of the inputs are blank
		if ( $form.find( 'input[name="date"]' ).val() === '' || $form.find( 'input[name="location"]' ).val() === '' || $form.find( 'input[name="weather"]' ).val() === '' ) {
			$( obj.selectors.message ).html( 'Please fill in all fields.' );
			return;
		}

		// submit the form via Ajax to the /weather endpoint
		$.ajax( {
			url: obj.saveWeatherEndpoint,
			method: 'POST',
			data: $form.serialize(),
			dataType: 'json',
			beforeSend: function (xhr) {
				$( obj.selectors.message ).html( 'Saving...' );
				xhr.setRequestHeader('X-WP-Nonce', obj.nonce);
				$form.find('button[type="submit"]').addClass('loading');
			},
			success: function( response ) {
				if ( typeof response.data.date == 'undefined' || typeof response.data.location == 'undefined' || typeof response.data.weather == 'undefined' ) {
					if ( typeof response.message != 'undefined' ) {
						$( obj.selectors.message ).html( response.message );
						return;
					}

					$( obj.selectors.message ).html( 'Invalid response from the server. The response must include a date, location, and weather element.' );
					return;
				}

				// Format Date F, j Y
				let [year, month, day] = response.data.date.split("-");
				let date = new Date(year, month - 1, day);
				let formattedDate = date.toLocaleDateString("en-US", { year: "numeric", month: "long", day: "2-digit" });

				if( typeof response.code != 'undefined' ) {
					if( response.code === 'weather_created' ) {
						$( obj.selectors.message ).html( 'Weather data created successfully!' );
						// If the request was successful, display the weather data at the top of the list.
						$( obj.selectors.listTable ).prepend( '<tr><td>' + response.data.location + '</td><td>' + formattedDate + '</td><td>' + response.data.weather + '</td></tr>' );
					} else if( typeof response.code != 'undefined' && response.code === 'weather_updated' ) {
						$( obj.selectors.message ).html( 'Weather data updated successfully!' );

						// if the weather is at the list, update it. 
						$( obj.selectors.listTable ).find('tr').each(function() {
							if( $(this).find('td:first').html() === response.data.location && $(this).find('td:nth-child(2)').html() === formattedDate ) {
								$(this).find('td:nth-child(3)').html(response.data.weather);
							}
						});
					}
				}

				$form.find('button[type="submit"]').removeClass('loading');

				// clear the form
				$form[0].reset();
			},
			error: function() {
				$( obj.selectors.message ).html( 'There was an error processing your request.' );
			}
		} );
	};

	/**
	 * Fetch date/weather combos from the server.
	 *
	 * @since 1.0.0
	 *
	 * @param e
	 */
	obj.refreshList = function( e ) {
		e.preventDefault();

		let page = 1;
		let pageEl = $(obj.selectors.list).find('.weather-list__current-page');
		if(e.target.className.includes(obj.selectors.next.replace('.', ''))) {
			page = parseInt(pageEl.val()) + 1;
		} 
		
		if(e.target.className.includes(obj.selectors.prev.replace('.', ''))) {
			page = parseInt(pageEl.val()) - 1;
		}

		pageEl.val(page);

		// submit the form via Ajax to the /weather endpoint
		$.ajax( {
			url: obj.getWeatherEndpoint,
			method: 'GET',
			dataType: 'json',
			data: {
				page: page,
			},
			beforeSend: function (xhr) {
				$( obj.selectors.messageList ).html( 'Loading...' );
				$( e.target ).addClass('loading');
			},
			success: function( response ) {
				if ( typeof response.message != 'undefined' ) {
					$( obj.selectors.messageList ).html( response.message );
					return;
				}

				if ( typeof response.dates == 'undefined' ) {
					$( obj.selectors.messageList ).html( 'Invalid response from the server. The response must include an array of date, location, and weather elements.' );
					return;
				}

				// Clear the list.
				$( obj.selectors.listTable ).html( '' );

				// Build the list.
				for ( let i=0; i < response.dates.length; i++ ) {
					let [year, month, day] = response.dates[i].date.split("-");
					let date = new Date(year, month - 1, day);
					let formattedDate = date.toLocaleDateString("en-US", { year: "numeric", month: "long", day: "2-digit" });
					
					$( obj.selectors.listTable ).append( '<tr><td>' + response.dates[i].location + '</td><td>' + formattedDate + '</td><td>' + response.dates[i].weather + '</td></tr>' );
				}

				if( typeof response.max_pages != 'undefined' ) {
					if( page > 1 ) {
						$( obj.selectors.prev ).removeAttr('disabled');
					} else {
						$( obj.selectors.prev ).attr('disabled', 'disabled');
					}
					
					if( page < response.max_pages ) {
						$( obj.selectors.next ).removeAttr('disabled');
					} else {
						$( obj.selectors.next ).attr('disabled', 'disabled');
					}
				}

				$( obj.selectors.messageList ).html( '' );
				$( e.target ).removeClass('loading');
			},
			error: function() {
				$( obj.selectors.messageList ).html( 'There was an error processing your request.' );
			}
		} );
	};

	/**
	 * Initialize the application.
	 *
	 * @since 1.0.0
	 */
	obj.ready = function() {
		$( obj.selectors.submissionForm ).on( 'submit', obj.submitForm );
		$( obj.selectors.refresh ).on( 'click', obj.refreshList );
		$( obj.selectors.next ).on( 'click', obj.refreshList );
		$( obj.selectors.prev ).on( 'click', obj.refreshList );
	};

	$( obj.ready );
} )( window, jQuery, window.weather );