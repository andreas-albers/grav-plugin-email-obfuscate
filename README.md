# Email Obfuscate Plugin

The **Email Obfuscate** plugin is an extension for [Grav CMS](https://github.com/getgrav/grav). The Plugin provides markdown and twig functionality to convert mail addresses to JavaScript obfuscated mailto links to prevent spam.  
This plugin is based on and provides similar functionality as the [Antispam Plugin](https://github.com/skinofthesoul/grav-plugin-antispam). The Antispam plugin automatically recognizes and obfuscates email addresses, this plugin provides a twig filter and markdown syntax to manually obfuscate email addresses.

## Requirements

Grav 1.7 or Grav 2.0.

## Installation

Installing the Email Obfuscate plugin can only be done in a manual way.

### Manual Installation

To install the plugin manually, download the zip-version of this repository and unzip it under `/your/site/grav/user/plugins`. Then rename the folder to `email-obfuscate`. You can find these files on [GitHub](https://github.com/andreas-albers/grav-plugin-email-obfuscate).

You should now have all the plugin files under

    /your/site/grav/user/plugins/email-obfuscate

## Configuration

Before configuring this plugin, you should copy the `user/plugins/email-obfuscate/email-obfuscate.yaml` to `user/config/plugins/email-obfuscate.yaml` and only edit that copy.

Here is the default configuration and an explanation of available options:

```yaml
enabled: true
```

Note that if you use the Admin Plugin, a file with your configuration named email-obfuscate.yaml will be saved in the `user/config/plugins/`-folder once the configuration is saved in the Admin.

## Usage

**Markdown usage:**  
Enclose an email address in dollar signs to convert it to an obfuscated mailto link in markdown:
```markdown
$john.doe@example.com$
```
**Twig usage:**  
Use the `|obfuscate` filter to convert an email address to an obfuscated mailto link in twig.
```twig
{% set email = "john.doe@example.com" %}
{{ email|obfuscate }}
```

This works in theme templates without further settings. To use the filter in the content of a page, enable Twig in the frontmatter of that page:
```yaml
process:
    twig: true
```

On Grav 2.0, Twig in page content also has to be allowed for the whole site. If it is turned off, enable it in `user/config/security.yaml`:
```yaml
twig_content:
    process_enabled: true
```

The markdown syntax needs neither of these settings.

**Upgrading from version 0.1.0:** The `|raw` filter after `|obfuscate` is no longer needed. It still works in theme templates, but Grav 2.0 does not allow `|raw` in page content. Remove it there, otherwise the page shows the Twig code including the email address.

### Special case: `encryptLink()`

This function is not a core part of the plugin. It is a special case that I (the author) use on my own site, and you can ignore it if you only want to obfuscate email addresses.

`encryptLink()` obfuscates the target of any link. It returns the values for the `data-key` and `data-coded` attributes of a link with the class `encrypted-link`:
```twig
{% set encrypted = encryptLink('https://example.org/page') %}
<a class="encrypted-link" data-key="{{ encrypted['data-key'] }}" data-coded="{{ encrypted['data-coded'] }}" href="">Link</a>
```
The content of the link stays as it is, only its `href` is set. These links need JavaScript: without it, the `href` stays empty. In page content, the function needs the same Twig settings as the `|obfuscate` filter.

## Credits

This plugin is based on the [Antispam Plugin](https://github.com/skinofthesoul/grav-plugin-antispam).
