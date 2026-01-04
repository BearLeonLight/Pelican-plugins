<?php

namespace pelican\Language;

use Pelican\Plugins\Classes\LanguagePlugin;

class ZhTwLanguagePlugin extends LanguagePlugin
{
    /**
     * The language code the plugin provides.
     *
     * @return string
     */
    public function getLanguageCode(): string
    {
        return 'zh_TW';
    }
}
