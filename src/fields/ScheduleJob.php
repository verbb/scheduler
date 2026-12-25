<?php
namespace verbb\scheduler\fields;

use verbb\scheduler\Scheduler;
use verbb\scheduler\records\Job as JobRecord;

use Craft;
use craft\base\ElementInterface;
use craft\fields\Date;
use craft\helpers\DateTimeHelper;
use craft\helpers\ElementHelper;
use craft\helpers\Json;

class ScheduleJob extends Date
{
    // Static Methods
    // =========================================================================

    public static function displayName(): string
    {
        return Craft::t('scheduler', 'Schedule Job');
    }

    public static function icon(): string
    {
        return '@verbb/scheduler/icon-mask.svg';
    }


    // Properties
    // =========================================================================

    public bool $showDate = true;
    public bool $showTime = true;
    public ?string $type = null;


    // Public Methods
    // =========================================================================

    public function getSettingsHtml(): ?string
    {
        $dateTimeValue = null;

        // If they are both selected or nothing is selected, the select showBoth.
        if ($this->showDate && $this->showTime) {
            $dateTimeValue = 'showBoth';
        } elseif ($this->showDate) {
            $dateTimeValue = 'showDate';
        } elseif ($this->showTime) {
            $dateTimeValue = 'showTime';
        }

        $options = [15, 30, 60];
        $options = array_combine($options, $options);

        $typeOptions = $this->_getTypeOptions();

        return Craft::$app->getView()->renderTemplate('scheduler/field/settings', [
            'value' => $dateTimeValue,
            'incrementOptions' => $options,
            'field' => $this,
            'typeOptions' => $typeOptions,
        ]);
    }

    public function afterElementSave(ElementInterface $element, bool $isNew): void
    {
        // The element itself already has the job, so its revisions don't need their own
        if (ElementHelper::isRevision($element)) {
            return;
        }

        $date = $element->{$this->handle};

        $jobType = $this->type;

        if (!is_null($date)) {
            Scheduler::$plugin->getJobs()->addJob($jobType, $date, 'field', [
                'elementId' => $element->id
            ]);
        }
    }

    public function afterElementPropagate(ElementInterface $element, bool $isNew): void
    {
        // Wait until every field and site has been saved, as they can all share the same job
        if (!$isNew) {
            $this->_deleteOutdatedJob($element);
        }

        parent::afterElementPropagate($element, $isNew);
    }


    // Private Methods
    // =========================================================================

    /**
     * Removes the element's job when its date has been cleared, or changed to a past date that can't be scheduled.
     */
    private function _deleteOutdatedJob(ElementInterface $element): void
    {
        $job = JobRecord::find()->where([
            'type' => $this->type,
            'context' => 'field',
            'settings' => Json::encode(['elementId' => $element->id]),
        ])->one();

        if (!$job) {
            return;
        }

        $jobTimestamp = DateTimeHelper::toDateTime($job->date)->getTimestamp();
        $siteElements = [$element];

        if ($element::isLocalized() && Craft::$app->getIsMultiSite()) {
            $otherSiteElements = $element::find()
                ->id($element->id)
                ->siteId(['not', $element->siteId])
                ->status(null)
                ->drafts(null)
                ->provisionalDrafts(null)
                ->revisions(null)
                ->all();

            array_push($siteElements, ...$otherSiteElements);
        }

        // Keep the job while any field of this type still has its date, in any site. That includes a date that has
        // passed, as the job may still be waiting for the next run.
        foreach ($siteElements as $siteElement) {
            foreach ($siteElement->getFieldLayout()?->getCustomFields() ?? [] as $field) {
                if (!$field instanceof self || $field->type !== $this->type) {
                    continue;
                }

                if ($siteElement->getFieldValue($field->handle)?->getTimestamp() === $jobTimestamp) {
                    return;
                }
            }
        }

        Scheduler::$plugin->getJobs()->deleteJobById($job->id);
    }

    private function _getTypeOptions(): array
    {
        return Scheduler::$plugin->getJobs()->getAvailableJobTypes();
    }

}
