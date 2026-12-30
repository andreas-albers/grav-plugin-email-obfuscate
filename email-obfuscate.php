<?php
namespace Grav\Plugin;

use Grav\Common\Plugin;
use RocketTheme\Toolbox\Event\Event;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Class EmailObfuscatePlugin
 * @package Grav\Plugin
 */
class EmailObfuscatePlugin extends Plugin
{
    /**
     * @return array
     *
     * The getSubscribedEvents() gives the core a list of events
     *     that the plugin wants to listen to. The key of each
     *     array section is the event that the plugin listens to
     *     and the value (in the form of an array) contains the
     *     callable (or function) as well as the priority. The
     *     higher the number the higher the priority.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onPluginsInitialized' => [
                ['onPluginsInitialized', 0]
            ]
        ];
    }

    /**
     * Initialize the plugin
     */
    public function onPluginsInitialized(): void
    {
        // Don't proceed if we are in the admin plugin
        if ($this->isAdmin()) {
            return;
        }

        // Enable the main events we are interested in
        $this->enable([
            // Put your main events here
            'onTwigInitialized' => ['onTwigInitialized', 0],
            'onAssetsInitialized' => ['onAssetsInitialized', 0],
            'onMarkdownInitialized' => ['onMarkdownInitialized', 0],
            // Only fired by Grav 2.0+
            'onBuildTwigSandboxPolicy' => ['onBuildTwigSandboxPolicy', 0]
        ]);
    }

    /**
     * @param Event $e
     */
    public function onMarkdownInitialized(Event $e)
    {
        $markdown = $e['markdown'];

        // Initialize new InlineType of Parsedown parser
        $markdown->addInlineType('$', 'ObfuscateMail');

        // Add function to handle this
        $markdown->inlineObfuscateMail = function($excerpt)
        {
            // The excerpt starts at the '$' marker, so the match has to start there as well
            $re = '/^\$([a-zA-Z0-9]+[._+\-0-9a-zA-Z]*@[a-zA-Z0-9]+[._\-0-9a-zA-Z]*\.[a-zA-Z]{2,})\$/';

            if (preg_match($re, $excerpt['text'], $matches))
            {
                $encrypted = $this->encryptEmail($matches[1]);
                return array(
                    'extent' => strlen($matches[0]),
                    'element' => array(
                        'name' => 'span',
                        'text' => $this->grav['language']->translate(['PLUGIN_EMAIL_OBFUSCATE.NOSCRIPT']),
                        'attributes' => array(
                            'class' => 'encrypted-email',
                            'data-key' => $encrypted['data-key'],
                            'data-coded' => $encrypted['data-coded'],
                        ),
                    ),
                );
            }
        };
    }


    /**
     * @param Event $e
     */
    public function onTwigInitialized(Event $e)
    {
        $this->grav['twig']->twig()->addFilter(
            new TwigFilter('obfuscate', [$this, 'writeObfuscatedEmailSpan'], ['is_safe' => ['html']])
        );
        $this->grav['twig']->twig()->addFunction(
            new TwigFunction('encryptLink', [$this, 'encryptLink'])
        );
    }

    /**
     * Allow the obfuscate filter and the encryptLink function in page content, which Grav 2.0 renders in a Twig sandbox
     *
     * @param Event $e
     */
    public function onBuildTwigSandboxPolicy(Event $e): void
    {
        $filters = $e['filters'];
        $filters[] = 'obfuscate';
        $e['filters'] = $filters;

        $functions = $e['functions'];
        $functions[] = 'encryptLink';
        $e['functions'] = $functions;
    }

    /**
     * @param Event $e
     */
    public function onAssetsInitialized(Event $e)
    {
        $this->grav['assets']->addJs($this->grav['base_url'] . '/user/plugins/email-obfuscate/js/decrypt-email.js', ['group' => 'bottom']);
    }

    public function writeObfuscatedEmailSpan($address)
    {
        $address = (string) $address;
        if ($address === '') {
            return '';
        }

        $encrypted = $this->encryptEmail($address);
        $no_script_txt = $this->grav['language']->translate(['PLUGIN_EMAIL_OBFUSCATE.NOSCRIPT']);
        $txt = "<span class=\"encrypted-email\" data-key=\"";
        $txt .= htmlspecialchars($encrypted['data-key'], ENT_QUOTES, 'UTF-8');
        $txt .= "\" data-coded=\"";
        $txt .= htmlspecialchars($encrypted['data-coded'], ENT_QUOTES, 'UTF-8');
        $txt .= "\">$no_script_txt</span>";
        return $txt;
    }

    /**
     * Encrypt a link, to be decrypted by decrypt-email.js
     *
     * @return array with the keys 'data-key' and 'data-coded'
     */
    public function encryptLink($url): array
    {
        return $this->encryptEmail((string) $url);
    }

    /**
     * Encrypt email
     */
    public function encryptEmail($address)
    {
        // Generate cipher
        $coded = "";
        $unmixedkey = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789.@-_?=&/:";
        $inprogresskey = $unmixedkey;
        $mixedkey = "";
        $unshuffled = strlen($unmixedkey);
        while ($unshuffled > 0)
        {
            $ranpos = mt_rand(0, $unshuffled-1);
            $nextchar = $inprogresskey[$ranpos];
            $mixedkey .= $nextchar;
            $before = substr($inprogresskey,0,$ranpos);
            $after = substr($inprogresskey,$ranpos+1,$unshuffled-($ranpos+1));
            $inprogresskey = $before.''.$after;
            $unshuffled -= 1;
        }
        $cipher = $mixedkey;

        // Obfuscate $address using $cipher and store as $coded
        // Split into unicode characters, as decrypt-email.js does, so both use the same shift
        $chars = preg_split('//u', $address, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $shift = count($chars);
        foreach ($chars as $char)
        {
            $pos = strpos($cipher, $char);
            if ($pos === false)
            {
                // Characters that are not part of the cipher are kept as they are
                $coded .= $char;
            }
            else
            {
                $coded .= $cipher[($pos + $shift) % strlen($cipher)];
            }
        }
        return array(
            'data-key' => $cipher,
            'data-coded' => $coded,
        );
    }
}
