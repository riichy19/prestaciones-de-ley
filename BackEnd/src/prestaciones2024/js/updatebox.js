$(document).ready(function() {
    $('.update-checkbox').on('change', function() {
        const id = $(this).data('id');
        const field = $(this).data('field');
        const value = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: '../../BackEnd/src/prestaciones2024/updatechecbox.php',
            type: 'POST',
            data: { id, field, value },

        });
    });
});