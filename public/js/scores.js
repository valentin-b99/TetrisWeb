$(function() {
    const isMobile = () => {
        let check = false;
        (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino|android|ipad|playbook|silk/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
        return check;
    };

    const GAMEBOY_CONTENT_SELECTOR = '.gameboy-content';
    const TABLE_SELECTOR = '.gameboy-screen-table';

    const getNumberSelectable = () => $(TABLE_SELECTOR).find('.selectable').length;

    const getFocused = () => $(`${TABLE_SELECTOR} .selectable.focus`).first();

    const scrollToFocus = () => {
        const currentFocused = getFocused();
        if (currentFocused.length) {
            $(GAMEBOY_CONTENT_SELECTOR).animate({
                scrollTop: currentFocused.offset().top - 200
            }, 1000);
        }
    };

    const focusFirst = () => {
        const firstSelectable = $(TABLE_SELECTOR).find('.selectable').first();
        firstSelectable.addClass('focus');
        setSelectIcon();
        scrollToFocus();
    };

    const focusFirstLine = () => {
        const firstSelectable = $(TABLE_SELECTOR).find('tbody .selectable').first();
        firstSelectable.addClass('focus');
        setSelectIcon();
        scrollToFocus();
    };

    const setSelectIcon = () => {
        const currentFocused = getFocused();
        if (currentFocused.length && !currentFocused.hasClass('disabled')) {
            $('#select-indicator').removeClass('d-none');
        } else {
            $('#select-indicator').addClass('d-none');
        }
    };

    if (isMobile()) {
        focusFirst();
    }

    const focusPrev = () => {
        const currentFocused = getFocused();
        if (!currentFocused.length) {
            focusFirst();
        } else {
            const $dataTableWrapper = $(`${TABLE_SELECTOR} .dataTables_wrapper`);
            const scrollLeft = $dataTableWrapper.scrollLeft();
            if (!currentFocused.closest('thead').length && scrollLeft > 0) {
                $dataTableWrapper.animate({
                    scrollLeft: scrollLeft - 50,
                }, 500);
            } else {
                const index = $(TABLE_SELECTOR).find('.selectable').index(currentFocused);
                if (index <= 0) {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(getNumberSelectable() - 1).addClass('focus');
                } else {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(index - 1).addClass('focus');
                }
                setSelectIcon();
                scrollToFocus();
                const newFocused = getFocused();
                if (!currentFocused.closest('thead').length) {
                    const $table = $(`${TABLE_SELECTOR} table`);
                    const widthDiff = $table.width() - $dataTableWrapper.width();
                    $dataTableWrapper.animate({
                        scrollLeft: widthDiff,
                    }, 500);
                } else if (newFocused.position().left + (newFocused.width() / 2) < $(TABLE_SELECTOR).width() / 2) {
                    $dataTableWrapper.animate({
                        scrollLeft: scrollLeft - 50,
                    }, 500);
                } else {
                    $dataTableWrapper.animate({
                        scrollLeft: 0,
                    }, 500);
                }
            }
        }
    };

    const focusNext = () => {
        const currentFocused = getFocused();
        if (!currentFocused.length) {
            focusFirst();
        } else {
            const $dataTableWrapper = $(`${TABLE_SELECTOR} .dataTables_wrapper`);
            const $table = $(`${TABLE_SELECTOR} table`);
            const widthDiff = $table.width() - $dataTableWrapper.width();
            const scrollLeft = $dataTableWrapper.scrollLeft();
            if (!currentFocused.closest('thead').length && scrollLeft < widthDiff) {
                $dataTableWrapper.animate({
                    scrollLeft: scrollLeft + 50,
                }, 500);
            } else {
                const index = $(TABLE_SELECTOR).find('.selectable').index(currentFocused);
                if (index >= getNumberSelectable() - 1) {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(0).addClass('focus');
                } else {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(index + 1).addClass('focus');
                }
                setSelectIcon();
                scrollToFocus();
                const newFocused = getFocused();
                if (newFocused.closest('thead').length && newFocused.position().left + (newFocused.width() / 2) > $(TABLE_SELECTOR).width() / 2) {
                    $dataTableWrapper.animate({
                        scrollLeft: scrollLeft + 50,
                    }, 500);
                } else {
                    $dataTableWrapper.animate({
                        scrollLeft: 0,
                    }, 500);
                }
            }
        }
    };

    const focusPrevUp = () => {
        const currentFocused = getFocused();
        if (!currentFocused.length) {
            focusFirstLine();
        } else {
            if (!currentFocused.closest('tbody').length) {
                currentFocused.removeClass('focus');
                const lastSelectable = $(TABLE_SELECTOR).find('tbody .selectable').last();
                lastSelectable.addClass('focus');
            } else {
                const $dataTableWrapper = $(`${TABLE_SELECTOR} .dataTables_wrapper`);
                const scrollLeft = $dataTableWrapper.scrollLeft();
                const index = $(TABLE_SELECTOR).find('.selectable').index(currentFocused);
                if (index <= 0) {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(getNumberSelectable() - 1).addClass('focus');
                } else {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(index - 1).addClass('focus');
                }
                setSelectIcon();
                scrollToFocus();
                const newFocused = getFocused();
                if (!currentFocused.closest('thead').length) {
                    const $table = $(`${TABLE_SELECTOR} table`);
                    const widthDiff = $table.width() - $dataTableWrapper.width();
                    $dataTableWrapper.animate({
                        scrollLeft: widthDiff,
                    }, 500);
                } else if (newFocused.position().left + (newFocused.width() / 2) < $(TABLE_SELECTOR).width() / 2) {
                    $dataTableWrapper.animate({
                        scrollLeft: scrollLeft - 50,
                    }, 500);
                } else {
                    $dataTableWrapper.animate({
                        scrollLeft: 0,
                    }, 500);
                }
            }
        }
    };

    const focusNextBottom = () => {
        const currentFocused = getFocused();
        if (!currentFocused.length) {
            focusFirstLine();
        } else {
            const $dataTableWrapper = $(`${TABLE_SELECTOR} .dataTables_wrapper`);
            const scrollLeft = $dataTableWrapper.scrollLeft();
            if (!currentFocused.closest('tbody').length) {
                currentFocused.removeClass('focus');
                focusFirstLine();
            } else {
                const index = $(TABLE_SELECTOR).find('.selectable').index(currentFocused);
                if (index >= getNumberSelectable() - 1) {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(0).addClass('focus');
                } else {
                    currentFocused.removeClass('focus');
                    $(TABLE_SELECTOR).find('.selectable').eq(index + 1).addClass('focus');
                }
                setSelectIcon();
                scrollToFocus();
                const newFocused = getFocused();
                if (newFocused.closest('thead').length && newFocused.position().left + (newFocused.width() / 2) > $(TABLE_SELECTOR).width() / 2) {
                    $dataTableWrapper.animate({
                        scrollLeft: scrollLeft + 50,
                    }, 500);
                } else {
                    $dataTableWrapper.animate({
                        scrollLeft: 0,
                    }, 500);
                }
            }
        }
    };

    const select = () => {
        const currentFocused = getFocused();
        if (!currentFocused.length) {
            focusFirst();
        } else if (currentFocused.attr('href')) {
            window.location.href = currentFocused.attr('href');
        } else if (!currentFocused.hasClass('disabled')) {
            currentFocused.click();
        }
    };

    const back = () => window.history.back();

    const menu = () => window.location.href = '/';

    $('#gameboy-button-left').click(focusPrev);
    $('#gameboy-button-right').click(focusNext);
    $('#gameboy-button-up').click(focusPrevUp);
    $('#gameboy-button-bottom').click(focusNextBottom);
    $('#gameboy-button-double-down').click(select);
    $('#gameboy-button-rotate').click(back);
    $('#gameboy-button-menu').click(menu);

    $(`${TABLE_SELECTOR} .selectable[href]`).click(function () {
        window.location.href = $(this).attr('href');
    });

    setSelectIcon();
    setInterval(setSelectIcon, 500);

    $(`${TABLE_SELECTOR} table thead tr th.selectable`).each(function () {
        $(this).append("<span>" + $(this).text() + "</span>")
    });
});
