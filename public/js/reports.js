(function () {
    'use strict';

    const printButton = document.querySelector('[data-print-report]');
    if (printButton) {
        printButton.addEventListener('click', function () {
            window.print();
        });
    }
})();
