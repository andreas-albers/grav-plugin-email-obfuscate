(function () {
    'use strict';

    function decode(element) {
        // Split into unicode characters, as the PHP side does, so both use the same shift
        var coded = Array.from(element.getAttribute('data-coded'));
        var key = element.getAttribute('data-key');
        var shift = coded.length;
        var address = '';

        coded.forEach(function (char) {
            var pos = key.indexOf(char);
            if (pos === -1) {
                // Characters that are not part of the key were kept as they are
                address += char;
            } else {
                // Add the key length again, as % keeps the sign for long addresses
                address += key.charAt(((pos - shift) % key.length + key.length) % key.length);
            }
        });

        return address;
    }

    function decryptEmail(element) {
        var address = decode(element);
        var link = document.createElement('a');
        link.setAttribute('href', 'mailto:' + address);
        link.textContent = address;
        element.textContent = '';
        element.appendChild(link);
    }

    function decryptLink(element) {
        // Only set the target, the content of the link stays as it is
        element.setAttribute('href', decode(element));
    }

    document.querySelectorAll('.encrypted-email').forEach(decryptEmail);
    document.querySelectorAll('.encrypted-link').forEach(decryptLink);
})();
