# Console Commands

Scheduler includes console commands you can run from your Craft project’s directory.

## Jobs

::: reference
### `scheduler/command/run`

Runs every job whose date has arrived, up to 100 jobs per run. Each job that runs successfully is deleted, and a job that fails stays in place to run again next time. A job whose [job type can't be loaded](../reference/job.md#getjobtype) counts as failed, and the remaining jobs still run. The same goes for a job that throws an exception, which is also logged, and the command then ends with an error code. Schedule this command to run every minute, as described in [Usage](../feature-tour/usage.md). It's also the default action of `scheduler/command`.

```shell
php craft scheduler/command/run
```
:::
