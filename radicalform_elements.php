<?php

defined('_JEXEC') or die;

use Joomla\CMS\Event\Application\BeforeCompileHeadEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Event\SubscriberInterface;
use Joomla\Registry\Registry;
use RadicalFormElements\FieldFeedback;
use YOOtheme\Application;

class plgSystemRadicalform_elements extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterInitialise' => 'onAfterInitialise',
            'onBeforeCompileHead' => 'onBeforeCompileHead',
        ];
    }

    public function onAfterInitialise(): void
    {
        if (!class_exists(Application::class, false)) {
            return;
        }

        Application::getInstance()->load(__DIR__ . '/bootstrap.php');
    }

    public function onBeforeCompileHead(BeforeCompileHeadEvent $event): void
    {
        if (!$event->getApplication()->isClient('site') || !class_exists(FieldFeedback::class, false)) {
            return;
        }

        $radicalForm = PluginHelper::getPlugin('system', 'radicalform');
        $classes = '';
        if ($radicalForm) {
            $params = (new Registry($radicalForm->params))->toArray();
            $classes = array_key_exists('dangerclass', $params)
                ? (string) $params['dangerclass']
                : FieldFeedback::DEFAULT_ERROR_CLASSES;
        }

        $event->getDocument()->getWebAssetManager()->addInlineStyle(
            FieldFeedback::errorStyles($classes),
            ['name' => 'radicalform-elements.field-feedback']
        );
    }
}
