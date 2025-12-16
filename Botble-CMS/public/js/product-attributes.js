$( document ).ready( function () {
    console.log( '✅ product-attributes.js loaded!' );

    const $container = $( '.values-list' );
    const $template = $( '#product_value_template' ).html();

    // Thêm dòng mới
    $( document ).on( 'click', '.js-add-new-value', function () {
        const id = Date.now();
        let newRow = $template
            .replace( /__id__/g, id )
            .replace( /__value__/g, '' );
        $container.append( newRow );
    } );

    // Xóa dòng
    $( document ).on( 'click', '.remove-item', function () {
        $( this ).closest( 'tr' ).remove();
    } );
} );
