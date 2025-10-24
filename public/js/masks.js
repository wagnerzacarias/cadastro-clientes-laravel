// Máscaras usando jQuery Mask Plugin
$(document).ready(function(){
  $('input[name="document"]').mask('000.000.000-00', {reverse: true});

  $('input[name="document"]').on('keyup', function(){
    const val = $(this).val().replace(/\D/g,'');
    if (val.length > 11) {
      $(this).mask('00.000.000/0000-00', {reverse: true});
    } else {
      $(this).mask('000.000.000-00', {reverse: true});
    }
  });

  $('input[name="phone"]').mask('(00) 00000-0000');
});
