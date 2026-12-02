<p align="center"><img src="https://assets.verbb.io/plugins/scheduler/scheduler-icon.svg" width="100" height="100" alt="Scheduler icon"></p>
<h1 align="center">Scheduler for Craft CMS</h1>

Scheduler is a Craft CMS plugin that runs jobs at a chosen date and time. Schedule work from project code or a field on an element, and a console command run by cron carries it out once its date arrives.

Each scheduled job stores its job type, settings and the date it becomes due. The `scheduler/command/run` command checks for due jobs every time cron runs it, runs up to 100 of them, deletes each job that succeeds and leaves a failed job in place to try again on the next run.

## Features

- Schedule a job from your modules and plugins with a job type class, its settings and a run date.
- Add your own job types by extending `BaseSchedulerJob` and registering them for the Scheduler field.
- Let editors pick the run date in a Scheduler field on any element, with the job type set in the field settings.
- Re-save entries and other elements automatically when a future post date or expiry date arrives.
- Import Scheduler field dates with Feed Me.

## Documentation

Visit the [Scheduler Plugin page](https://verbb.io/craft-plugins/scheduler) for all documentation, guides, pricing and developer resources.

## Credit & Thanks

Originally created by the team at [Supercool Ltd](http://www.supercooldesign.co.uk/).

## Support

Get in touch with us via the [Scheduler Support page](https://verbb.io/craft-plugins/scheduler/support) or by [creating a GitHub issue](https://github.com/verbb/scheduler/issues).

## Sponsor

Scheduler is licensed under the MIT license, so it will always be free and open source. If you'd like to support it anyway, you can [sponsor its development](https://github.com/sponsors/verbb).

<h2></h2>

<a href="https://verbb.io" target="_blank">
    <img width="101" height="33" src="https://verbb.io/assets/img/verbb-pill.svg" alt="Verbb">
</a>
