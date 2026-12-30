# v0.2.1
##  12/30/2026

1. [](#new)
    * Added the `encryptLink` Twig function to obfuscate the target of any link.

# v0.2.0
##  12/27/2026

1. [](#new)
    * Support for Grav 2.0. Grav 1.7 is still supported, Grav 1.6 is not.
    * The `obfuscate` filter can be used in page content on Grav 2.0 (Twig sandbox).
    * The `obfuscate` filter no longer needs `|raw`. Remove `|raw` in page content on Grav 2.0, where it is not allowed.
1. [](#improved)
    * Use `Twig\TwigFilter` instead of the deprecated `Twig_SimpleFilter`.
    * The markdown syntax accepts email addresses with a `+`.
    * `decrypt-email.js` no longer defines global variables.
1. [](#bugfix)
    * Fixed garbled text when another `$` precedes an obfuscated email address on the same line.
    * Fixed wrong addresses when they contain characters such as `+` or umlauts.
    * Fixed wrong addresses when they are longer than the cipher key.
    * The `obfuscate` filter returns nothing for an empty value instead of an empty link.
    * Fixed typos in the translations and the README.

# v0.1.0
##  07/19/2024

1. [](#new)
    * First Version of this plugin.
