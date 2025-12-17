window.collapseSidebar = function (action) {
    if (action === 'close') {
        $('#sideBarContent').removeClass('px-3');
        $('#sideBarMenu').removeClass('w-full');
        $('#sideBarMenu').addClass('w-0');
        $('#navbarMenu').addClass('lg:ml-0');
    } else {
        $('#sideBarMenu').removeClass('w-0');
        $('#sideBarMenu').removeClass('w-72');
        $('#sideBarMenu').removeClass('hidden');
        $('#sideBarMenu').addClass('w-full');
        // $('#sideBarContent').addClass('px-3');
    }
}
