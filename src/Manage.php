<?php

/**
 * @brief hljs, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\hljs;

use Dotclear\App;
use Dotclear\Helper\Html\Form\Button;
use Dotclear\Helper\Html\Form\Checkbox;
use Dotclear\Helper\Html\Form\Div;
use Dotclear\Helper\Html\Form\Fieldset;
use Dotclear\Helper\Html\Form\Form;
use Dotclear\Helper\Html\Form\Input;
use Dotclear\Helper\Html\Form\Label;
use Dotclear\Helper\Html\Form\Legend;
use Dotclear\Helper\Html\Form\Para;
use Dotclear\Helper\Html\Form\Select;
use Dotclear\Helper\Html\Form\Single;
use Dotclear\Helper\Html\Form\Span;
use Dotclear\Helper\Html\Form\Submit;
use Dotclear\Helper\Html\Form\Text;
use Dotclear\Helper\Html\Html;
use Dotclear\Helper\Process\TraitProcess;
use Exception;

class Manage
{
    use TraitProcess;

    /**
     * Initializes the page.
     */
    public static function init(): bool
    {
        return empty($_REQUEST['popup']) ?
            self::status(My::checkContext(My::MANAGE)) :
            self::status(My::checkContext(My::BACKEND));
    }

    /**
     * Processes the request(s).
     */
    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        /*
         * Note: when jQuery submit the form, the submit button is not provided in the $_POST array
         */

        if (isset($_POST['custom_css'])) {
            // Post data helpers
            $_Bool = fn (string $name): bool => !empty($_POST[$name]);
            $_Str  = fn (string $name, string $default = ''): string => isset($_POST[$name]) && is_string($val = $_POST[$name]) ? $val : $default;

            try {
                $settings = My::settings();

                $settings->put('active', $_Bool('active'), App::blogWorkspace()::NS_BOOL);
                $settings->put('mode', $_Str('mode'), App::blogWorkspace()::NS_STRING);
                $settings->put('theme', $_Str('theme'), App::blogWorkspace()::NS_STRING);
                $settings->put('custom_css', Html::sanitizeURL($_Str('custom_css')), App::blogWorkspace()::NS_STRING);
                $settings->put('hide_gutter', $_Bool('hide_gutter'), App::blogWorkspace()::NS_BOOL);
                $settings->put('web_worker', $_Bool('web_worker'), App::blogWorkspace()::NS_BOOL);
                $settings->put('yash', $_Bool('yash'), App::blogWorkspace()::NS_BOOL);
                $settings->put('syntaxehl', $_Bool('syntaxehl'), App::blogWorkspace()::NS_BOOL);
                $settings->put('code', $_Bool('code'), App::blogWorkspace()::NS_BOOL);
                $settings->put('badge', $_Bool('badge'), App::blogWorkspace()::NS_BOOL);
                $settings->put('hide_copy', $_Bool('hide_copy'), App::blogWorkspace()::NS_BOOL);

                App::blog()->triggerBlog();

                App::backend()->notices()->addSuccessNotice(__('Configuration successfully updated.'));
                My::redirect();
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        return true;
    }

    /**
     * Renders the page.
     */
    public static function render(): void
    {
        if (!self::status()) {
            return;
        }

        // Getting current parameters if any (get global parameters if not)

        $settings = My::settings();

        $active      = $settings->getBool('active', false);
        $mode        = $settings->getStr('mode', false);
        $theme       = $settings->getStr('theme', false);
        $custom_css  = $settings->getStr('custom_css', false);
        $hide_gutter = $settings->getBool('hide_gutter', false);
        $web_worker  = $settings->getBool('web_worker', false);
        $yash        = $settings->getBool('yash', false);
        $syntaxehl   = $settings->getBool('syntaxehl', false);
        $code        = $settings->getBool('code', false);
        $badge       = $settings->getBool('badge', false);
        $hide_copy   = $settings->getBool('hide_copy', false);

        if (!empty($_REQUEST['popup'])) {
            $hljs_brushes = [
                // Index = label
                // Value = language code
                __('Automatic')  => '',
                __('Plain Text') => 'plain',
            ];

            $head = App::backend()->page()->jsJson('hljs_config', [
                'path' => App::backend()->page()->getPF('hljs/js/'),
                'mode' => $mode,
            ]) .
                My::jsLoad('popup.js');
            if (!empty($_REQUEST['plugin_id']) && ($_REQUEST['plugin_id'] === 'dcCKEditor')) {
                $head .= My::jsLoad('popup_cke.js');
            } else {
                $head .= My::jsLoad('popup_leg.js');
            }

            App::backend()->page()->openModule(My::name() . ' - ' . __('Syntax Selector'), $head);

            echo App::backend()->page()->breadcrumb(
                [
                    Html::escapeHTML(App::blog()->name()) => '',
                    __('Code highlight')                  => '',
                ]
            );

            echo (new Form('hljs-form'))
                ->action(App::backend()->getPageURL() . '&amp;popup=1')
                ->method('get')
                ->fields([
                    (new Para())
                        ->items([
                            (new Select('syntax'))
                                ->items($hljs_brushes)
                                ->autofocus(true)
                                ->label((new Label(__('Select the primary syntax of your code snippet:'), Label::INSIDE_TEXT_BEFORE))),
                        ]),
                    (new Para())
                        ->separator(' ')
                        ->items([
                            (new Button('hljs-cancel'))
                                ->value(__('Cancel')),
                            (new Submit('hljs-ok'))
                                ->value(__('Ok')),
                            ...My::hiddenFields([
                                'popup' => '1',
                            ]),
                        ]),
                ])
                ->render();

            App::backend()->page()->closeModule();

            return;
        }

        // Management mode (settings)

        $combo_mode = [
            __('Minimum (23 languages, 53 Kb)') => 'min',
            __('Default (46 languages, 93 Kb)') => '',
            __('Common (92 languages, 284 Kb)') => 'common',
            __('Full (185 languages, 731 Kb)')  => 'full',
        ];

        $combo_theme = [
            __('Default') => '',
        ];
        $combo_theme_dark  = [];
        $combo_theme_light = [];
        // Populate theme list
        $themes_list       = [];
        $themes_list_dark  = [];
        $themes_list_light = [];

        $themes_root = My::path() . '/js/lib/css/';
        if (
            is_dir($themes_root)
            && is_readable($themes_root)
            && ($d = @dir($themes_root)) !== false
        ) {
            $isBrightColor = function (
                string $color,  // Must be in hexadecimal form (ex: #ab65c3), with or without # prefix ; may be shorten (ex: #fff)
            ): bool {
                $color = trim($color, '#');
                if (strlen($color) === 3) {
                    $color .= $color;
                }

                // Calculate the brightness of the color
                $red   = hexdec(substr($color, 0, 2));
                $green = hexdec(substr($color, 2, 2));
                $blue  = hexdec(substr($color, 4, 2));

                $brightness = (($red * 299) + ($green * 587) + ($blue * 114)) / 1000;

                // Return true if color is light, false if dark
                return $brightness >= 128;
            };

            while (($entry = $d->read()) !== false) {
                if (
                    $entry    !== '.'
                    && $entry !== '..'
                    && !str_starts_with($entry, '.')
                    && is_readable($themes_root . DIRECTORY_SEPARATOR . $entry)
                    && str_ends_with($entry, '.css')
                ) {
                    // remove .css extension
                    $name          = substr($entry, 0, -4);
                    $themes_list[] = $name;

                    // get background color to determine if it is a dark or light theme
                    $buffer = file_get_contents($themes_root . DIRECTORY_SEPARATOR . $entry);
                    if ($buffer !== false) {
                        // Find .hljs {…} declaration
                        $css_hljs = [];
                        if ((bool) preg_match('/(?:\s)*\.hljs {((?:[^}])*)}/m', $buffer, $css_hljs)) {
                            // Find background color in .hljs {…} declaration
                            $css_background = [];
                            if ((bool) preg_match('/(?:\s)*background(?:-color)*:\s#([0-9a-f]{3,6})/m', $css_hljs[1], $css_background)) {
                                $color = $css_background[1];
                                // Check if background color is dark or light
                                if ($isBrightColor($color)) {
                                    $themes_list_light[] = $name;
                                } else {
                                    $themes_list_dark[] = $name;
                                }
                            }
                        }
                    }
                }
            }

            sort($themes_list);
        }

        foreach ($themes_list as $theme_list) {
            if ($theme_list !== 'default') {
                // Capitalize each word, replace dash by space, add a space before numbers
                $theme_name = preg_replace('/(\d+)/', ' $1', ucwords(str_replace(['-', '.', '_'], ' ', $theme_list)));
                if (is_string($theme_name)) {
                    // Add color scheme if known
                    if (in_array($theme_list, $themes_list_dark, true)) {
                        $combo_theme_dark[$theme_name] = $theme_list;
                    } elseif (in_array($theme_list, $themes_list_light, true)) {
                        $combo_theme_light[$theme_name] = $theme_list;
                    } else {
                        $combo_theme[$theme_name] = $theme_list;
                    }
                }
            }
        }

        if ($combo_theme_light !== []) {
            $combo_theme[__('Light themes')] = $combo_theme_light;
        }

        if ($combo_theme_dark !== []) {
            $combo_theme[__('Dark themes')] = $combo_theme_dark;
        }

        $head = My::cssLoad('public.css') .
            My::cssLoad('admin.css') .
            My::cssLoad('/js/lib/css/' . ($theme ?: 'default') . '.css') .
            App::backend()->page()->jsJson('hljs_config', [
                'path'           => urldecode(App::backend()->page()->getPF(My::id() . '/js/')),
                'mode'           => $mode,
                'current_mode'   => $mode,
                'list'           => [],
                'show_line'      => $hide_gutter ? 0 : 1,
                'badge'          => $badge ? 1 : 0,
                'use_ww'         => $web_worker ? 1 : 0,
                'yash'           => $yash ? 1 : 0,
                'theme'          => $theme ?: 'default',
                'previous_theme' => $theme ?: 'default',
                'show_copy'      => $hide_copy ? 0 : 1,
                'copy'           => __('copy'),
            ]) .
            My::jsLoad('public.js') .
            My::jsLoad('admin.js') .
            App::backend()->page()->jsConfirmClose('hljs_options');

        App::backend()->page()->openModule(My::name(), $head);

        echo App::backend()->page()->breadcrumb(
            [
                Html::escapeHTML(App::blog()->name()) => '',
                __('Code highlight')                  => '',
            ]
        );
        echo App::backend()->notices()->getNotices();

        $sampleJS   = Html::escapeHTML(self::sampleJS());
        $sampleHTML = Html::escapeHTML(self::sampleHTML());
        $sampleCSS  = Html::escapeHTML(self::sampleCSS());
        $samplePHP  = Html::escapeHTML(self::samplePHP());

        // Form
        echo (new Form('hljs_options'))
            ->action(App::backend()->getPageURL())
            ->method('post')
            ->fields([
                (new Para())->items([
                    (new Checkbox('active', $active))
                        ->value(1)
                        ->label((new Label(__('Enable Code highlight'), Label::INSIDE_TEXT_AFTER))),
                ]),

                (new Fieldset())
                    ->legend((new Legend(__('Presentation'))))
                    ->fields([
                        (new Para())->items([
                            (new Select('theme'))
                                ->items($combo_theme)
                                ->default($theme)
                                ->label((new Label(__('Theme:'), Label::INSIDE_TEXT_BEFORE))),
                        ]),
                        (new Div())
                            ->class('two-cols')
                            ->items([
                                (new Div())
                                    ->class('col')
                                    ->items([
                                        (new Para(null, 'pre'))
                                            ->items([
                                                (new Para(['hljs_sample'], 'code'))
                                                    ->class('language-js')
                                                    ->items([
                                                        (new Text(null, $sampleJS)),
                                                    ]),
                                            ]),
                                    ]),
                                (new Div())
                                    ->class('col')
                                    ->items([
                                        (new Para(null, 'pre'))
                                            ->items([
                                                (new Para(['hljs_sample'], 'code'))
                                                    ->class('language-css')
                                                    ->items([
                                                        (new Text(null, $sampleCSS)),
                                                    ]),
                                            ]),
                                    ]),
                            ]),
                        (new Div())
                            ->class('two-cols')
                            ->items([
                                (new Div())
                                    ->class('col')
                                    ->items([
                                        (new Para(null, 'pre'))
                                            ->items([
                                                (new Para(['hljs_sample'], 'code'))
                                                    ->class('language-html')
                                                    ->items([
                                                        (new Text(null, $sampleHTML)),
                                                    ]),
                                            ]),
                                    ]),
                                (new Div())
                                    ->class('col')
                                    ->items([
                                        (new Para(null, 'pre'))
                                            ->items([
                                                (new Para(['hljs_sample'], 'code'))
                                                    ->class('language-php')
                                                    ->items([
                                                        (new Text(null, $samplePHP)),
                                                    ]),
                                            ]),
                                    ]),
                            ]),
                        (new Para())->items([
                            (new Select('mode'))
                                ->items($combo_mode)
                                ->default($mode)
                                ->label((new Label(__('Set of languages:'), Label::INSIDE_TEXT_BEFORE))),
                        ]),
                        (new Para())->class('info')->items([
                            (new Text(null, __('List of languages:'))),
                            (new Single('br')),
                            (new Span())->id('syntaxes'),
                        ]),
                    ]),

                (new Fieldset())
                    ->legend((new Legend(__('Options'))))
                    ->fields([
                        (new Para())->items([
                            (new Checkbox('badge', $badge))
                                ->value(1)
                                ->label((new Label(__('Show syntax badge'), Label::INSIDE_TEXT_AFTER))),
                        ]),
                        (new Para())->items([
                            (new Checkbox('hide_gutter', $hide_gutter))
                                ->value(1)
                                ->label((new Label(__('Hide gutter with line numbers'), Label::INSIDE_TEXT_AFTER))),
                        ]),
                        (new Para())->items([
                            (new Checkbox('hide_copy', $hide_copy))
                                ->value(1)
                                ->label((new Label(__('Hide copy button'), Label::INSIDE_TEXT_AFTER))),
                        ]),
                        (new Para())->items([
                            (new Checkbox('web_worker', $web_worker))
                                ->value(1)
                                ->label((new Label(__('Use parallel processing (web workers)'), Label::INSIDE_TEXT_AFTER))),
                        ]),
                        (new Para())->class('info')->items([
                            (new Text(null, __('The use of parallel processing (web workers), if supported by the browser, enables faster processing of code extracts, but can consume much more memory.'))),
                        ]),
                        (new Para())->items([
                            (new Input('custom_css'))
                                ->size(40)
                                ->maxlength(256)
                                ->value(Html::escapeHTML($custom_css))
                                ->label((new Label(__('Use custom CSS:'), Label::INSIDE_TEXT_BEFORE))),
                        ]),
                        (new Para())->class('info')->items([
                            (new Text(null, __('You can use a custom CSS by providing its location.') . '<br>' . __('A location beginning with a / is treated as absolute, else it is treated as relative to the blog\'s current theme URL'))),
                        ]),
                    ]),

                (new Fieldset())
                    ->legend((new Legend(__('Compatibiliy'))))
                    ->fields([
                        (new Para())->items([
                            (new Checkbox('yash', $yash))
                                ->value(1)
                                ->label((new Label(__('Yash compatibility mode'), Label::INSIDE_TEXT_AFTER))),
                        ]),
                        (new Para())->class('info')->items([
                            (new Text(null, __('Will be applied on future edition of posts containing YASH macros (///yash …///).') . '<br>' . __('Some of YASH languages are not supported by Code highlight (see documentation).'))),
                        ]),
                        (new Para())->items([
                            (new Checkbox('syntaxehl', $syntaxehl))
                                ->value(1)
                                ->label((new Label(__('SyntaxeHL compatibility mode'), Label::INSIDE_TEXT_AFTER))),
                        ]),
                        (new Para())->class('info')->items([
                            (new Text(null, __('Will be applied on future edition of posts containing SyntaxeHL macros (///[language]…///).') . '<br>' . __('All SyntaxeHL languages are not supported by Code highlight (see documentation).'))),
                        ]),
                        (new Para())->items([
                            (new Checkbox('code', $code))
                                ->value(1)
                                ->label((new Label(__('Generic code compatibility mode'), Label::INSIDE_TEXT_AFTER))),
                        ]),
                        (new Para())->class('info')->items([
                            (new Text(null, __('Will be applied on future edition of posts containing generic code macros (///code [language]…///).'))),
                        ]),
                    ]),

                (new Para())->items([
                    (new Submit(['saveconfig'], __('Save configuration')))
                        ->accesskey('s'),
                    ...My::hiddenFields(),
                ]),
            ])
            ->render();

        App::backend()->page()->closeModule();
    }

    private static function sampleJS(): string
    {
        // Tricky code to avoid xgettext bug on indented end heredoc identifier (see https://savannah.gnu.org/bugs/?62158)
        // Warning: don't use <<< if there is some __() l10n calls after as xgettext will not find them
        return <<<EOTJS
            function \$initHighlight(block, cls) {
              try {
                if (cls.search(/\bno\-highlight\b/) != -1)
                  return process(block, true, 0x0F) +
                         ` class="\${cls}"`;
              } catch (e) {
                /* handle exception */
              }
              for (var i = 0 / 2; i < classes.length; i++) {
                if (checkCondition(classes[i]) === undefined)
                  console.log('undefined');
              }

              return (
                <div>
                  <web-component>{block}</web-component>
                </div>
              )
            }
            EOTJS;
    }

    private static function sampleHTML(): string
    {
        // Tricky code to avoid xgettext bug on indented end heredoc identifier (see https://savannah.gnu.org/bugs/?62158)
        // Warning: don't use <<< if there is some __() l10n calls after as xgettext will not find them
        return <<<EOTHTML
            <!DOCTYPE html>
            <title>Title</title>

            <style>body {width: 500px;}</style>

            <script type="application/javascript">
              function \$init() {return true;}
            </script>

            <body>
              <p checked class="title" id='title'>Title</p>
              <!-- here goes the rest of the page -->
            </body>
            EOTHTML;
    }

    private static function sampleCSS(): string
    {
        // Tricky code to avoid xgettext bug on indented end heredoc identifier (see https://savannah.gnu.org/bugs/?62158)
        // Warning: don't use <<< if there is some __() l10n calls after as xgettext will not find them
        return <<<EOTCSS
            @font-face {
              font-family: Chunkfive; src: url('Chunkfive.otf');
            }

            body, .usertext {
              color: #F0F0F0; background: #600;
              font-family: Chunkfive, sans;
              --heading-1: 30px/32px Helvetica, sans-serif;
            }

            @import url(print.css);
            @media print {
              a[href^=http]::after {
                content: attr(href)
              }
            }
            EOTCSS;
    }

    private static function samplePHP(): string
    {
        // Tricky code to avoid xgettext bug on indented end heredoc identifier (see https://savannah.gnu.org/bugs/?62158)
        // Warning: don't use <<< if there is some __() l10n calls after as xgettext will not find them
        return <<<EOTPHP
            <?php
            class Car {
                function Car() {
                    \$this->model = "Lunar";
                }
            }

            // create an object
            \$Lightning = new Car();

            // show object properties
            echo \$Lightning->model;
            ?>
            EOTPHP;
    }
}
