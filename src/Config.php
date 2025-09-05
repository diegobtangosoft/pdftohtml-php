<?php

namespace Gufy\PdfToHtml;

class Config
{
    protected static $instance ;

    public static function get($key, $default)
    {
        return isset(self::$instance[$key])?self::$instance[$key]:$default;
    }

    public static function set($key, $val)
    {
        self::$instance[$key] = $val;
    }
}
