jQuery( function($) {     
  $("form.woocommerce-checkout")
  .on('submit', function() { return smsapiFunction( this ); } ); 
} );
function smsapiFunction( form ) {

  return 0;
}