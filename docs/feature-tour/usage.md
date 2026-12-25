# Usage
Scheduler stores jobs with the date they should run. A recurring console command checks for jobs whose date has arrived and executes them. Saving a scheduled job does not run it immediately, so both the scheduled date and the recurring command are part of setup.

For example, use the Scheduler field on an entry to schedule a future re-save. Select the built-in re-save job in the field settings, add the field to the entry layout, enter a future date and save the entry. Configure your server to run the following command every minute, replacing the path with your Craft project's actual console script:

```shell
* * * * * /var/www/my-awesome-site/craft scheduler/command/run
```

What that command does is check if there are any Jobs to run and then runs them if there are. It also outputs what it is doing every time it runs, if you don’t want this emailed to you when using cron, then simply append `>/dev/null 2>&1` to the command.

After the scheduled time, run the command manually once if necessary and inspect its output. Confirm that the intended entry was re-saved. If nothing runs, check the server's time zone, the scheduled date and whether the recurring command uses the correct project path and PHP runtime.

## Anatomy of a Job
A Job is a bit like a simple version of a Task with a date. Each job has a job type, which is a class that extends `BaseSchedulerJob` and does its work in its `run()` method. See [Custom Job Types](../developers/custom-job-types.md) to create your own, and [Job](../reference/job.md) for the properties of a scheduled job.


## Scheduling Jobs
You can schedule a Job one of two ways - in PHP via the internal API or via the field type. The following service method is available to do just that:

### `Scheduler::$plugin->jobs->addJob($type, $date, $context = 'global', $settings = [])`
This method takes the job details, makes a model and passes it on to be saved unless there is a job with the same type, context and settings, in which case it just updates that jobs’ date. The parameters map to the properties of the [Job](../reference/job.md) model, and `$date` must be a `DateTime` object.


## Built-in Jobs
There is currently one built-in Job the sole purpose of which is to re-save an element. It can be scheduled from two places: the `Elements::EVENT_AFTER_SAVE_ELEMENT` event or the supplied field type.

When the `enableReSaveElementOnElementSave` config variable is set to `true` then every time an element is saved a Job will get scheduled to re-save that element if it has a `postDate` or `expiryDate` property that is set to the future.

When used in the field type the date will be set from whatever is entered into the field. Clearing the date and saving the element cancels the job, and so does changing it to a date that has already passed.

When the element implements Craft’s nested-element interface and has an owner, the built-in job also re-saves that owner after saving the nested element.


## Field Type
The field type allows users to select a date on which a Job should run, you set the Job type in the settings of the field. It can be used anywhere a normal field can and simply saves a `DateTime` object as its value - so you can even use it when fetching elements.

## Custom Job
You can add your own job types to the Scheduler field's **Job Type** setting. See [Custom Job Types](../developers/custom-job-types.md).
