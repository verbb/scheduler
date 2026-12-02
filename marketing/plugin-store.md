Scheduler runs jobs at a chosen date and time. Schedule work from project code or a field on an element, and a console command run by cron carries it out once its date arrives.

Each scheduled job stores its job type, settings and the date it becomes due. The `scheduler/command/run` command checks for due jobs every time cron runs it, runs up to 100 of them, deletes each job that succeeds and leaves a failed job in place to try again on the next run.

## Features

- Schedule a job from your modules and plugins with a job type class, its settings and a run date.
- Add your own job types by extending `BaseSchedulerJob` and registering them for the Scheduler field.
- Let editors pick the run date in a Scheduler field on any element, with the job type set in the field settings.
- Re-save entries and other elements automatically when a future post date or expiry date arrives.
- Import Scheduler field dates with Feed Me.
