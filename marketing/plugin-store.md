Scheduler gives Craft projects a straightforward way to run application jobs at a chosen date and time. Schedule work from project code and let Craft's queue handle the execution.

Create a scheduled job with the payload your task needs and a date when it should become eligible. Scheduler checks for due work and hands it to Craft's queue rather than holding a web request open.

## Features

- Execute due work through Craft's established background-processing system.
- Schedule any job class with its payload and run date from your modules and plugins.
- Power project-owned notification and follow-up workflows.
- Control the mechanism that finds and releases due work.
