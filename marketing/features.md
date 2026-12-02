<!-- feature-intro -->
Scheduler runs jobs at a chosen date and time. Schedule work from project code or a field on an element, and a console command run by cron carries it out once its date arrives.
<!-- feature-intro-end -->

<!-- feature-section -->
## Scheduled Craft jobs

Create a scheduled job with the settings your task needs and a date when it should become due. A console command run by cron checks for due jobs, runs up to 100 of them each time, and deletes each job that succeeds. A job that fails stays in place and runs again next time, and no web request is held open while the work happens.

<!-- feature-section-end -->

<!-- feature-section -->
## Project automation

Use the plugin from modules or custom plugins for reminders, deferred processing, publishing helpers, or another domain task. Write a job type by extending `BaseSchedulerJob`, register it, and editors can choose it in a Scheduler field on any element. Scheduler can also re-save an element automatically when its future post date or expiry date arrives, and you can turn that off with a single setting.
<!-- feature-section-end -->
