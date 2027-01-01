/* Appearance → Brand: media fields (Select / Replace / Remove + live preview). */
( function ( $ ) {
	'use strict';

	var l10n = window.realcanvasBrand || {};

	$( '.rc-brand-field' ).each( function () {
		var $field = $( this );
		var $input = $field.find( 'input[type="hidden"]' );
		var $imgs = $field.find( '.rc-brand-img' );
		var $select = $field.find( '.rc-brand-select' );
		var $remove = $field.find( '.rc-brand-remove' );
		var $isDefault = $field.find( '.rc-brand-is-default' );
		var $warning = $field.find( '.rc-brand-warning' );
		var isIcon = $field.data( 'kind' ) === 'icon';
		var frame;

		function warn( message ) {
			$warning.text( message || '' ).prop( 'hidden', ! message );
		}

		function show( id, src ) {
			$input.val( id ? String( id ) : '0' );
			$imgs.attr( 'src', src || $field.data( 'default-src' ) );
			$isDefault.prop( 'hidden', !! id );
			$remove.prop( 'hidden', ! id );
			$select.text( id ? l10n.replace : l10n.select );
		}

		$select.on( 'click', function () {
			if ( ! frame ) {
				frame = wp.media( {
					title: $.trim( $field.closest( 'tr' ).find( 'th' ).text() ),
					button: { text: l10n.use },
					library: { type: 'image' },
					multiple: false,
				} );
				frame.on( 'select', function () {
					var a = frame.state().get( 'selection' ).first().toJSON();
					show( a.id, ( a.sizes && a.sizes.full && a.sizes.full.url ) || a.url );

					// Early hint only; the server does the real check on save.
					var message = '';
					if ( isIcon && a.width && a.height ) {
						if ( a.width !== a.height ) {
							message = l10n.notSquare;
						} else if ( a.width < 512 ) {
							message = l10n.tooSmall;
						}
					}
					warn( message );
				} );
			}
			frame.open();
		} );

		$remove.on( 'click', function () {
			show( 0 );
			warn( '' );
			$select.trigger( 'focus' );
		} );
	} );

	$( '.rc-brand-restore' ).on( 'submit', function ( event ) {
		if ( ! window.confirm( l10n.confirmReset ) ) {
			event.preventDefault();
		}
	} );
} )( jQuery );
