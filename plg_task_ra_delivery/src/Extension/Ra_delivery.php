<?php

namespace Ramblers\Plugin\Task\Ra_delivery\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Component\Scheduler\Administrator\Event\ExecuteTaskEvent;
use Joomla\Component\Scheduler\Administrator\Task\Status;
use Joomla\Component\Scheduler\Administrator\Traits\TaskPluginTrait;
use Joomla\Event\SubscriberInterface;
use Ramblers\Component\Ra_delivery\Site\Helper\SmtpHelper;

final class Ra_delivery extends CMSPlugin implements SubscriberInterface {

    use TaskPluginTrait;

    private const TASKS_MAP = [
        'ra_delivery.pollactivity' => [
            'langConstPrefix' => 'PLG_TASK_RA_DELIVERY_POLLACTIVITY',
            'method' => 'pollActivity',
        ],
    ];

    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array {
        return [
            'onTaskOptionsList' => 'advertiseRoutines',
            'onExecuteTask' => 'standardRoutineHandler',
            'onContentPrepareForm' => 'enhanceTaskItemForm',
        ];
    }

    private function pollActivity(ExecuteTaskEvent $event): int {
        if (!ComponentHelper::isEnabled('com_ra_delivery') || !class_exists(SmtpHelper::class)) {
            $this->logTask('RA Delivery is not installed or not enabled', 'error');

            return Status::KNOCKOUT;
        }

        $helper = new SmtpHelper();
        $result = $helper->pollConfiguredEvents();

        foreach ($helper->getMessages() as $message) {
            $this->logTask('Task: ' . $message);
        }

        if ($result === false) {
            $this->logTask('Delivery activity poll failed', 'error');

            return Status::KNOCKOUT;
        }

        $message = 'Delivery activity poll completed successfully';
        $this->logTask($message);
        return Status::OK;
    }
}
