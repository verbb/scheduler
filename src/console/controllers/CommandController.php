<?php
namespace verbb\scheduler\console\controllers;

use verbb\scheduler\Scheduler;
use verbb\scheduler\helpers\OverdueJobs;
use verbb\scheduler\services\Jobs;

use Craft;
use craft\helpers\DateTimeHelper;

use yii\console\Controller;
use yii\console\ExitCode;

use DateTime;
use ReflectionMethod;
use Throwable;

class CommandController extends Controller
{
    // Constants
    // =========================================================================

    private const MAX_JOBS_PER_RUN = 100;


    // Properties
    // =========================================================================

    public $defaultAction = 'run';


    // Public Methods
    // =========================================================================

    public function actionRun(): int
    {
        $sep = PHP_EOL . "------------------------------" . PHP_EOL;
        echo PHP_EOL . "Checking scheduled jobs ..." . PHP_EOL;

        // Check if we know there is nothing to run from the cache and
        // so don’t need to check the db
        $nextJobDate = Craft::$app->getCache()->get('scheduler_nextjobdate');

        // If it is actually a date, then work out if we need to exit
        if ($nextJobDate instanceof DateTime) {
            if ($nextJobDate->getTimestamp() > DateTimeHelper::currentTimeStamp()) {
                return $this->_end("The next job is at " . $nextJobDate->format('c'));
            } else {
                Craft::$app->getCache()->delete('scheduler_nextjobdate');
            }
        } elseif ($nextJobDate == 'nodate') {
            // If there are no dates then bail - that will be busted when a new one is
            // added or the cache expires
            return $this->_end();
        } else {
            // If we got this far then we need to check the next job
            // Get the date of the next job
            $nextJobDate = Scheduler::$plugin->getJobs()->getNextJobDate();

            // If that was false, then there is no jobs at all so set the cache
            // to true - it will be busted if a job is ever saved
            if (!$nextJobDate) {
                Craft::$app->getCache()->set('scheduler_nextjobdate', 'nodate');

                return $this->_end();
            }

            // If the next job date is in the future, then set the cache and end
            if ($nextJobDate->getTimestamp() > DateTimeHelper::currentTimeStamp()) {
                Craft::$app->getCache()->set('scheduler_nextjobdate', $nextJobDate);

                return $this->_end("The next job is at " . $nextJobDate->format('c'));
            }
        }

        // If we got this far then there must be overdue jobs so get and loop them
        $jobs = $this->_getOverdueJobs(Scheduler::$plugin->getJobs());

        if ($jobs) {
            echo $sep;

            $exitCode = ExitCode::OK;

            foreach ($jobs as $job) {
                // Get the job type
                $jobType = $job->getJobType();

                // Run it
                echo "Running job #{$job->id} ...".PHP_EOL;

                try {
                    $result = $jobType?->run() ?? false;
                } catch (Throwable $e) {
                    // Keep going, so one broken job doesn't stop the others, but still end with an error code
                    $result = false;
                    $exitCode = ExitCode::UNSPECIFIED_ERROR;

                    Craft::error('Job #' . $job->id . ' threw an exception: ' . $e, __METHOD__);
                    $this->stderr("Job #{$job->id} threw an exception: {$e->getMessage()}" . PHP_EOL);
                }

                // If the job ran ok, then delete it
                if ($result) {
                    Scheduler::$plugin->getJobs()->deleteJobById($job->id);
                    echo "Job #{$job->id} exited ok.";
                } else {
                    // It didn’t run ok, so feed something back
                    echo "Job #{$job->id} failed to run.";
                }

                echo $sep;
            }

            $this->_end('Schedule complete.');

            return $exitCode;
        } else {
            return $this->_end();
        }
    }


    // Private Methods
    // =========================================================================

    private function _getOverdueJobs(Jobs $jobsService): ?array
    {
        $method = new ReflectionMethod($jobsService, 'getOverdueJobs');

        if ($method->getDeclaringClass()->getName() === Jobs::class) {
            return OverdueJobs::get(self::MAX_JOBS_PER_RUN);
        }

        $jobs = $jobsService->getOverdueJobs();

        return $jobs ? array_slice($jobs, 0, self::MAX_JOBS_PER_RUN) : null;
    }

    private function _end($msg = false): int
    {
        if (!$msg) {
            $msg = "No jobs are due to run.";
        }

        echo PHP_EOL . $msg . PHP_EOL;

        return ExitCode::OK;
    }

}
