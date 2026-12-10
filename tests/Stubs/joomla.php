<?php

/**
 * Minimal stand-ins for the Joomla and JoomGallery classes the plugin uses.
 * Registry and Event come from the Joomla Framework packages (Composer).
 */

namespace Joomla\CMS\Plugin {
    use Joomla\Registry\Registry;

    class CMSPlugin
    {
        public $params;

        private $application;

        public function __construct($subject = null, array $config = [])
        {
            if (\is_array($subject)) {
                $config = $subject;
            }

            $this->params = new Registry($config['params'] ?? []);
        }

        public function setApplication($application): void
        {
            $this->application = $application;
        }

        public function getApplication()
        {
            return $this->application;
        }
    }
}

namespace Joomla\CMS\Language {
    /** Translates with the en-GB language file, so a missing key shows up as the bare key. */
    class Text
    {
        private static ?array $strings = null;

        public static function _($string)
        {
            if (static::$strings === null) {
                static::$strings = parse_ini_file(\dirname(__DIR__, 2) . '/language/en-GB/plg_content_joomgallery.ini', false, INI_SCANNER_RAW);
            }

            return static::$strings[strtoupper($string)] ?? $string;
        }
    }

    class TestLanguage
    {
        public array $loaded = [];

        public function load($extension, $basePath = null)
        {
            $this->loaded[] = $extension;

            return true;
        }
    }
}

namespace Joomla\CMS\Component {
    use Joomla\Registry\Registry;

    class ComponentHelper
    {
        public static bool $enabled = true;
        public static array $params = [];

        public static function isEnabled($option)
        {
            return static::$enabled;
        }

        public static function getParams($option)
        {
            return new Registry(static::$params[$option] ?? []);
        }
    }
}

namespace Joomla\CMS\Layout {
    class LayoutHelper
    {
        public static function render($layout, $data = [], $path = null, $options = [])
        {
            return '';
        }
    }
}

namespace Joomla\CMS {
    class TestAssetManager
    {
        public array $used = [];

        public function getRegistry()
        {
            return $this;
        }

        public function addExtensionRegistryFile($name)
        {
        }

        public function __call($name, $arguments)
        {
            $this->used[] = [$name, $arguments];

            return $this;
        }
    }

    class TestDocument
    {
        public TestAssetManager $wa;

        public function __construct()
        {
            $this->wa = new TestAssetManager();
        }

        public function getWebAssetManager()
        {
            return $this->wa;
        }
    }

    class TestApplication
    {
        public string $client = 'site';
        public array $messages = [];
        public TestDocument $document;
        public Language\TestLanguage $language;

        public function __construct()
        {
            $this->document = new TestDocument();
            $this->language = new Language\TestLanguage();
        }

        public function isClient($name)
        {
            return $this->client === $name;
        }

        public function getDocument()
        {
            return $this->document;
        }

        public function getLanguage()
        {
            return $this->language;
        }

        public function enqueueMessage($message, $type = 'message')
        {
            $this->messages[] = [$type, $message];
        }
    }

    class Factory
    {
        public static ?TestApplication $application = null;

        public static function getApplication()
        {
            return static::$application ??= new TestApplication();
        }
    }
}

namespace Joomgallery\Component\Joomgallery\Administrator\Helper {
    /** Knows the images 1 (title "First"), 2 ("Second") and, as a missing one, anything else. */
    class JoomHelper
    {
        public static function getRecord($type, $id)
        {
            return match ((int) $id) {
                1 => (object) ['id' => 1, 'title' => 'First'],
                2 => (object) ['id' => 2, 'title' => 'Second'],
                default => null,
            };
        }

        public static function getImg($id, $type)
        {
            return '/img/' . $id . '/' . $type . '.jpg';
        }

        public static function getViewRoute($type, $id)
        {
            return '/route/' . $type . '/' . $id;
        }
    }
}
