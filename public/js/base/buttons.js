$(function() {
    $('.gameboy-button').focus(function(e) {
        setTimeout(() => {
            e.target.blur();
        }, 500);
    });
});
