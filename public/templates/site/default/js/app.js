// Dynamic open hide
if (document.getElementsByClassName('dropdown-link').length !== undefined) {
    for (let i = 0; i < document.getElementsByClassName('dropdown-link').length; i++) {
        document.getElementsByClassName('dropdown-link')[i].addEventListener('click', function (e) {
            this.getElementsByClassName('dropdown-menu')[0].classList.toggle('hidden');
        });

        // close when click out
        document.addEventListener('click', function (e) {
            if (e.target.parentElement !== document.getElementsByClassName('dropdown-link')[i]) {
                if (document.getElementsByClassName('dropdown-link')[i].getElementsByClassName('dropdown-menu')[0]) {
                    document.getElementsByClassName('dropdown-link')[i].getElementsByClassName('dropdown-menu')[0].classList.add('hidden');
                }
            }
        });
    }
}
